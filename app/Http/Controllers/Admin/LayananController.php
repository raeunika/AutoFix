<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Montir;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LayananController extends Controller
{
    private const KAPASITAS_MAKS = 5; // samakan dengan BookingController user
    private const STATUS_BOOKING = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];
    private const STATUS_JEMPUT  = ['menunggu', 'dijemput', 'selesai'];
    private const TIPE = [
        'bengkel'      => 'Datang ke Bengkel',
        'jemput'       => 'Jemput Motor',
        'home_service' => 'Home Service',
    ];

    public function index(Request $request)
    {
        $tab = $this->tab($request);

        return view('admin.layanan', [
            'tab'        => $tab,
            'data'       => $this->query($request, $tab)->paginate(10)->withQueryString(),
            'ringkasan'  => $this->ringkasan(),
            'montirs'    => Montir::where('status', 'aktif')->orderBy('nama')->get(),
            'pelanggans' => User::where(fn ($q) => $q->whereNull('role')->orWhere('role', '!=', 'admin'))
                                ->orderBy('name')->get(),
            'statusList'       => $tab === 'penjemputan' ? self::STATUS_JEMPUT : self::STATUS_BOOKING,
            'statusBooking'    => self::STATUS_BOOKING,
            'statusJemputList' => self::STATUS_JEMPUT,
            'tipeLabel'        => self::TIPE,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true));

        $this->pastikanKapasitas($data['montir_id'] ?? null, $data['tanggal'], 'menunggu');

        (new Booking)->forceFill([
            'user_id'        => $data['pelanggan_id'],
            'montir_id'      => $data['montir_id'] ?? null,
            'tanggal'        => $data['tanggal'],
            'waktu'          => $data['jam'],
            'plat_nomor'     => strtoupper($data['plat_nomor']),
            'jenis_motor'    => $data['jenis_motor'], // sekarang berisi merek/tipe, mis. "Vario"
            'keluhan'        => $data['keluhan'] ?? null,
            'status'         => 'menunggu',
            'tipe_layanan'   => $data['tipe_layanan'],
            'alamat_layanan' => $data['tipe_layanan'] === 'bengkel' ? null : $data['alamat_layanan'],
            'status_jemput'  => $data['tipe_layanan'] === 'jemput' ? 'menunggu' : null,
        ])->save();

        return back()->with('success', 'Booking berhasil ditambahkan.');
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate($this->aturan(false));

        $this->pastikanKapasitas($data['montir_id'] ?? null, $data['tanggal'], $data['status'], $booking->id);

        $tipe = $data['tipe_layanan'];

        $booking->forceFill([
            'montir_id'      => $data['montir_id'] ?? null,
            'tanggal'        => $data['tanggal'],
            'waktu'          => $data['jam'],
            'status'         => $data['status'],
            'tipe_layanan'   => $tipe,
            'alamat_layanan' => $tipe === 'bengkel' ? null : $data['alamat_layanan'],
            'status_jemput'  => $tipe === 'jemput' ? ($data['status_jemput'] ?? $booking->status_jemput ?? 'menunggu') : null,
        ])->save();

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' berhasil diperbarui.');
    }

    // "hapus" = batalkan, supaya riwayat tetap ada dan slot montir kembali kosong
    public function destroy(Booking $booking)
    {
        $booking->forceFill(['status' => 'dibatalkan'])->save();

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' dibatalkan.');
    }

    public function export(Request $request)
    {
        $tab  = $this->tab($request);
        $rows = $this->query($request, $tab)->get();

        $pdf = Pdf::loadView('admin.layanan-pdf', [
            'tab'       => $tab,
            'judul'     => ['booking' => 'Booking Servis', 'penjemputan' => 'Penjemputan Motor', 'home_service' => 'Home Service'][$tab],
            'rows'      => $rows,
            'totalUser' => $rows->pluck('user_id')->unique()->count(),
            'rekap'     => $rows->countBy($tab === 'penjemputan' ? 'status_jemput' : 'status'),
            'tipeLabel' => self::TIPE,
            'dari'      => $request->query('dari'),
            'sampai'    => $request->query('sampai'),
            'dicetak'   => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-' . str_replace('_', '-', $tab) . '-' . now()->format('Ymd-His') . '.pdf');
    }

    /* ---------------------------------------------------------------- */

    private function aturan(bool $baru): array
    {
        $aturan = [
            'montir_id'      => ['nullable', 'exists:montirs,id'],
            'tanggal'        => ['required', 'date'],
            'jam'            => ['required', 'date_format:H:i'],
            'tipe_layanan'   => ['required', Rule::in(array_keys(self::TIPE))],
            'alamat_layanan' => ['nullable', 'required_if:tipe_layanan,jemput,home_service', 'string', 'max:500'],
        ];

        if ($baru) {
            return $aturan + [
                'pelanggan_id' => ['required', 'exists:users,id'],
                'plat_nomor'   => ['required', 'string', 'max:12'],
                'jenis_motor'  => ['required', 'string', 'max:50'],
                'keluhan'      => ['nullable', 'string', 'max:500'],
            ];
        }

        return $aturan + [
            'status'        => ['required', Rule::in(self::STATUS_BOOKING)],
            'status_jemput' => ['nullable', Rule::in(self::STATUS_JEMPUT)],
        ];
    }

    private function tab(Request $request): string
    {
        $tab = $request->query('tab');

        return in_array($tab, ['penjemputan', 'home_service'], true) ? $tab : 'booking';
    }

    private function query(Request $request, string $tab)
    {
        $q = Booking::query();

        if ($tab === 'penjemputan') {
            $q->where('tipe_layanan', 'jemput');
        } elseif ($tab === 'home_service') {
            $q->where('tipe_layanan', 'home_service');
        }

        return $this->filter($q, $request, $tab === 'penjemputan' ? 'status_jemput' : 'status');
    }

    private function ringkasan(): array
    {
        return [
            'pelanggan'   => Booking::query()->distinct()->count('user_id'),
            'booking'     => Booking::count(),
            'jemputAktif' => Booking::where('tipe_layanan', 'jemput')
                                ->whereIn('status_jemput', ['menunggu', 'dijemput'])->count(),
            'homeAktif'   => Booking::where('tipe_layanan', 'home_service')
                                ->whereIn('status', ['menunggu', 'diproses'])->count(),
        ];
    }

    private function filter($query, Request $request, string $kolomStatus)
    {
        $search = trim((string) $request->query('search', ''));

        return $query->with(['user', 'montir'])
            ->when($search !== '', function ($q) use ($search) {
                $angka = (int) preg_replace('/\D/', '', $search); // "BK-0007" -> 7

                $q->where(function ($w) use ($search, $angka) {
                    $w->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhere('plat_nomor', 'like', "%{$search}%")
                      ->orWhere('jenis_motor', 'like', "%{$search}%");

                    if ($angka > 0) {
                        $w->orWhere('id', $angka);
                    }
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where($kolomStatus, $request->query('status')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->query('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->query('sampai')))
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu');
    }

    private function pastikanKapasitas(?int $montirId, string $tanggal, string $status, ?int $kecualiId = null): void
    {
        if (! $montirId || $status === 'dibatalkan') {
            return;
        }

        $jumlah = Booking::where('montir_id', $montirId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', 'dibatalkan')
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->count();

        if ($jumlah >= self::KAPASITAS_MAKS) {
            throw ValidationException::withMessages([
                'montir_id' => 'Montir ini sudah penuh (' . self::KAPASITAS_MAKS . ' job) pada tanggal tersebut.',
            ]);
        }
    }
}