<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KatalogController extends Controller
{

    public function index(Request $request)
    {
        $validated = $request->validate([
            'kategori'  => 'nullable|string|max:100', // berisi slug kategori
            'harga'     => 'nullable|numeric|min:0',
            'q'         => 'nullable|string|max:100',
            'urutkan'   => 'nullable|in:terpopuler,harga-rendah,harga-tinggi,terbaru',
            'rating'    => 'nullable|array',
            'rating.*'  => 'in:2,3,4',
        ]);

        $kategoriAktif = $validated['kategori'] ?? null;
        $hargaMax      = $validated['harga'] ?? 500000;
        $keyword       = $validated['q'] ?? null;
        $urutkan       = $validated['urutkan'] ?? 'terpopuler';
        $ratingAktif   = $validated['rating'] ?? [];

        // dari checkbox "X bintang ke atas", ambil angka terkecil yang dipilih
        // sebagai batas minimum rating produk yang ditampilkan
        $ratingMin = ! empty($ratingAktif) ? min($ratingAktif) : null;

        // filter yang sama dipakai untuk produk tersedia dan produk habis
        $terapkanFilter = fn ($query) => $query
            ->when($kategoriAktif, fn ($q) => $q->whereHas(
                'kategori',
                fn ($k) => $k->where('slug', $kategoriAktif)
            ))
            ->when($hargaMax, fn ($q) => $q->where('harga', '<=', $hargaMax))
            ->when($keyword, fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
            ->when($ratingMin, fn ($q) => $q->where('rating', '>=', $ratingMin));

        // bentuk data produk untuk view
        $petakan = fn (Produk $item) => [
            'id'            => $item->id,
            'nama'          => $item->nama,
            'harga'         => $item->harga,
            'stok'          => $item->stok,
            'rating'        => $item->rating ?? 0,
            'jumlah_ulasan' => $item->jumlah_ulasan ?? 0,
            'gambar'        => $item->gambar
                ? Storage::url($item->gambar)
                : asset('images/placeholder-produk.png'),
        ];

        // 1) produk yang stoknya ada (dipaginasi)
        $query = $terapkanFilter(Produk::query())->where('stok', '>', 0);

        match ($urutkan) {
            'harga-rendah' => $query->orderBy('harga', 'asc'),
            'harga-tinggi' => $query->orderBy('harga', 'desc'),
            default        => $query->latest(),
        };

        $produk = $query->paginate(9)->withQueryString()->through($petakan);

        // 2) produk yang stoknya habis (ditampilkan di bagian bawah, halaman terakhir saja)
        $tampilkanHabis = ! $produk->hasMorePages();

        $produkHabis = $tampilkanHabis
            ? $terapkanFilter(Produk::query())
                ->where('stok', '<', 1)
                ->latest()
                ->get()
                ->map($petakan)
            : collect();

        // hanya kategori aktif yang punya produk; bentuk array sama seperti sebelumnya
        $kategoriList = Kategori::aktif()
            ->whereHas('produks')
            ->orderBy('nama')
            ->get(['slug', 'nama'])
            ->map(fn (Kategori $kategori) => [
                'slug'  => $kategori->slug,
                'nama'  => $kategori->nama,
                'aktif' => $kategori->slug === $kategoriAktif,
            ])
            ->values()
            ->all();

        return view('katalog', [
            'produk'          => $produk,
            'produkPaginator' => $produk,
            'produkHabis'     => $produkHabis,
            'kategoriList'    => $kategoriList,
            'filterHarga'     => ['nilai' => $hargaMax],
        ]);
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori'); // supaya detail.blade.php bisa pakai $produk->kategori->nama

        $rating       = $produk->rating ?? 0;
        $jumlahUlasan = $produk->jumlah_ulasan ?? 0;
        $gambarUtama  = $produk->gambar
            ? Storage::url($produk->gambar)
            : asset('images/placeholder-produk.png');

        // produk tanpa kategori tidak punya produk terkait
        $produkTerkait = $produk->kategori_id
            ? Produk::query()
                ->where('kategori_id', $produk->kategori_id)
                ->where('id', '!=', $produk->id)
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn (Produk $item) => [
                    'id'            => $item->id,
                    'nama'          => $item->nama,
                    'harga'         => $item->harga,
                    'rating'        => $item->rating ?? 0,
                    'jumlah_ulasan' => $item->jumlah_ulasan ?? 0,
                    'gambar'        => $item->gambar
                        ? Storage::url($item->gambar)
                        : asset('images/placeholder-produk.png'),
                ])
            : collect();

        return view('detail', compact('produk', 'rating', 'jumlahUlasan', 'gambarUtama', 'produkTerkait'));
    }

    public function tambahKeranjang(Request $request, Produk $produk)
    {
        if ($produk->stok < 1) {
            return back()->with('error', "Stok {$produk->nama} sedang habis.");
        }

        $jumlah = max(1, (int) $request->input('jumlah', 1));

        $keranjang = session()->get('keranjang', []);
        $qtyBaru = ($keranjang[$produk->id] ?? 0) + $jumlah;
        $keranjang[$produk->id] = min($produk->stok, $qtyBaru);

        session()->put('keranjang', $keranjang);

        return back()->with('success', "{$produk->nama} ditambahkan ke keranjang.");
    }
}