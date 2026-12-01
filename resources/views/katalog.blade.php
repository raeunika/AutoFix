@extends('layouts.app')

@section('title', 'Katalog Produk - AutoFix')

@push('styles')
    @vite('resources/css/katalog.css')
@endpush

@section('content')

    <form id="filterForm" method="GET" action="{{ route('produk') }}"></form>

    <!-- heading -->
    <section class="katalog-heading">
        <div class="max-w-7xl mx-auto px-6">
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('katalog.breadcrumb_beranda') }}</a>
                <span class="mx-2">&rsaquo;</span>
                <span class="breadcrumb-current">{{ __('katalog.breadcrumb_katalog') }}</span>
            </nav>
            <h1 class="katalog-title">{{ __('katalog.judul_halaman') }}</h1>
        </div>
    </section>

    <!-- konten katalog -->
    <section class="katalog-section">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-[260px_1fr] gap-8 items-start">

            <!-- sidebar filter -->
            <aside class="filter-sidebar">

                <div class="filter-block">
                    <h3 class="filter-title">{{ __('katalog.filter_kategori') }}</h3>
                    <ul class="space-y-3">
                        @foreach ($kategoriList as $kategori)
                            <li>
                                <label class="filter-item">
                                    <input
                                        type="radio"
                                        name="kategori"
                                        form="filterForm"
                                        value="{{ $kategori['slug'] }}"
                                        {{ $kategori['aktif'] ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                    >
                                    {{ $kategori['nama'] }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="filter-block">
                    <h3 class="filter-title">{{ __('katalog.filter_harga') }}</h3>
                    <p class="price-range-value" id="priceRangeValue">
                        Rp {{ number_format($filterHarga['nilai'] ?? 250000, 0, ',', '.') }}
                    </p>
                    <input
                        type="range"
                        class="price-range"
                        id="priceRangeSlider"
                        name="harga"
                        form="filterForm"
                        min="0"
                        max="500000"
                        step="5000"
                        value="{{ $filterHarga['nilai'] ?? 250000 }}"
                    >
                    <div class="flex justify-between text-xs text-slate-400 mt-2">
                        <span>Rp 0</span>
                        <span>Rp 500rb+</span>
                    </div>
                </div>

                <div class="filter-block filter-block-last">
                    <h3 class="filter-title">{{ __('katalog.filter_rating') }}</h3>
                    <ul class="space-y-3">
                        @foreach ([4, 3, 2] as $bintang)
                            <li>
                                <label class="filter-item">
                                    <input
                                        type="checkbox"
                                        name="rating[]"
                                        form="filterForm"
                                        value="{{ $bintang }}"
                                        {{ in_array($bintang, (array) request('rating', [])) ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                    >
                                    <span>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= $bintang ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                                        @endfor
                                    </span>
                                    <span class="text-slate-400">{{ __('katalog.rating_ke_atas') }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </aside>

            <!-- daftar produk -->
            <div>

                <div class="toolbar">
                    <div class="search-box">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 20 20" fill="none">
                            <circle cx="9" cy="9" r="6.5" stroke="currentColor" stroke-width="1.6"/>
                            <line x1="14" y1="14" x2="18" y2="18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="text"
                            name="q"
                            id="searchInput"
                            form="filterForm"
                            class="search-input"
                            placeholder="{{ __('katalog.cari_placeholder') }}"
                            value="{{ request('q') }}"
                        >
                    </div>

                    <label class="sort-select">
                        <span>{{ __('katalog.urutkan_label') }}</span>
                        <select
                            name="urutkan"
                            form="filterForm"
                            class="sort-control"
                            onchange="document.getElementById('filterForm').submit()"
                        >
                            <option value="terpopuler" {{ request('urutkan', 'terpopuler') === 'terpopuler' ? 'selected' : '' }}>{{ __('katalog.urutkan_terpopuler') }}</option>
                            <option value="harga-rendah" {{ request('urutkan') === 'harga-rendah' ? 'selected' : '' }}>{{ __('katalog.urutkan_harga_rendah') }}</option>
                            <option value="harga-tinggi" {{ request('urutkan') === 'harga-tinggi' ? 'selected' : '' }}>{{ __('katalog.urutkan_harga_tinggi') }}</option>
                            <option value="terbaru" {{ request('urutkan') === 'terbaru' ? 'selected' : '' }}>{{ __('katalog.urutkan_terbaru') }}</option>
                        </select>
                    </label>
                </div>

                {{-- produk yang stoknya ada --}}
                <div class="grid sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse ($produk as $item)
                        <div class="katalog-product-card">
                            <a href="{{ route('produk.show', $item['id']) }}">
                                <img
                                    src="{{ $item['gambar'] }}"
                                    class="katalog-product-image"
                                    alt="{{ $item['nama'] }}"
                                    loading="lazy"
                                >
                            </a>
                            <div class="p-5">
                                <a href="{{ route('produk.show', $item['id']) }}">
                                    <h3 class="katalog-product-name">{{ $item['nama'] }}</h3>
                                </a>
                                <p class="katalog-product-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                <p class="katalog-product-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= round($item['rating']) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                                    @endfor
                                    <span class="text-slate-400">({{ $item['jumlah_ulasan'] }})</span>
                                </p>
                                <form action="{{ route('keranjang.tambah', $item['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-produk">{{ __('katalog.tambah_keranjang') }}</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        {{-- pesan kosong hanya muncul kalau produk habis pun tidak ada --}}
                        @if ($produkHabis->isEmpty())
                            <p class="col-span-full text-center text-slate-400 py-16">
                                {{ __('katalog.produk_kosong') }}
                            </p>
                        @endif
                    @endforelse
                </div>

                <!-- pagination -->
                @if ($produkPaginator ?? false)
                    <nav class="pagination" aria-label="{{ __('katalog.pagination_label') }}">
                        {{ $produkPaginator->links() }}
                    </nav>
                @else
                    <nav class="pagination" aria-label="{{ __('katalog.pagination_label') }}">
                        <a href="#" class="pagination-link" aria-label="{{ __('katalog.pagination_sebelumnya') }}">&lsaquo;</a>
                        <a href="#" class="pagination-link pagination-link-active">1</a>
                        <a href="#" class="pagination-link">2</a>
                        <a href="#" class="pagination-link">3</a>
                        <a href="#" class="pagination-link" aria-label="{{ __('katalog.pagination_berikutnya') }}">&rsaquo;</a>
                    </nav>
                @endif

                {{-- produk yang stoknya habis (muncul di halaman terakhir saja) --}}
                @if ($produkHabis->isNotEmpty())
                    <div class="mt-12">
                        <h2 class="mb-4 text-sm font-semibold tracking-wide text-slate-500 uppercase">
                            {{ __('katalog.habis') }}
                        </h2>

                        <div class="grid sm:grid-cols-3 lg:grid-cols-4 gap-6">
                            @foreach ($produkHabis as $item)
                                <div class="katalog-product-card">
                                    <a href="{{ route('produk.show', $item['id']) }}" class="relative block">
                                        <img
                                            src="{{ $item['gambar'] }}"
                                            class="katalog-product-image opacity-60 grayscale"
                                            alt="{{ $item['nama'] }}"
                                            loading="lazy"
                                        >
                                        <span class="pointer-events-none absolute inset-0 flex items-center justify-center">
                                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-black/60 text-sm font-medium text-white">
                                                {{ __('katalog.habis') }}
                                            </span>
                                        </span>
                                    </a>
                                    <div class="p-5">
                                        <a href="{{ route('produk.show', $item['id']) }}">
                                            <h3 class="katalog-product-name">{{ $item['nama'] }}</h3>
                                        </a>
                                        <p class="katalog-product-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                        <p class="katalog-product-rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="{{ $i <= round($item['rating']) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                                            @endfor
                                            <span class="text-slate-400">({{ $item['jumlah_ulasan'] }})</span>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slider = document.getElementById('priceRangeSlider');
        const label  = document.getElementById('priceRangeValue');
        const filterForm = document.getElementById('filterForm');
        const searchInput = document.getElementById('searchInput');

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        if (slider && label) {
            slider.addEventListener('input', function () {
                label.textContent = formatRupiah(slider.value);
            });
            slider.addEventListener('change', function () {
                filterForm.submit();
            });
        }

        if (searchInput && filterForm) {
            let debounceTimer;

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    filterForm.submit();
                }, 600);
            });

            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    clearTimeout(debounceTimer);
                    filterForm.submit();
                }
            });
        }
    });
</script>
@endpush