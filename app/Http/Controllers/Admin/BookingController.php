<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\JamBooking;
use App\Models\Montir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    private const KAPASITAS_MAKS = 5; // samakan dengan BookingController user
    private const STATUS = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];
    private const JENIS_MOTOR = ['Matic', 'Manual', 'Kopling'];

    public function index(Request $request)
    {
        $tab    = $request->query('tab') === 'jam' ? 'jam' : 'booking';
        $search = trim((string) $request->query('search', ''));

        $bookings = Booking::with(['user', 'montir'])
            ->when($search !== '', function ($q) use ($search) {
                $angka = (int) preg_replace('/\D/', '', $search); // "BK-0007" -> 7

                $q->where(function ($w) use ($search, $angka) {
                    $w->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhere('plat_nomor', 'like', "%{$search}%");

                    if ($angka > 0) {
                        $w->orWhere('id', $angka);
                    }
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('jenis_motor'), fn ($q) => $q->where('jenis_motor', $request->query('jenis_motor')))
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu')
            ->paginate(10)
            ->withQueryString();

        $jamList = JamBooking::orderBy('jam')->get();

        return view('admin.booking', [
            'tab'            => $tab,
            'bookings'       => $bookings,
            'jamList'        => $jamList,
            'jamAktif'       => $jamList->where('aktif', true)->values(),
            'ringkasan'      => [
                'total'    => Booking::count(),
                'menunggu' => Booking::where('status', 'menunggu')->count(),
                'hariIni'  => Booking::whereDate('tanggal', today())->where('status', '!=', 'dibatalkan')->count(),
                'jamAktif' => $jamList->where('aktif', true)->count(),
            ],
            'montirs'        => Montir::where('status', 'aktif')->orderBy('nama')->get(),
            'pelanggans'     => User::where(fn ($q) => $q->whereNull('role')->orWhere('role', '!=', 'admin'))
                                    ->orderBy('name')->get(),
            'statusList'     => self::STATUS,
            'jenisMotorList' => self::JENIS_MOTOR,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:users,id'],
            'plat_nomor'   => ['required', 'string', 'max:12'],
            'jenis_motor'  => ['required', Rule::in(self::JENIS_MOTOR)],
            'keluhan'      => ['nullable', 'string', 'max:500'],
            'montir_id'    => ['nullable', 'exists:montirs,id'],
            'tanggal'      => ['required', 'date'],
            'jam'          => ['required', 'date_format:H:i'],
        ]);

        $this->pastikanKapasitas($data['montir_id'] ?? null, $data['tanggal'], 'menunggu');
        $this->pastikanJam($data['tanggal'], $data['jam']);

        Booking::create([
            'user_id'     => $data['pelanggan_id'],
            'montir_id'   => $data['montir_id'] ?? null,
            'tanggal'     => $data['tanggal'],
            'waktu'       => JamBooking::keWaktu($data['jam']), // format titik, sama seperti sisi pelanggan
            'plat_nomor'  => strtoupper($data['plat_nomor']),
            'jenis_motor' => $data['jenis_motor'],
            'keluhan'     => $data['keluhan'] ?? null,
            'status'      => 'menunggu',
        ]);

        return back()->with('success', 'Booking berhasil ditambahkan.');
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'montir_id' => ['nullable', 'exists:montirs,id'],
            'tanggal'   => ['required', 'date'],
            'jam'       => ['required', 'date_format:H:i'],
            'status'    => ['required', Rule::in(self::STATUS)],
        ]);

        $this->pastikanKapasitas(
            $data['montir_id'] ?? null,
            $data['tanggal'],
            $data['status'],
            $booking->id
        );

        // cek jam hanya kalau jadwal diubah dan booking masih aktif
        $jadwalBerubah = $booking->tanggal->format('Y-m-d') !== $data['tanggal']
            || JamBooking::keInput($booking->waktu) !== $data['jam'];

        if ($data['status'] !== 'dibatalkan' && $jadwalBerubah) {
            $this->pastikanJam($data['tanggal'], $data['jam'], $booking->id);
        }

        $booking->update([
            'montir_id' => $data['montir_id'] ?? null,
            'tanggal'   => $data['tanggal'],
            'waktu'     => JamBooking::keWaktu($data['jam']),
            'status'    => $data['status'],
        ]);

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' berhasil diperbarui.');
    }

    // "hapus" = batalkan, supaya riwayat tetap ada dan slot montir kembali kosong
    public function destroy(Booking $booking)
    {
        $booking->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' dibatalkan.');
    }

    // tombol cepat: menunggu -> diproses -> selesai
    public function ubahStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => ['required', Rule::in(['diproses', 'selesai'])]]);

        $berikutnya = ['menunggu' => 'diproses', 'diproses' => 'selesai'];

        if (($berikutnya[$booking->status] ?? null) !== $request->status) {
            return back()->withErrors(['status' => 'Perubahan status tidak valid.']);
        }

        if ($request->status === 'diproses' && ! $booking->montir_id) {
            return back()->withErrors(['status' => 'Tugaskan montir dulu sebelum memulai servis.']);
        }

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' sekarang ' . $request->status . '.');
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

    // jam harus slot aktif dan kuota per jam belum penuh
    private function pastikanJam(string $tanggal, string $jam, ?int $kecualiId = null): void
    {
        $slot = JamBooking::aktif()->where('jam', $jam . ':00')->first();

        if (! $slot) {
            throw ValidationException::withMessages(['jam' => "Jam {$jam} tidak tersedia."]);
        }

        if ($slot->penuh($tanggal, $kecualiId)) {
            throw ValidationException::withMessages(['jam' => "Jam {$jam} sudah penuh ({$slot->kuota} booking)."]);
        }
    }
}