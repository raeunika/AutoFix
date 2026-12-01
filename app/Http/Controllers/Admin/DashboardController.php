<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Booking;

use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
// ===== Kartu ringkasan =====
        $totalProduk = Produk::count();
        $produkBaruMinggu = Produk::where('created_at', '>=', now()->subWeek())->count();

        $bookingHariIni = Booking::whereDate('tanggal', today())
        ->where('status', '!=', 'dibatalkan')
        ->count();

        $bookingAntrean = Booking::whereDate('tanggal', today())
            ->where('status', 'menunggu')   // sebelumnya 'pending', padahal status di sistem kamu 'menunggu'
            ->count();

        $pendapatanBulanIni = Pesanan::where('status', 'dibayar')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');
        $pendapatanYoy = 12; // masih dummy

        $pelangganBaru = User::where('created_at', '>=', now()->startOfMonth())->count();

        $today = Carbon::now();
        $lastUpdated = Carbon::now()->subMinutes(5);

        // ===== Grafik pendapatan bulanan =====
        $perBulan = Pesanan::where('status', 'dibayar')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as bulan, SUM(total) as jumlah')
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');

        $pendapatanBulanan = collect(range(1, 12))->map(fn ($m) => [
            'label' => Carbon::create(null, $m, 1)->translatedFormat('F'),
            'value' => round(($perBulan[$m] ?? 0) / 1000000, 1),
        ]);

        // ===== Pesanan terbaru =====
        $pesananTerbaru = Pesanan::with('detail')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($p) {
                $pertama = $p->detail->first();
                $lainnya = $p->detail->count() - 1;

                return (object) [
                    'id_pesanan'  => $p->kode_pesanan,
                    'pelanggan'   => $p->nama_penerima,
                    'produk'      => $pertama
                        ? $pertama->nama_produk . ($lainnya > 0 ? ' +' . $lainnya . ' lainnya' : '')
                        : '-',
                    'total_bayar' => $p->total,
                    'status'      => $p->status,
                ];
            });

        // booking
        $bookingTerjadwal = Booking::with('user')
            ->whereDate('tanggal', '>=', today())
            ->whereIn('status', ['menunggu', 'diproses'])
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->take(5)
            ->get()
            ->map(fn ($b) => (object) [
                'id_booking' => $b->kode_booking,
                'pelanggan'  => $b->user?->name ?? '-',
                'layanan'    => $b->layanan_nama,
                'tanggal'    => $b->tanggal,
                'jam'        => substr(str_replace('.', ':', $b->waktu), 0, 5),
                'status'     => $b->status,
        ]);

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkBaruMinggu',
            'bookingHariIni',
            'bookingAntrean',
            'pendapatanBulanIni',
            'pendapatanYoy',
            'pelangganBaru',
            'today',
            'lastUpdated',
            'pendapatanBulanan',
            'pesananTerbaru',
            'bookingTerjadwal',
        ));
    }
}