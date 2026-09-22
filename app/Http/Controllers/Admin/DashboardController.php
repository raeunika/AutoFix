<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $totalProduk = 156;
        $produkBaruMinggu = 3;

        $bookingHariIni = 12;
        $bookingAntrean = 3;

        $pendapatanBulanIni = 45500000;
        $pendapatanYoy = 12;

        $pelangganBaru = 28;

        $today = Carbon::now();
        $lastUpdated = Carbon::now()->subMinutes(5);

        $pendapatanBulanan = collect([
            ['label' => 'Januari', 'value' => 12.4],
            ['label' => 'Februari', 'value' => 15.1],
            ['label' => 'Maret', 'value' => 18.5],
            ['label' => 'April', 'value' => 22.8],
            ['label' => 'Mei', 'value' => 20.2],
            ['label' => 'Juni', 'value' => 26.5],
        ]);

        $kategoriServis = collect([
            ['label' => 'Servis Rutin', 'persen' => 35, 'color' => '#576898'],
            ['label' => 'Ganti Oli', 'persen' => 25, 'color' => '#16a34a'],
            ['label' => 'Tune Up', 'persen' => 15, 'color' => '#f59e0b'],
            ['label' => 'Ganti Ban', 'persen' => 12, 'color' => '#3b82f6'],
            ['label' => 'Lainnya', 'persen' => 13, 'color' => '#94a3b8'],
        ]);

        $pesananTerbaru = collect([
            [
                'id_pesanan' => 'ORD-9821',
                'pelanggan' => 'Rian Hermawan',
                'produk' => 'Oli Motul 5100 4T',
                'total_bayar' => 145000,
                'status' => 'selesai',
            ],
            [
                'id_pesanan' => 'ORD-9822',
                'pelanggan' => 'Siti Rahmawati',
                'produk' => 'Kampas Rem Daytona',
                'total_bayar' => 85000,
                'status' => 'diproses',
            ],
            [
                'id_pesanan' => 'ORD-9823',
                'pelanggan' => 'Budi Prasetyo',
                'produk' => 'Ban Michelin Pilot Street',
                'total_bayar' => 450000,
                'status' => 'pending',
            ],
        ])->map(fn ($item) => (object) $item);

        $bookingTerjadwal = collect([
            [
                'id_booking' => 'BKG-1102',
                'pelanggan' => 'Agus Setiawan',
                'layanan' => 'Tune Up Berkala + Ganti Oli',
                'tanggal' => Carbon::parse('2026-02-05'),
                'jam' => '09:00',
                'status' => 'diproses',
            ],
            [
                'id_booking' => 'BKG-1103',
                'pelanggan' => 'Dewi Lestari',
                'layanan' => 'Ganti Ban Luar Belakang',
                'tanggal' => Carbon::parse('2026-02-05'),
                'jam' => '11:00',
                'status' => 'selesai',
            ],
            [
                'id_booking' => 'BKG-1104',
                'pelanggan' => 'Hendra Wijaya',
                'layanan' => 'Overhaul Mesin Utama',
                'tanggal' => Carbon::parse('2026-02-06'),
                'jam' => '14:00',
                'status' => 'pending',
            ],
        ])->map(fn ($item) => (object) $item);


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
            'kategoriServis',
            'pesananTerbaru',
            'bookingTerjadwal',
        ));
    }
}