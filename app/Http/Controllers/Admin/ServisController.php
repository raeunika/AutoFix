<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    public function index(Request $request)
    {
        $servis = Servis::query()
            ->when($request->cari, fn ($query, $cari) => $query->where('nama', 'like', '%'.$cari.'%'))
            ->when($request->kategori, fn ($query, $kategori) => $query->where('kategori', $kategori))
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $kategoriList = Servis::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.servis', compact('servis', 'kategoriList'));
    }

    public function store(Request $request)
    {
        Servis::create($this->validasi($request));

        return redirect()->route('admin.servis.index')->with('sukses', __('servis.sukses_ditambah'));
    }

    public function update(Request $request, Servis $servis)
    {
        $servis->update($this->validasi($request));

        return redirect()->route('admin.servis.index')->with('sukses', __('servis.sukses_diubah'));
    }

    public function destroy(Servis $servis)
    {
        $servis->delete();

        return redirect()->route('admin.servis.index')->with('sukses', __('servis.sukses_dihapus'));
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'estimasi_menit' => 'required|integer|min:1',
            'biaya_jasa' => 'required|integer|min:0',
        ]);

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}