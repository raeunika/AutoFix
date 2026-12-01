<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\MidtransService;
use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('error', __('checkout.keranjang_kosong'));
        }

        $produkList = Produk::whereIn('id', array_keys($keranjang))->get();

        $item = $produkList->map(function ($produk) use ($keranjang) {
            return [
                'produk'   => $produk,
                'qty'      => $keranjang[$produk->id],
                'subtotal' => $produk->harga * $keranjang[$produk->id],
            ];
        });

        $subtotalProduk = $item->sum('subtotal');
        $ongkir = 0; // dipilih user di halaman checkout
        $total = $subtotalProduk;

        return view('checkout', compact('item', 'subtotalProduk', 'ongkir', 'total'));
    }

    public function bayar(Request $request)
    {
        $data = $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_telepon'    => 'required|string|max:20',
            'alamat'        => 'required|string',
            'tujuan_id'     => 'required|string',
            'tujuan_label'  => 'required|string|max:255',
            'kurir'         => 'required|string',
            'layanan'       => 'required|string',
        ]);

        // Gabungkan detail alamat + wilayah jadi satu alamat lengkap
        $data['alamat'] = trim($data['alamat']).', '.$data['tujuan_label'];

        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('error', __('checkout.keranjang_kosong'));
        }

        $produkList = Produk::whereIn('id', array_keys($keranjang))->get();

        foreach ($produkList as $produk) {
            if ($produk->stok < $keranjang[$produk->id]) {
                return back()->withInput()->with('error', __('checkout.stok_kurang', ['nama' => $produk->nama]));
            }
        }

        $subtotalProduk = 0;
        $totalBerat = 0;
        $itemDetails = [];
        $detailSiap = [];

        foreach ($produkList as $produk) {
            $qty = $keranjang[$produk->id];
            $subtotal = $produk->harga * $qty;
            $subtotalProduk += $subtotal;
            $totalBerat += $produk->berat * $qty;

            $itemDetails[] = [
                'id'       => (string) $produk->id,
                'price'    => $produk->harga,
                'quantity' => $qty,
                'name'     => $produk->nama,
            ];

            $detailSiap[] = [
                'produk_id'    => $produk->id,
                'nama_produk'  => $produk->nama,
                'harga_satuan' => $produk->harga,
                'qty'          => $qty,
                'subtotal'     => $subtotal,
            ];
        }

        // Hitung ulang ongkir di server (jangan percaya angka dari browser)
        $dipilih = collect(OngkirService::opsi($data['tujuan_id'], (int) $totalBerat))
            ->first(fn ($o) => $o['code'] === $data['kurir'] && $o['service'] === $data['layanan']);

        if (! $dipilih) {
            return back()->withInput()->with('error', 'Layanan pengiriman tidak tersedia, silakan pilih ulang.');
        }

        $ongkir = (int) $dipilih['cost'];
        $total = $subtotalProduk + $ongkir;

        $itemDetails[] = [
            'id'       => 'ongkir',
            'price'    => $ongkir,
            'quantity' => 1,
            'name'     => 'Ongkos Kirim ('.strtoupper($data['kurir']).' '.$data['layanan'].')',
        ];

        $kodePesanan = 'ORD-'.now()->format('YmdHis').'-'.Auth::id();

        $pesanan = DB::transaction(function () use ($data, $kodePesanan, $total, $ongkir, $detailSiap) {
            $pesanan = Pesanan::create([
                'kode_pesanan'  => $kodePesanan,
                'user_id'       => Auth::id(),
                'nama_penerima' => $data['nama_penerima'],
                'no_telepon'    => $data['no_telepon'],
                'alamat'        => $data['alamat'],
                'total'         => $total,
                'status'        => 'menunggu_pembayaran',
                'kurir'         => $data['kurir'],
                'layanan'       => $data['layanan'],
                'ongkir'        => $ongkir,
                'tujuan_id'     => $data['tujuan_id'],
            ]);

            foreach ($detailSiap as $baris) {
                $pesanan->detail()->create($baris);
            }

            return $pesanan;
        });

        $snapToken = MidtransService::buatSnapToken(
            $pesanan->kode_pesanan,
            $total,
            $itemDetails,
            [
                'first_name' => $data['nama_penerima'],
                'phone'      => $data['no_telepon'],
            ]
        );

        return view('checkout-bayar', compact('pesanan', 'snapToken'));
    }

    public function selesai(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status === 'menunggu_pembayaran') {
            $pesanan->update(['status' => 'dibayar']);

            foreach ($pesanan->detail as $baris) {
                Produk::where('id', $baris->produk_id)->decrement('stok', $baris->qty);
            }

            session()->forget('keranjang');
        }

        return response()->json(['sukses' => true]);
    }
}