<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    private const PER_HALAMAN = 6;
    private const KAPASITAS_MONTIR = 5;

    // Tanggal acuan data dummy. Ganti dengan now() saat sudah pakai database.
    private const TANGGAL_ACUAN = '2026-02-04';
    private const DARI_DEFAULT = '2026-01-01';

    private const SPESIALISASI = [
        'Mesin & Tune Up',
        'CVT & Matic',
        'Rem & Suspensi',
        'Kelistrikan',
        'Servis Rutin',
        'Ban & Velg',
    ];

    // transaksi

    public function transaksi(Request $request)
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $paginator = $this->paginate($this->filterTransaksi($request), $request);

        // Kartu ringkasan (nilainya sama dengan dashboard)
        $stats = [
            [
                'label' => __('dashboard.total_produk'),
                'value' => number_format(156, 0, ',', '.'),
                'sub' => __('dashboard.produk_baru_minggu_ini', ['jumlah' => 3]),
                'icon' => 'box',
            ],
            [
                'label' => __('dashboard.booking_hari_ini'),
                'value' => number_format(12, 0, ',', '.'),
                'sub' => __('dashboard.booking_dalam_antrean', ['jumlah' => 3]),
                'icon' => 'calendar',
            ],
            [
                'label' => __('dashboard.pendapatan_bulan_ini'),
                'value' => 'Rp ' . number_format(45500000, 0, ',', '.'),
                'sub' => __('dashboard.yoy_naik', ['persen' => 12]),
                'icon' => 'trend',
            ],
            [
                'label' => __('dashboard.pelanggan_baru'),
                'value' => number_format(28, 0, ',', '.'),
                'sub' => __('dashboard.kenaikan_pesat'),
                'icon' => 'user-plus',
            ],
        ];

        return view('admin.laporan.transaksi', compact('dari', 'sampai', 'paginator', 'stats'));
    }

    /* =====================================================================
     |  PELANGGAN
     * ===================================================================== */

    public function pelanggan(Request $request)
    {
        $semua = $this->dataPelanggan();
        $acuan = Carbon::parse(self::TANGGAL_ACUAN);

        $stats = [
            [
                'label' => __('laporan.total_pelanggan'),
                'value' => number_format($semua->count(), 0, ',', '.'),
                'sub' => __('laporan.jumlah_nonaktif', ['jumlah' => $semua->where('status', 'nonaktif')->count()]),
                'icon' => 'users',
            ],
            [
                'label' => __('laporan.pelanggan_aktif'),
                'value' => number_format($semua->where('status', 'aktif')->count(), 0, ',', '.'),
                'icon' => 'check',
            ],
            [
                'label' => __('laporan.pelanggan_baru_30_hari'),
                'value' => number_format(
                    $semua->filter(fn ($p) => $p->bergabung->gte($acuan->copy()->subDays(30)))->count(),
                    0, ',', '.'
                ),
                'icon' => 'user-plus',
            ],
            [
                'label' => __('laporan.total_belanja'),
                'value' => 'Rp ' . number_format($semua->sum('total_belanja'), 0, ',', '.'),
                'sub' => __('laporan.dari_transaksi_selesai'),
                'icon' => 'wallet',
            ],
        ];

        $paginator = $this->paginate($this->filterPelanggan($request), $request);

        return view('admin.laporan.pelanggan', compact('paginator', 'stats'));
    }

    public function pelangganStore(Request $request)
    {
        $request->validate($this->aturanPelanggan(), [], __('laporan.atribut'));

        return back()->with('sukses', __('laporan.pelanggan_ditambahkan'));
    }

    public function pelangganUpdate(Request $request, string $id)
    {
        abort_unless($this->dataPelanggan()->contains('id', $id), 404);

        $request->validate($this->aturanPelanggan(), [], __('laporan.atribut'));

        return back()->with('sukses', __('laporan.pelanggan_diperbarui'));
    }

    public function pelangganDestroy(string $id)
    {
        abort_unless($this->dataPelanggan()->contains('id', $id), 404);

        // TODO: hapus dari database, mis. Pelanggan::findOrFail($id)->delete();

        return back()->with('sukses', __('laporan.pelanggan_dihapus'));
    }

    /* =====================================================================
     |  MONTIR
     * ===================================================================== */

    public function montir(Request $request)
    {
        $semua = $this->dataMontir();
        $kapasitasMaks = self::KAPASITAS_MONTIR;
        $spesialisasiList = self::SPESIALISASI;

        $kapasitasTotal = $semua->where('status_kerja', 'aktif')->count() * $kapasitasMaks;

        $stats = [
            [
                'label' => __('laporan.total_montir'),
                'value' => number_format($semua->count(), 0, ',', '.'),
                'sub' => __('laporan.jumlah_cuti', ['jumlah' => $semua->where('status', 'cuti')->count()]),
                'icon' => 'users',
            ],
            [
                'label' => __('laporan.montir_tersedia'),
                'value' => number_format($semua->where('status', 'tersedia')->count(), 0, ',', '.'),
                'icon' => 'check',
            ],
            [
                'label' => __('laporan.montir_penuh'),
                'value' => number_format($semua->where('status', 'penuh')->count(), 0, ',', '.'),
                'icon' => 'alert',
            ],
            [
                'label' => __('laporan.total_job_aktif'),
                'value' => number_format($semua->sum('beban'), 0, ',', '.'),
                'sub' => __('laporan.dari_kapasitas', ['maks' => $kapasitasTotal]),
                'icon' => 'briefcase',
            ],
        ];

        $paginator = $this->paginate($this->filterMontir($request), $request);

        return view('admin.laporan.montir', compact('paginator', 'stats', 'kapasitasMaks', 'spesialisasiList'));
    }

    public function montirStore(Request $request)
    {
        $request->validate($this->aturanMontir(), [], __('laporan.atribut'));

        // TODO: simpan ke database, mis. Montir::create($request->validated());

        return back()->with('sukses', __('laporan.montir_ditambahkan'));
    }

    public function montirUpdate(Request $request, string $id)
    {
        abort_unless($this->dataMontir()->contains('id', $id), 404);

        $request->validate($this->aturanMontir(), [], __('laporan.atribut'));

        // TODO: perbarui di database, mis. Montir::findOrFail($id)->update($request->validated());

        return back()->with('sukses', __('laporan.montir_diperbarui'));
    }

    public function montirDestroy(string $id)
    {
        abort_unless($this->dataMontir()->contains('id', $id), 404);

        // TODO: hapus dari database, mis. Montir::findOrFail($id)->delete();

        return back()->with('sukses', __('laporan.montir_dihapus'));
    }

    /* =====================================================================
     |  EXPORT CSV (mengikuti filter yang sedang aktif, tanpa paginasi)
     * ===================================================================== */

    public function export(Request $request, string $jenis): StreamedResponse
    {
        [$header, $baris] = match ($jenis) {
            'transaksi' => [
                [
                    __('laporan.id_transaksi'), __('laporan.pelanggan'), __('laporan.jenis'),
                    __('laporan.item'), __('laporan.total'), __('laporan.tanggal'), __('laporan.status'),
                ],
                $this->filterTransaksi($request)->map(fn ($t) => [
                    $t->id, $t->pelanggan, __('laporan.jenis_' . $t->jenis),
                    $t->item, $t->total, $t->tanggal->format('Y-m-d'), __('laporan.status_' . $t->status),
                ]),
            ],
            'pelanggan' => [
                [
                    __('laporan.id_pelanggan'), __('laporan.pelanggan'), __('laporan.email'), __('laporan.telepon'),
                    __('laporan.motor'), __('laporan.total_transaksi'), __('laporan.total_belanja'),
                    __('laporan.bergabung'), __('laporan.status'),
                ],
                $this->filterPelanggan($request)->map(fn ($p) => [
                    $p->id, $p->nama, $p->email, $p->telepon, $p->motor, $p->total_transaksi,
                    $p->total_belanja, $p->bergabung->format('Y-m-d'), __('laporan.status_' . $p->status),
                ]),
            ],
            'montir' => [
                [
                    __('laporan.id_montir'), __('laporan.montir'), __('laporan.telepon'), __('laporan.spesialisasi'),
                    __('laporan.pengalaman'), __('laporan.beban_kerja'), __('laporan.status'),
                ],
                $this->filterMontir($request)->map(fn ($m) => [
                    $m->id, $m->nama, $m->telepon, $m->spesialisasi,
                    __('laporan.pengalaman_tahun', ['tahun' => $m->pengalaman]),
                    $m->beban . '/' . self::KAPASITAS_MONTIR, __('laporan.status_' . $m->status),
                ]),
            ],
            default => abort(404),
        };

        $namaFile = "laporan-{$jenis}-" . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($header, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8 dengan benar
            fputcsv($out, $header);
            foreach ($baris as $b) {
                fputcsv($out, $b);
            }
            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* =====================================================================
     |  FILTER & UTILITAS
     * ===================================================================== */

    private function rentangTanggal(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [], __('laporan.atribut'));

        return [
            $request->input('dari') ?: self::DARI_DEFAULT,
            $request->input('sampai') ?: self::TANGGAL_ACUAN,
        ];
    }

    private function filterTransaksi(Request $request): Collection
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $dari = Carbon::parse($dari)->startOfDay();
        $sampai = Carbon::parse($sampai)->endOfDay();

        return $this->dataTransaksi()
            ->filter(fn ($t) => $t->tanggal->between($dari, $sampai))
            ->values();
    }

    private function filterPelanggan(Request $request): Collection
    {
        $q = mb_strtolower(trim((string) $request->input('q', '')));
        $status = $request->input('status');

        return $this->dataPelanggan()
            ->when($q !== '', fn ($c) => $c->filter(
                fn ($p) => str_contains(
                    mb_strtolower(implode(' ', [$p->id, $p->nama, $p->email, $p->telepon, $p->motor])),
                    $q
                )
            ))
            ->when($status, fn ($c) => $c->where('status', $status))
            ->values();
    }

    private function filterMontir(Request $request): Collection
    {
        $q = mb_strtolower(trim((string) $request->input('q', '')));
        $status = $request->input('status');

        return $this->dataMontir()
            ->when($q !== '', fn ($c) => $c->filter(
                fn ($m) => str_contains(
                    mb_strtolower(implode(' ', [$m->id, $m->nama, $m->telepon, $m->spesialisasi])),
                    $q
                )
            ))
            ->when($status, fn ($c) => $c->where('status', $status))
            ->values();
    }

    private function paginate(Collection $items, Request $request): LengthAwarePaginator
    {
        $total = $items->count();
        $terakhir = max(1, (int) ceil($total / self::PER_HALAMAN));
        $halaman = min(max(1, (int) $request->input('page', 1)), $terakhir);

        return new LengthAwarePaginator(
            $items->forPage($halaman, self::PER_HALAMAN)->values(),
            $total,
            self::PER_HALAMAN,
            $halaman,
            ['path' => $request->url(), 'query' => $request->except('page')],
        );
    }

    private function aturanPelanggan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'motor' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }

    private function aturanMontir(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'spesialisasi' => ['required', Rule::in(self::SPESIALISASI)],
            'pengalaman' => ['required', 'integer', 'min:0', 'max:60'],
            'status_kerja' => ['required', Rule::in(['aktif', 'cuti'])],
        ];
    }

    /* =====================================================================
     |  DATA DUMMY (ganti dengan query Eloquent nanti)
     * ===================================================================== */

    private function dataTransaksi(): Collection
    {
        return collect([
            ['id' => 'TX-1090', 'pelanggan' => 'Rian Hermawan', 'jenis' => 'produk', 'item' => 'Oli Motul 5100 4T', 'total' => 145000, 'tanggal' => '2026-02-04', 'status' => 'selesai'],
            ['id' => 'TX-1089', 'pelanggan' => 'Siti Rahmawati', 'jenis' => 'servis', 'item' => 'Tune Up Berkala + Jasa', 'total' => 120000, 'tanggal' => '2026-02-04', 'status' => 'selesai'],
            ['id' => 'TX-1088', 'pelanggan' => 'Budi Prasetyo', 'jenis' => 'servis', 'item' => 'Ganti Ban Michelin Pilot', 'total' => 485000, 'tanggal' => '2026-02-03', 'status' => 'diproses'],
            ['id' => 'TX-1087', 'pelanggan' => 'Ahmad Subagio', 'jenis' => 'produk', 'item' => 'Kampas Rem Daytona', 'total' => 85000, 'tanggal' => '2026-02-03', 'status' => 'selesai'],
            ['id' => 'TX-1086', 'pelanggan' => 'Hendra Wijaya', 'jenis' => 'servis', 'item' => 'Overhaul Mesin Utama', 'total' => 900000, 'tanggal' => '2026-02-02', 'status' => 'pending'],
            ['id' => 'TX-1085', 'pelanggan' => 'Dewi Lestari', 'jenis' => 'produk', 'item' => 'Aki Yuasa YTZ6V', 'total' => 265000, 'tanggal' => '2026-02-02', 'status' => 'selesai'],
            ['id' => 'TX-1084', 'pelanggan' => 'Agus Setiawan', 'jenis' => 'servis', 'item' => 'Ganti Oli + Servis Rutin', 'total' => 175000, 'tanggal' => '2026-02-01', 'status' => 'selesai'],
            ['id' => 'TX-1083', 'pelanggan' => 'Farhan Hakim', 'jenis' => 'produk', 'item' => 'Busi NGK Iridium', 'total' => 98000, 'tanggal' => '2026-02-01', 'status' => 'selesai'],
            ['id' => 'TX-1082', 'pelanggan' => 'Amelia Putri', 'jenis' => 'servis', 'item' => 'Servis CVT', 'total' => 210000, 'tanggal' => '2026-01-31', 'status' => 'selesai'],
            ['id' => 'TX-1081', 'pelanggan' => 'Rizky Pratama', 'jenis' => 'produk', 'item' => 'Filter Udara Yamaha', 'total' => 72000, 'tanggal' => '2026-01-30', 'status' => 'selesai'],
            ['id' => 'TX-1080', 'pelanggan' => 'Citra Lestari', 'jenis' => 'servis', 'item' => 'Ganti Kampas Rem + Jasa', 'total' => 130000, 'tanggal' => '2026-01-29', 'status' => 'diproses'],
            ['id' => 'TX-1079', 'pelanggan' => 'Denny Hidayat', 'jenis' => 'produk', 'item' => 'Ban Dunlop 90/90-14', 'total' => 320000, 'tanggal' => '2026-01-28', 'status' => 'selesai'],
            ['id' => 'TX-1078', 'pelanggan' => 'Rian Hermawan', 'jenis' => 'servis', 'item' => 'Tune Up Berkala', 'total' => 95000, 'tanggal' => '2026-01-26', 'status' => 'selesai'],
            ['id' => 'TX-1077', 'pelanggan' => 'Siti Rahmawati', 'jenis' => 'produk', 'item' => 'Oli Shell Advance AX7', 'total' => 68000, 'tanggal' => '2026-01-24', 'status' => 'selesai'],
            ['id' => 'TX-1076', 'pelanggan' => 'Budi Prasetyo', 'jenis' => 'servis', 'item' => 'Ganti Rantai + Gir Set', 'total' => 350000, 'tanggal' => '2026-01-22', 'status' => 'selesai'],
            ['id' => 'TX-1075', 'pelanggan' => 'Hendra Wijaya', 'jenis' => 'produk', 'item' => 'Lampu LED Osram', 'total' => 155000, 'tanggal' => '2026-01-20', 'status' => 'pending'],
            ['id' => 'TX-1074', 'pelanggan' => 'Dewi Lestari', 'jenis' => 'servis', 'item' => 'Servis Rem Depan', 'total' => 110000, 'tanggal' => '2026-01-18', 'status' => 'selesai'],
            ['id' => 'TX-1073', 'pelanggan' => 'Agus Setiawan', 'jenis' => 'produk', 'item' => 'Kampas Kopling Aspira', 'total' => 140000, 'tanggal' => '2026-01-15', 'status' => 'selesai'],
        ])->map(function ($item) {
            $item['tanggal'] = Carbon::parse($item['tanggal']);

            return (object) $item;
        });
    }

    private function dataPelanggan(): Collection
    {
        $transaksi = $this->dataTransaksi();

        return collect([
            ['id' => 'PLG-001', 'nama' => 'Rian Hermawan', 'email' => 'rian.hermawan@mail.com', 'telepon' => '0812-3456-7001', 'motor' => 'Yamaha NMAX 155', 'bergabung' => '2025-03-12', 'status' => 'aktif'],
            ['id' => 'PLG-002', 'nama' => 'Siti Rahmawati', 'email' => 'siti.rahmawati@mail.com', 'telepon' => '0821-3456-7002', 'motor' => 'Honda Vario 125', 'bergabung' => '2025-04-02', 'status' => 'aktif'],
            ['id' => 'PLG-003', 'nama' => 'Budi Prasetyo', 'email' => 'budi.prasetyo@mail.com', 'telepon' => '0857-3456-7003', 'motor' => 'Suzuki Satria F150', 'bergabung' => '2025-05-19', 'status' => 'aktif'],
            ['id' => 'PLG-004', 'nama' => 'Ahmad Subagio', 'email' => 'ahmad.subagio@mail.com', 'telepon' => '0813-3456-7004', 'motor' => 'Honda CB150R', 'bergabung' => '2025-06-08', 'status' => 'aktif'],
            ['id' => 'PLG-005', 'nama' => 'Hendra Wijaya', 'email' => 'hendra.wijaya@mail.com', 'telepon' => '0819-3456-7005', 'motor' => 'Kawasaki Ninja 250', 'bergabung' => '2025-07-21', 'status' => 'nonaktif'],
            ['id' => 'PLG-006', 'nama' => 'Dewi Lestari', 'email' => 'dewi.lestari@mail.com', 'telepon' => '0878-3456-7006', 'motor' => 'Honda Scoopy FI', 'bergabung' => '2025-08-14', 'status' => 'aktif'],
            ['id' => 'PLG-007', 'nama' => 'Agus Setiawan', 'email' => 'agus.setiawan@mail.com', 'telepon' => '0812-3456-7007', 'motor' => 'Yamaha Aerox 155', 'bergabung' => '2025-09-30', 'status' => 'aktif'],
            ['id' => 'PLG-008', 'nama' => 'Farhan Hakim', 'email' => 'farhan.hakim@mail.com', 'telepon' => '0812-3456-7890', 'motor' => 'Yamaha Lexi (2020)', 'bergabung' => '2025-11-05', 'status' => 'aktif'],
            ['id' => 'PLG-009', 'nama' => 'Amelia Putri', 'email' => 'amelia.putri@mail.com', 'telepon' => '0821-9876-5432', 'motor' => 'Honda Scoopy FI', 'bergabung' => '2025-12-11', 'status' => 'aktif'],
            ['id' => 'PLG-010', 'nama' => 'Rizky Pratama', 'email' => 'rizky.pratama@mail.com', 'telepon' => '0857-1122-3344', 'motor' => 'Kawasaki KLX 150', 'bergabung' => '2026-01-08', 'status' => 'aktif'],
            ['id' => 'PLG-011', 'nama' => 'Citra Lestari', 'email' => 'citra.lestari@mail.com', 'telepon' => '0813-8899-0011', 'motor' => 'Honda Beat Pop', 'bergabung' => '2026-01-15', 'status' => 'aktif'],
            ['id' => 'PLG-012', 'nama' => 'Denny Hidayat', 'email' => 'denny.hidayat@mail.com', 'telepon' => '0819-4455-6677', 'motor' => 'Yamaha WR 155R', 'bergabung' => '2026-01-27', 'status' => 'nonaktif'],
        ])->map(function ($p) use ($transaksi) {
            $miliknya = $transaksi->where('pelanggan', $p['nama']);

            $p['bergabung'] = Carbon::parse($p['bergabung']);
            $p['total_transaksi'] = $miliknya->count();
            $p['total_belanja'] = $miliknya->where('status', 'selesai')->sum('total');

            return (object) $p;
        })->values();
    }

    private function dataMontir(): Collection
    {
        return collect([
            ['id' => 'MTR-001', 'nama' => 'Budi Santoso', 'telepon' => '0812-1100-2001', 'spesialisasi' => 'Mesin & Tune Up', 'pengalaman' => 8, 'beban' => 2, 'status_kerja' => 'aktif'],
            ['id' => 'MTR-002', 'nama' => 'Andi Wijaya', 'telepon' => '0813-1100-2002', 'spesialisasi' => 'CVT & Matic', 'pengalaman' => 6, 'beban' => 4, 'status_kerja' => 'aktif'],
            ['id' => 'MTR-003', 'nama' => 'Rudi Hermawan', 'telepon' => '0821-1100-2003', 'spesialisasi' => 'Rem & Suspensi', 'pengalaman' => 10, 'beban' => 5, 'status_kerja' => 'aktif'],
            ['id' => 'MTR-004', 'nama' => 'Aris Prayogo', 'telepon' => '0857-1100-2004', 'spesialisasi' => 'Kelistrikan', 'pengalaman' => 4, 'beban' => 1, 'status_kerja' => 'aktif'],
            ['id' => 'MTR-005', 'nama' => 'Joko Susilo', 'telepon' => '0858-1100-2005', 'spesialisasi' => 'Servis Rutin', 'pengalaman' => 5, 'beban' => 3, 'status_kerja' => 'aktif'],
            ['id' => 'MTR-006', 'nama' => 'Eko Prasetyo', 'telepon' => '0819-1100-2006', 'spesialisasi' => 'Mesin & Tune Up', 'pengalaman' => 12, 'beban' => 0, 'status_kerja' => 'cuti'],
            ['id' => 'MTR-007', 'nama' => 'Bayu Nugroho', 'telepon' => '0878-1100-2007', 'spesialisasi' => 'Ban & Velg', 'pengalaman' => 3, 'beban' => 3, 'status_kerja' => 'aktif'],
        ])->map(function ($m) {
            // Status tampilan diturunkan dari status kerja + beban kerja harian
            $m['status'] = match (true) {
                $m['status_kerja'] === 'cuti' => 'cuti',
                $m['beban'] >= self::KAPASITAS_MONTIR => 'penuh',
                default => 'tersedia',
            };

            return (object) $m;
        })->values();
    }
}