<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pesanan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Satu halaman Laporan per bulan:
 *  - penjualan sparepart (tabel pesanan, status "dibayar")
 *  - pelanggan baru (tabel users)
 *  - booking layanan: datang ke bengkel / jemput motor / home service (tabel bookings)
 * Halaman web dan PDF memakai data yang sama (lihat kumpulkanData()).
 */
class LaporanController extends Controller
{
    private const TIPE = [
        'bengkel'      => 'Datang ke Bengkel',
        'jemput'       => 'Jemput Motor',
        'home_service' => 'Home Service',
    ];

    private const STATUS_BOOKING = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

    // halaman laporan di browser
    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->kumpulkanData($request));
    }

    // unduh PDF (isi sama dengan halaman, tapi daftar tidak dipotong)
    public function export(Request $request)
    {
        $data = $this->kumpulkanData($request);
        $data['dicetak'] = now();

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download(sprintf('laporan-%04d-%02d.pdf', $data['tahun'], $data['bulan']));
    }

    /* ------------------------------------------------------------------ */

    private function kumpulkanData(Request $request): array
    {
        $request->validate([
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2100'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
        ]);

        // default: bulan & tahun sekarang
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = (int) $request->input('bulan', now()->month);

        $awal  = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        // ================= 1. PENJUALAN SPAREPART =================
        // pesanan berstatus "dibayar" pada bulan terpilih (sama dengan definisi di dashboard)
        $dibayarBulan = fn () => Pesanan::where('status', 'dibayar')
            ->whereBetween('created_at', [$awal, $akhir]);

        $pendapatan    = (int) $dibayarBulan()->sum('total');
        $jumlahPesanan = $dibayarBulan()->count();

        // uang yang belum masuk
        $menungguQuery = Pesanan::where('status', 'menunggu_pembayaran')
            ->whereBetween('created_at', [$awal, $akhir]);
        $menungguJumlah = (clone $menungguQuery)->count();
        $menungguNilai  = (int) (clone $menungguQuery)->sum('total');

        // 5 produk terlaris bulan ini
        $produkTerlaris = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id', '=', 'd.pesanan_id')
            ->where('p.status', 'dibayar')
            ->whereBetween('p.created_at', [$awal, $akhir])
            ->groupBy('d.produk_id', 'd.nama_produk')
            ->selectRaw('d.nama_produk, SUM(d.qty) as terjual, SUM(d.subtotal) as omzet')
            ->orderByDesc('terjual')
            ->limit(5)
            ->get();

        // 5 pelanggan dengan belanja terbesar bulan ini
        $pelangganTeratas = $dibayarBulan()
            ->select('user_id', DB::raw('COUNT(*) as pesanan'), DB::raw('SUM(total) as belanja'))
            ->groupBy('user_id')
            ->orderByDesc('belanja')
            ->limit(5)
            ->with('user')
            ->get();

        // ================= 2. PELANGGAN BARU =================
        $pelangganBaruList = $this->queryPelanggan()
            ->whereBetween('created_at', [$awal, $akhir])
            ->latest()
            ->get();

        $totalPelanggan = $this->queryPelanggan()->count();

        // ================= 3. BOOKING LAYANAN =================
        $bookings = Booking::with(['user', 'montir'])
            ->whereDate('tanggal', '>=', $awal->toDateString())
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();

        // jumlah per jenis layanan (kolom kosong dianggap "bengkel")
        $perTipe = collect(self::TIPE)->map(function ($label, $kode) use ($bookings) {
            $grup = $bookings->filter(fn ($b) => ($b->tipe_layanan ?: 'bengkel') === $kode);

            return (object) [
                'label'   => $label,
                'total'   => $grup->count(),
                'selesai' => $grup->where('status', 'selesai')->count(),
                'batal'   => $grup->where('status', 'dibatalkan')->count(),
            ];
        })->values();

        // jumlah per status
        $perStatus = collect(self::STATUS_BOOKING)->mapWithKeys(
            fn ($s) => [$s => $bookings->where('status', $s)->count()]
        );

        $totalBooking = $bookings->count();
        $batalPersen  = $totalBooking > 0
            ? round($perStatus['dibatalkan'] / $totalBooking * 100, 1)
            : 0;

        // beban kerja per montir
        $rekapMontir = $bookings
            ->groupBy(fn ($b) => $b->montir->nama ?? 'Belum ditugaskan')
            ->map(fn ($grup, $nama) => (object) [
                'nama'    => $nama,
                'total'   => $grup->count(),
                'selesai' => $grup->where('status', 'selesai')->count(),
                'batal'   => $grup->where('status', 'dibatalkan')->count(),
            ])
            ->sortByDesc('total')
            ->values();

        // ================= 4. REKAP 12 BULAN (untuk grafik & tabel tahunan) =================
        $pesananPerBulan = Pesanan::where('status', 'dibayar')
            ->whereYear('created_at', $tahun)
            ->selectRaw('MONTH(created_at) as b, COUNT(*) as n, SUM(total) as jumlah')
            ->groupBy('b')
            ->get()
            ->keyBy('b');

        $bookingPerBulan = Booking::whereYear('tanggal', $tahun)
            ->where('status', '!=', 'dibatalkan')
            ->selectRaw('MONTH(tanggal) as b, COUNT(*) as n')
            ->groupBy('b')
            ->pluck('n', 'b');

        $pelangganPerBulan = $this->queryPelanggan()
            ->whereYear('created_at', $tahun)
            ->selectRaw('MONTH(created_at) as b, COUNT(*) as n')
            ->groupBy('b')
            ->pluck('n', 'b');

        $rekapTahunan = collect(range(1, 12))->map(fn ($m) => (object) [
            'nomor'     => $m,
            'label'     => Carbon::create($tahun, $m, 1)->translatedFormat('F'),
            'singkat'   => Carbon::create($tahun, $m, 1)->translatedFormat('M'),
            'pesanan'   => (int) ($pesananPerBulan[$m]->n ?? 0),
            'pendapatan' => (int) ($pesananPerBulan[$m]->jumlah ?? 0),
            'booking'   => (int) ($bookingPerBulan[$m] ?? 0),
            'pelanggan' => (int) ($pelangganPerBulan[$m] ?? 0),
        ]);

        // ================= 5. KARTU RINGKASAN =================
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

        $stats = [
            [
                'label' => 'Pendapatan Sparepart',
                'value' => $rupiah($pendapatan),
                'sub'   => $jumlahPesanan . ' pesanan dibayar',
            ],
            [
                'label' => 'Pelanggan Baru',
                'value' => number_format($pelangganBaruList->count(), 0, ',', '.'),
                'sub'   => 'Total pelanggan: ' . number_format($totalPelanggan, 0, ',', '.'),
            ],
            [
                'label' => 'Total Booking Layanan',
                'value' => number_format($totalBooking, 0, ',', '.'),
                'sub'   => $perStatus['selesai'] . ' selesai · ' . $perStatus['dibatalkan'] . ' dibatalkan',
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'value' => $rupiah($menungguNilai),
                'sub'   => $menungguJumlah . ' pesanan sparepart',
            ],
        ];

        return [
            'tahun'             => $tahun,
            'bulan'             => $bulan,
            'namaBulan'         => $awal->translatedFormat('F'),
            'daftarBulan'       => collect(range(1, 12))->mapWithKeys(
                fn ($m) => [$m => Carbon::create($tahun, $m, 1)->translatedFormat('F')]
            )->all(),
            'daftarTahun'       => range(now()->year, now()->year - 4),
            'stats'             => $stats,
            'rekapTahunan'      => $rekapTahunan,
            'maxPendapatan'     => (int) $rekapTahunan->max('pendapatan'),
            'produkTerlaris'    => $produkTerlaris,
            'pelangganTeratas'  => $pelangganTeratas,
            'pelangganBaruList' => $pelangganBaruList,
            'perTipe'           => $perTipe,
            'perStatus'         => $perStatus,
            'batalPersen'       => $batalPersen,
            'bookings'          => $bookings,
            'rekapMontir'       => $rekapMontir,
            'tipeLabel'         => self::TIPE,
        ];
    }

    // pelanggan = semua user yang bukan admin
    private function queryPelanggan()
    {
        return User::where(fn ($q) => $q->whereNull('role')->orWhere('role', '!=', 'admin'));
    }
}