<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $riwayatBooking = collect([
            (object) ['id_booking' => 'BKG-1099', 'layanan' => 'Ganti Oli Mesin Motul', 'tanggal' => '12 Jan 2026', 'status' => 'Selesai'],
            (object) ['id_booking' => 'BKG-1102', 'layanan' => 'Tune Up Berkala + Ganti Ban', 'tanggal' => '05 Feb 2026', 'status' => 'Diproses'],
        ]);

        $riwayatPembelian = collect([
            (object) ['id_order' => 'ORD-9804', 'produk' => 'Busi NGK Iridium G-Power (1x)', 'total' => 60000, 'status' => 'Selesai'],
            (object) ['id_order' => 'ORD-9821', 'produk' => 'Oli Motul + Kampas Rem Daytona', 'total' => 230000, 'status' => 'Selesai'],
        ]);

        return view('profil', compact('user', 'riwayatBooking', 'riwayatPembelian'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_telepon' => 'nullable|string|max:20',
            'alamat'     => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'foto' => 'required|image|max:2048',
        ]);

        if ($user->foto) {
            Storage::delete($user->foto);
        }

        $path = $request->file('foto')->store('profil', 'public');

        $user->update(['foto' => $path]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'kata_sandi_lama' => 'required',
            'kata_sandi_baru' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($request->kata_sandi_lama, $user->password)) {
            return back()->withErrors(['kata_sandi_lama' => 'Kata sandi lama tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->kata_sandi_baru),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}