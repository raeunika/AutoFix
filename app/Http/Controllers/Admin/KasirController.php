<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksiKasir;
use App\Models\Produk;
use App\Models\TransaksiKasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    public function index()
    {
        return view('admin.kasir');
    }

    public function cariProduk(Request $request)
{
    $produk = Produk::where('nama', 'like', '%'.$request->q.'%')
        ->where('stok', '>', 0)
        ->select('id', 'nama', 'harga', 'stok')
        ->limit(10)
        ->get();

    return response()->json($produk);
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pembeli' => 'nullable|string|max:100',
            'metode_bayar' => 'required|in:tunai,qris',
            'uang_dibayar' => 'nullable|integer|min:0',
            'item' => 'required|array|min:1',
            'item.*.id' => 'required|exists:produks,id',
            'item.*.qty' => 'required|integer|min:1',
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $total = 0;
            $detailSiap = [];

            foreach ($data['item'] as $baris) {
                $produk = Produk::lockForUpdate()->findOrFail($baris['id']);

                if ($produk->stok < $baris['qty']) {
                    abort(422, __('kasir.stok_kurang', ['nama' => $produk->nama]));
                }

                $subtotal = $produk->harga * $baris['qty'];
                $total += $subtotal;

                $detailSiap[] = [
                    'sparepart_id' => $produk->id,
                    'nama_sparepart' => $produk->nama,
                    'harga_satuan' => $produk->harga,
                    'qty' => $baris['qty'],
                    'subtotal' => $subtotal,
                ];

                $produk->decrement('stok', $baris['qty']);
            }

            $kembalian = null;
            if ($data['metode_bayar'] === 'tunai') {
                if (($data['uang_dibayar'] ?? 0) < $total) {
                    abort(422, __('kasir.uang_kurang'));
                }
                $kembalian = $data['uang_dibayar'] - $total;
            }

            $transaksi = TransaksiKasir::create([
                'nomor_transaksi' => 'TRX-'.now()->format('Ymd').'-'.str_pad(TransaksiKasir::whereDate('created_at', now())->count() + 1, 4, '0', STR_PAD_LEFT),
                'nama_pembeli' => $data['nama_pembeli'] ?: __('kasir.pelanggan_umum'),
                'metode_bayar' => $data['metode_bayar'],
                'total' => $total,
                'uang_dibayar' => $data['uang_dibayar'] ?? null,
                'kembalian' => $kembalian,
                'admin_id' => Auth::id(),
            ]);

            foreach ($detailSiap as $baris) {
                $transaksi->detail()->create($baris);
            }

            return $transaksi;
        });

        return redirect()->route('admin.kasir.struk', $transaksi);
    }

    public function struk(TransaksiKasir $transaksiKasir)
    {
        $transaksiKasir->load('detail');

        return view('admin.struk', compact('transaksiKasir'));
    }
}