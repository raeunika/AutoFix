<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private const ROLE = 'pelanggan';
    public function index(Request $request)
    {
        $pelanggans = User::where('role', self::ROLE)
            ->withCount('pesanan')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function update(Request $request, User $pelanggan)
    {
        abort_if($pelanggan->role !== self::ROLE, 404);

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $pelanggan->id,
            'phone'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update($data);

        return back()->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(User $pelanggan)
    {
        abort_if($pelanggan->role !== self::ROLE, 404);

        if ($pelanggan->pesanan()->exists()) {
            return back()->with('error', 'Pelanggan punya riwayat pesanan, tidak bisa dihapus.');
        }

        $pelanggan->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }
}