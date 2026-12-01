<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    private const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    public function index()
    {
        $pengaturan = Pengaturan::firstOrCreate([], ['nama_bengkel' => 'AutoFix']);

        $jamOperasional = [];
        foreach (self::HARI as $hari) {
            $jamOperasional[$hari] = $pengaturan->jam_operasional[$hari] ?? [
                'buka'      => $hari !== 'minggu',
                'jam_buka'  => '08:00',
                'jam_tutup' => '17:00',
            ];
        }

        return view('admin.pengaturan', [
            'pengaturan'     => $pengaturan,
            'admin'          => Auth::user(),
            'jamOperasional' => $jamOperasional,
        ]);
    }

    public function update(Request $request)
    {
        $admin      = User::findOrFail(Auth::id());
        $pengaturan = Pengaturan::firstOrCreate([], ['nama_bengkel' => 'AutoFix']);

        $data = $request->validate([
            'nama_bengkel'  => ['required', 'string', 'max:100'],
            'telepon'       => ['nullable', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:255'],
            'email_bengkel' => ['nullable', 'email', 'max:100'],
            'deskripsi'     => ['nullable', 'string', 'max:255'],
            'logo'          => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
            'foto'          => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
            'jam.*.jam_buka'  => ['nullable', 'date_format:H:i'],
            'jam.*.jam_tutup' => ['nullable', 'date_format:H:i'],
            'nama_admin'    => ['required', 'string', 'max:100'],
            'email_admin'   => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($admin->id)],
            'password_lama' => ['nullable', 'required_with:password_baru', 'current_password'],
            'password_baru' => ['nullable', 'confirmed', 'min:8'],
        ]);

        // Jam operasional (disimpan sebagai JSON)
        $jam = [];
        foreach (self::HARI as $hari) {
            $jam[$hari] = [
                'buka'      => $request->boolean("jam.$hari.buka"),
                'jam_buka'  => $request->input("jam.$hari.jam_buka") ?: '08:00',
                'jam_tutup' => $request->input("jam.$hari.jam_tutup") ?: '17:00',
            ];
        }

        $atribut = collect($data)
            ->only(['nama_bengkel', 'telepon', 'alamat', 'email_bengkel', 'deskripsi'])
            ->all();

        $atribut['jam_operasional']       = $jam;
        $atribut['notif_email_booking']   = $request->boolean('notif_email_booking');
        $atribut['notif_whatsapp']        = $request->boolean('notif_whatsapp');
        $atribut['auto_confirm_antrean']  = $request->boolean('auto_confirm_antrean');
        $atribut['mode_maintenance']      = $request->boolean('mode_maintenance');

        // Logo bengkel
        if ($request->hasFile('logo')) {
            if ($pengaturan->logo) {
                Storage::disk('public')->delete($pengaturan->logo);
            }
            $atribut['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $pengaturan->update($atribut);

        // Akun admin
        $admin->name  = $data['nama_admin'];
        $admin->email = $data['email_admin'];

        if ($request->hasFile('foto')) {
            if ($admin->foto) {
                Storage::disk('public')->delete($admin->foto);
            }
            $admin->foto = $request->file('foto')->store('foto-admin', 'public');
        }

        if (!empty($data['password_baru'])) {
            $admin->password = Hash::make($data['password_baru']);
        }
        $admin->save();

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('sukses', __('pengaturan.sukses_disimpan'));
    }
}