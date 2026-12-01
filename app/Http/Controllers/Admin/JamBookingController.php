<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\JamBooking;
use Illuminate\Http\Request;

class JamBookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'jam'   => ['required', 'date_format:H:i'],
            'kuota' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        if (JamBooking::where('jam', $data['jam'] . ':00')->exists()) {
            return back()->withErrors(['jam' => 'Jam ' . $data['jam'] . ' sudah ada.'])->withInput();
        }

        JamBooking::create([
            'jam'   => $data['jam'] . ':00',
            'kuota' => $data['kuota'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.booking.index', ['tab' => 'jam'])
            ->with('success', 'Jam booking berhasil ditambahkan.');
    }

    public function update(Request $request, JamBooking $jamBooking)
    {
        $data = $request->validate([
            'jam'   => ['required', 'date_format:H:i'],
            'kuota' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $bentrok = JamBooking::where('jam', $data['jam'] . ':00')
            ->where('id', '!=', $jamBooking->id)
            ->exists();

        if ($bentrok) {
            return back()->withErrors(['jam' => 'Jam ' . $data['jam'] . ' sudah ada.'])->withInput();
        }

        $jamBooking->update([
            'jam'   => $data['jam'] . ':00',
            'kuota' => $data['kuota'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.booking.index', ['tab' => 'jam'])
            ->with('success', 'Jam booking berhasil diperbarui.');
    }

    public function destroy(JamBooking $jamBooking)
    {
        $dipakai = Booking::whereIn('waktu', [$jamBooking->jam_nilai, $jamBooking->jam_label])
            ->whereDate('tanggal', '>=', today())
            ->where('status', '!=', 'dibatalkan')
            ->exists();

        if ($dipakai) {
            return back()->withErrors(['jam' => 'Jam ini masih dipakai booking yang akan datang. Nonaktifkan saja.']);
        }

        $jamBooking->delete();

        return redirect()->route('admin.booking.index', ['tab' => 'jam'])
            ->with('success', 'Jam booking dihapus.');
    }
}