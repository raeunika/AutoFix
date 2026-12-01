<?php

namespace App\Services;

use App\Models\Produk;
use Illuminate\Support\Facades\Http;

class OngkirService
{
    private static function http()
    {
        return Http::baseUrl(config('services.rajaongkir.url'))
            ->withHeaders(['key' => config('services.rajaongkir.key')])
            ->timeout(10);
    }

    /** Cari tujuan berdasarkan kecamatan/kelurahan/kode pos */
    public static function cari(string $keyword): array
    {
        $res = self::http()->get('/destination/domestic-destination', [
            'search' => $keyword,
            'limit'  => 10,
            'offset' => 0,
        ]);

        return $res->successful() ? ($res->json('data') ?? []) : [];
    }

    /** Daftar layanan + ongkir untuk satu tujuan */
    public static function opsi(string $tujuanId, int $beratGram, array $kurir = ['jne', 'sicepat', 'jnt']): array
    {
        $res = self::http()->asForm()->post('/calculate/domestic-cost', [
            'origin'      => config('services.rajaongkir.origin'),
            'destination' => $tujuanId,
            'weight'      => max($beratGram, 1),
            'courier'     => implode(':', $kurir),
        ]);

        if (! $res->successful()) {
            return [];
        }

        return collect($res->json('data') ?? [])->map(fn ($o) => [
            'code'        => $o['code'],
            'name'        => $o['name'],
            'service'     => $o['service'],
            'description' => $o['description'] ?? '',
            'cost'        => (int) $o['cost'],
            'etd'         => $o['etd'] ?? '-',
        ])->values()->all();
    }

    /** Total berat (gram) dari isi keranjang di session */
    public static function beratKeranjang(array $keranjang): int
    {
        return (int) Produk::whereIn('id', array_keys($keranjang))->get()
            ->sum(fn ($p) => $p->berat * $keranjang[$p->id]);
    }
}