<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriRequest;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::withCount('produks')
            ->cari($request->input('search'))
            ->when(
                in_array($request->input('status'), ['aktif', 'nonaktif'], true),
                fn ($query) => $query->where('status', $request->input('status'))
            )
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function show(Request $request, Kategori $kategori)
    {
        $produks = $kategori->produks()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // ringkasan (tidak terpengaruh pencarian)
        $total    = $kategori->produks()->count();
        $tersedia = $kategori->produks()->where('stok', '>', 0)->count();
        $habis    = $total - $tersedia;

        return view('admin.kategori.show', compact('kategori', 'produks', 'total', 'tersedia', 'habis'));
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->buatSlugUnik($data['nama']);

        Kategori::create($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', __('kategori.pesan_dibuat'));
    }

    public function update(KategoriRequest $request, Kategori $kategori): RedirectResponse
    {
        $data = $request->validated();

        // slug hanya dibuat ulang kalau nama berubah
        if ($data['nama'] !== $kategori->nama) {
            $data['slug'] = $this->buatSlugUnik($data['nama'], $kategori->id);
        }

        $kategori->update($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', __('kategori.pesan_diubah'));
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $jumlah = $kategori->produks()->count();

        if ($jumlah > 0) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', __('kategori.gagal_hapus', ['nama' => $kategori->nama, 'jumlah' => $jumlah]));
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', __('kategori.pesan_dihapus'));
    }

    /**
     * Buat slug unik dari nama kategori, hindari duplikat.
     */
    private function buatSlugUnik(string $nama, ?int $ignoreId = null): string
    {
        $slugDasar = Str::slug($nama) ?: 'kategori'; // fallback kalau nama hanya simbol
        $slug = $slugDasar;
        $counter = 1;

        while (
            Kategori::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$slugDasar}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}