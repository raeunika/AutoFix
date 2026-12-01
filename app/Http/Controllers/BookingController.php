<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Montir;
use App\Models\Booking;
use App\Models\JamBooking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // bengkel = datang sendiri, jemput = motor dijemput, home_service = montir ke rumah
    private const TIPE_LAYANAN = ['bengkel', 'jemput', 'home_service'];

    public function index(Request $request)
    {
        $bulanParam = $request->query('bulan', now()->format('Y-m'));
        $bulanAktif = Carbon::createFromFormat('Y-m', $bulanParam)->startOfMonth();

        $tanggalTerpilih = $request->query('tanggal')
            ? Carbon::parse($request->query('tanggal'))
            : now();

        $tanggalTerpilihNilai = $tanggalTerpilih->format('Y-m-d');

        $waktuTerpilih = $request->query('waktu');

        // montir
        $kapasitasMaks = 5;
        // prioritas: old input -> query string (saat pindah tanggal) -> session
        $montirIdTerpilih = (string) old(
            'montir_id',
            $request->query('montir_id', session('booking.montir_id'))
        );

        // layanan: prioritas yang sama
        $tipeLayanan = (string) old(
            'tipe_layanan',
            $request->query('tipe_layanan', session('booking.tipe_layanan', 'bengkel'))
        );
        if (! in_array($tipeLayanan, self::TIPE_LAYANAN, true)) {
            $tipeLayanan = 'bengkel';
        }

        $alamatLayanan = (string) old(
            'alamat_layanan',
            $request->query('alamat_layanan', session('booking.alamat_layanan', ''))
        );

        $montirList = Montir::where('status', 'aktif')
            ->withCount([
                'bookings as jumlah_job' => fn ($q) => $q
                    ->whereDate('tanggal', $tanggalTerpilihNilai)
                    ->where('status', '!=', 'dibatalkan'),
            ])
            ->orderBy('nama')
            ->get()
            ->map(fn ($m) => [
                'id'     => $m->id,
                'nama'   => $m->nama,
                'jumlah' => $m->jumlah_job,
                'maks'   => $kapasitasMaks,
                'penuh'  => $m->jumlah_job >= $kapasitasMaks,
                'aktif'  => $montirIdTerpilih === (string) $m->id
                            && $m->jumlah_job < $kapasitasMaks,
            ])
            ->all();

        $montirTerpilihId = collect($montirList)->firstWhere('aktif', true)['id'] ?? '';

        // id semua montir aktif
        $montirAktifIds = collect($montirList)->pluck('id')->map(fn ($id) => (string) $id)->all();

        // semua booking aktif di tanggal terpilih; jam dinormalkan ke format "14.00"
        // supaya booking lama berformat "14:00" (dari admin) tetap terhitung
        $bookingTanggal = Booking::whereDate('tanggal', $tanggalTerpilihNilai)
            ->where('status', '!=', 'dibatalkan')
            ->get(['montir_id', 'waktu'])
            ->each(function ($b) {
                $b->waktu = JamBooking::keWaktu($b->waktu);
            });

        // jam yang sudah dipesan per montir
        // contoh: ['14.00' => ['1', '3'], '10.30' => ['2']]
        $terpesan = $bookingTanggal->whereNotNull('montir_id')
            ->groupBy('waktu')
            ->map(fn ($g) => $g->pluck('montir_id')->map(fn ($id) => (string) $id)->unique()->values()->all())
            ->all();

        // jumlah semua booking per jam, untuk kuota yang diatur admin
        // contoh: ['14.00' => 3]
        $jumlahPerJam = $bookingTanggal->countBy('waktu')->all();

        return view('booking', [
            'stepList' => $this->buatStepList(),
            'bulanAktif' => $bulanAktif->translatedFormat('F Y'),
            'bulanParam' => $bulanParam,
            'bulanSebelumnya' => $bulanAktif->copy()->subMonth()->format('Y-m'),
            'bulanBerikutnya' => $bulanAktif->copy()->addMonth()->format('Y-m'),
            'tanggalList' => $this->buatTanggalList($bulanAktif, $tanggalTerpilih),
            'tanggalTerpilihNilai' => $tanggalTerpilihNilai,
            'tanggalTerpilihLabel' => $tanggalTerpilih->translatedFormat('d M'),
            'waktuList' => $this->buatWaktuList($tanggalTerpilih, $waktuTerpilih, $terpesan, $montirAktifIds, $jumlahPerJam),
            'montirList' => $montirList,
            'montirTerpilihId' => $montirTerpilihId,
            'terpesan' => $terpesan,
            'layananList' => self::TIPE_LAYANAN,
            'tipeLayanan' => $tipeLayanan,
            'alamatLayanan' => $alamatLayanan,
        ]);
    }

    public function simpanWaktu(Request $request)
    {
        $data = $request->validate([
            'tanggal'        => ['required', 'date'],
            'waktu'          => ['required', 'regex:/^\d{2}\.\d{2}$/'],
            'montir_id'      => ['required', Rule::exists('montirs', 'id')->where('status', 'aktif')],
            'tipe_layanan'   => ['required', Rule::in(self::TIPE_LAYANAN)],
            'alamat_layanan' => ['nullable', 'required_if:tipe_layanan,jemput,home_service', 'string', 'max:500'],
        ], [
            'waktu.regex'                   => __('booking.jam_tidak_tersedia'),
            'montir_id.required'            => __('booking.montir_wajib'),
            'montir_id.exists'              => __('booking.montir_wajib'),
            'tipe_layanan.required'         => __('booking.layanan_wajib'),
            'tipe_layanan.in'               => __('booking.layanan_wajib'),
            'alamat_layanan.required_if'    => __('booking.alamat_wajib'),
            'alamat_layanan.max'            => __('booking.alamat_wajib'),
        ]);

        // jam harus slot aktif milik admin dan kuotanya belum habis
        $slot = JamBooking::aktif()
            ->where('jam', JamBooking::keInput($data['waktu']) . ':00')
            ->first();

        if (! $slot) {
            return back()
                ->withErrors(['waktu' => __('booking.jam_tidak_tersedia')])
                ->withInput();
        }

        if ($slot->penuh($data['tanggal'])) {
            return back()
                ->withErrors(['waktu' => __('booking.jam_penuh_error')])
                ->withInput();
        }

        $jumlahJob = Booking::where('montir_id', $data['montir_id'])
            ->whereDate('tanggal', $data['tanggal'])
            ->where('status', '!=', 'dibatalkan')
            ->count();

        if ($jumlahJob >= 5) {
            return back()
                ->withErrors(['montir_id' => __('booking.montir_penuh_error')])
                ->withInput();
        }

        // montir yang sama tidak boleh dobel di jam yang sama
        $bentrok = Booking::where('montir_id', $data['montir_id'])
            ->whereDate('tanggal', $data['tanggal'])
            ->whereIn('waktu', [$data['waktu'], JamBooking::keInput($data['waktu'])])
            ->where('status', '!=', 'dibatalkan')
            ->exists();

        if ($bentrok) {
            return back()
                ->withErrors(['waktu' => 'Montir sudah dibooking pada jam tersebut, pilih jam atau montir lain.'])
                ->withInput();
        }

        $request->session()->put('booking.tanggal', $data['tanggal']);
        $request->session()->put('booking.waktu', $data['waktu']);
        $request->session()->put('booking.montir_id', $data['montir_id']);
        $request->session()->put('booking.tipe_layanan', $data['tipe_layanan']);
        $request->session()->put(
            'booking.alamat_layanan',
            $data['tipe_layanan'] === 'bengkel' ? null : trim((string) $data['alamat_layanan'])
        );

        return redirect()->route('booking.kendaraan');
    }

    private function buatStepList(int $aktif = 0): array
    {
        $iconCalendar = '<svg class="w-5 h-5" viewBox="0 0 20 20" fill="none"><rect x="3" y="4" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 8h14M7 2v4M13 2v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
        $iconCar = '<svg class="w-5 h-5" viewBox="0 0 20 20" fill="none"><path d="M3 12l1.5-4.5A2 2 0 0 1 6.4 6h7.2a2 2 0 0 1 1.9 1.5L17 12v3a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H6v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-3Z" stroke="currentColor" stroke-width="1.5"/></svg>';
        $iconCheck = '<svg class="w-5 h-5" viewBox="0 0 20 20" fill="none"><path d="M5 10.5l3 3 7-7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';

        $langkah = [
            ['step_waktu', $iconCalendar],
            ['step_kendaraan', $iconCar],
            ['step_konfirmasi', $iconCheck],
        ];

        return collect($langkah)->map(fn ($item, $i) => [
            'label_key' => $item[0],
            'icon' => $item[1],
            'aktif' => $i === $aktif,
            'selesai' => $i < $aktif,
        ])->all();
    }

    private function buatTanggalList(Carbon $bulanAktif, Carbon $tanggalTerpilih): array
    {
        $awalGrid = $bulanAktif->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $akhirGrid = $bulanAktif->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $tanggalList = [];
        $kursor = $awalGrid->copy();

        while ($kursor->lte($akhirGrid)) {
            $tanggalList[] = [
                'label' => $kursor->day,
                'nilai' => $kursor->format('Y-m-d'),
                'diLuarBulan' => !$kursor->isSameMonth($bulanAktif),
                'aktif' => $kursor->isSameDay($tanggalTerpilih),
            ];
            $kursor->addDay();
        }

        return $tanggalList;
    }

    // daftar jam diambil dari tabel jam_bookings (diatur admin di Kelola Booking -> Jam Booking)
    private function buatWaktuList(Carbon $tanggalTerpilih, ?string $waktuTerpilih, array $terpesan, array $montirAktifIds, array $jumlahPerJam): array
    {
        $sudahLewat = $tanggalTerpilih->isToday();

        return JamBooking::aktif()->orderBy('jam')->get()
            ->map(function (JamBooking $slot) use ($tanggalTerpilih, $waktuTerpilih, $sudahLewat, $terpesan, $montirAktifIds, $jumlahPerJam) {
                $jam = $slot->jam_nilai; // "09.00"
                $jamMulai = Carbon::parse($tanggalTerpilih->format('Y-m-d') . ' ' . $slot->jam);

                // semua montir aktif sudah terpesan di jam ini
                // (hapus bagian ini kalau tidak mau slot mati saat semua montir terpesan)
                $semuaTerpesan = count($montirAktifIds) > 0
                    && count(array_diff($montirAktifIds, $terpesan[$jam] ?? [])) === 0;

                // kuota jam dari admin sudah habis
                $kuotaPenuh = ($jumlahPerJam[$jam] ?? 0) >= $slot->kuota;

                return [
                    'label'    => $slot->jam_tampil,
                    'nilai'    => $jam,
                    'aktif'    => $waktuTerpilih === $jam,
                    'tersedia' => ! ($sudahLewat && $jamMulai->isPast()) && ! $semuaTerpesan && ! $kuotaPenuh,
                ];
            })->all();
    }

    // kendaraan
    public function kendaraan(Request $request)
    {
        if (! $request->session()->has('booking.tanggal') || ! $request->session()->has('booking.waktu')) {
            return redirect()->route('booking.index');
        }

        return view('booking-kendaraan', [
            'stepList' => $this->buatStepList(1),
            'kendaraan' => $request->session()->get('booking.kendaraan', []),
        ]);
    }

    public function simpanKendaraan(Request $request)
    {
        $request->merge([
            'plat_nomor'  => strtoupper(trim((string) $request->input('plat_nomor'))),
            'jenis_motor' => trim((string) $request->input('jenis_motor')),
        ]);

        $data = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:12', 'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{0,3}$/'],
            // kolom jenis_motor sekarang berisi merek/tipe, mis. "Vario 125"
            'jenis_motor' => ['required', 'string', 'max:50'],
            'keluhan' => ['nullable', 'string', 'max:500'],
        ], [
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.regex' => 'Format plat nomor tidak valid, contoh: L 1234 AB.',
            'jenis_motor.required' => 'Merek / tipe motor wajib diisi.',
            'jenis_motor.max' => 'Merek / tipe motor maksimal 50 karakter.',
            'keluhan.max' => 'Keluhan maksimal 500 karakter.',
        ]);

        $request->session()->put('booking.kendaraan', $data);

        return redirect()->route('booking.konfirmasi');
    }

    // konfirmasi
    public function konfirmasi(Request $request)
    {
        $b = $request->session()->get('booking', []);

        if (! isset($b['tanggal'], $b['waktu'], $b['montir_id'])) {
            return redirect()->route('booking.index');
        }

        if (! isset($b['kendaraan'])) {
            return redirect()->route('booking.kendaraan');
        }

        $montir = Montir::where('status', 'aktif')->find($b['montir_id']);

        if (! $montir) {
            return redirect()->route('booking.index')
                ->withErrors(['montir_id' => __('booking.montir_wajib')]);
        }

        $tanggal = Carbon::parse($b['tanggal']);
        $jam = Carbon::parse($b['tanggal'] . ' ' . $b['waktu']);
        $tipe = $b['tipe_layanan'] ?? 'bengkel';

        return view('booking-konfirmasi', [
            'stepList'      => $this->buatStepList(2),
            'user'          => $request->user(),
            'montir'        => $montir,
            'tanggalLabel'  => $tanggal->translatedFormat('l, d F Y'),
            'waktuLabel'    => $jam->format('h:i A'),
            'kendaraan'     => $b['kendaraan'],
            'layananLabel'  => __('booking.layanan_' . $tipe),
            'alamatLayanan' => $tipe === 'bengkel' ? null : ($b['alamat_layanan'] ?? null),
        ]);
    }

    public function simpanKonfirmasi(Request $request)
    {
        $b = $request->session()->get('booking', []);

        if (! isset($b['tanggal'], $b['waktu'], $b['montir_id'], $b['kendaraan'])) {
            return redirect()->route('booking.index');
        }

        $maks = 5; // samakan dengan $kapasitasMaks di index()
        $tipe = in_array($b['tipe_layanan'] ?? 'bengkel', self::TIPE_LAYANAN, true)
            ? ($b['tipe_layanan'] ?? 'bengkel')
            : 'bengkel';
        $alamat = $tipe === 'bengkel' ? null : ($b['alamat_layanan'] ?? null);

        // jemput / home service tanpa alamat tidak boleh lolos
        if ($tipe !== 'bengkel' && blank($alamat)) {
            return redirect()->route('booking.index')
                ->withErrors(['alamat_layanan' => __('booking.alamat_wajib')]);
        }

        $galat = null; // 'jam' kalau gagal karena jam, null kalau karena montir

        $booking = DB::transaction(function () use ($b, $maks, $request, $tipe, $alamat, &$galat) {
            // kunci baris montir supaya dua booking bersamaan tidak sama-sama lolos
            $montir = Montir::whereKey($b['montir_id'])
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->first();

            if (! $montir) {
                return null;
            }

            $jumlahJob = Booking::where('montir_id', $montir->id)
                ->whereDate('tanggal', $b['tanggal'])
                ->where('status', '!=', 'dibatalkan')
                ->count();

            if ($jumlahJob >= $maks) {
                return null;
            }

            // jam yang sama untuk montir yang sama tidak boleh dobel
            $bentrok = Booking::where('montir_id', $montir->id)
                ->whereDate('tanggal', $b['tanggal'])
                ->whereIn('waktu', [$b['waktu'], JamBooking::keInput($b['waktu'])])
                ->where('status', '!=', 'dibatalkan')
                ->exists();

            if ($bentrok) {
                return null;
            }

            // jam harus slot aktif dan kuota admin belum habis
            $slot = JamBooking::aktif()
                ->where('jam', JamBooking::keInput($b['waktu']) . ':00')
                ->first();

            if (! $slot || $slot->penuh($b['tanggal'])) {
                $galat = 'jam';
                return null;
            }

            return Booking::create([
                'user_id'        => $request->user()->id,
                'montir_id'      => $montir->id,
                'tanggal'        => $b['tanggal'],
                'waktu'          => $b['waktu'],
                'plat_nomor'     => $b['kendaraan']['plat_nomor'],
                'jenis_motor'    => $b['kendaraan']['jenis_motor'],
                'keluhan'        => $b['kendaraan']['keluhan'] ?? null,
                'tipe_layanan'   => $tipe,
                'alamat_layanan' => $alamat,
                'status_jemput'  => $tipe === 'jemput' ? 'menunggu' : null,
            ]);
        });

        if (! $booking) {
            return redirect()->route('booking.index')->withErrors(
                $galat === 'jam'
                    ? ['waktu' => __('booking.jam_penuh_error')]
                    : ['montir_id' => __('booking.montir_penuh_error')]
            );
        }

        $request->session()->forget('booking');

        return redirect()->route('booking.sukses', $booking);
    }

    public function sukses(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        return view('booking-sukses', [
            'booking' => $booking->load('montir'),
        ]);
    }
}