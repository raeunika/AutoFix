<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeranjangController extends Controller
{

    public function index()
    {
        $keranjang = session('keranjang', []);

        $items = collect($keranjang)
            ->map(function ($qty, $produkId) {
                $produk = Produk::find($produkId);

                if (! $produk) {
                    return null;
                }

                return [
                    'id'       => $produk->id,
                    'nama'     => $produk->nama,
                    'harga'    => $produk->harga,
                    'kategori' => $produk->kategori,
                    'gambar'   => $produk->gambar
                        ? Storage::url($produk->gambar)
                        : asset('images/placeholder-produk.png'),
                    'qty'      => $qty,
                    'subtotal' => $produk->harga * $qty,
                ];
            })
            ->filter()
            ->values();

        $subtotalProduk = $items->sum('subtotal');
        $ongkir         = $items->isNotEmpty() ? 20000 : 0;
        $total          = $subtotalProduk + $ongkir;

        return view('keranjang', compact('items', 'subtotalProduk', 'ongkir', 'total'));
    }


    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'aksi' => 'required|in:tambah,kurang',
        ]);

        $keranjang = session('keranjang', []);

        if (! isset($keranjang[$produk->id])) {
            return back();
        }

        if ($request->aksi === 'tambah') {
            $keranjang[$produk->id] = min($produk->stok, $keranjang[$produk->id] + 1);
        } else {
            $keranjang[$produk->id] = max(1, $keranjang[$produk->id] - 1);
        }

        session()->put('keranjang', $keranjang);

        return back();
    }


    public function destroy(Produk $produk)
    {
        $keranjang = session('keranjang', []);

        unset($keranjang[$produk->id]);

        session()->put('keranjang', $keranjang);

        return back()->with('success', "{$produk->nama} dihapus dari keranjang.");
    }


    public function promo(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50',
        ]);

        return back()->with('error', 'Kode promo tidak ditemukan atau sudah kedaluwarsa.');
    }
}