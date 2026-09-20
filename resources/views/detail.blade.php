@extends('layouts.app')

@section('title', $produk->nama . ' - AutoFix')

@push('styles')
    @vite('resources/css/detail.css')
@endpush

@section('content')

    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 py-6">

            <!-- breadcrumb -->
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">{{ __('detail.breadcrumb_beranda') }}</a>
                <span class="mx-2">&rsaquo;</span>
                <a href="{{ route('produk') }}">{{ __('detail.breadcrumb_katalog') }}</a>
                <span class="mx-2">&rsaquo;</span>
                <span class="breadcrumb-current">{{ $produk->nama }}</span>
            </nav>

            <!-- galeri + info -->
            <div class="grid md:grid-cols-2 gap-10 mt-6">

                <!-- galeri gambar -->
                <div>
                    <div class="detail-image-main">
                        <img src="{{ $gambarUtama }}" alt="{{ $produk->nama }}" id="gambarUtama">
                    </div>

                    <div class="detail-thumbnails">
                        @for ($i = 0; $i < 3; $i++)
                            <button
                                type="button"
                                class="detail-thumb {{ $i === 0 ? 'detail-thumb-active' : '' }}"
                                onclick="document.getElementById('gambarUtama').src = '{{ $gambarUtama }}'"
                            >
                                <img src="{{ $gambarUtama }}" alt="{{ $produk->nama }}">
                            </button>
                        @endfor
                    </div>
                </div>

                <!-- info produk -->
                <div>
                    <h1 class="detail-title">{{ $produk->nama }}</h1>

                    <div class="detail-meta">
                        <span class="detail-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= round($rating) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                            @endfor
                            <span class="font-semibold text-slate-700 ml-1">{{ number_format($rating, 1) }}</span>
                            <span class="text-slate-400">({{ $jumlahUlasan }} {{ __('detail.ulasan') }})</span>
                        </span>

                        @if ($produk->stok > 0)
                            <span class="stok-badge stok-tersedia">{{ __('detail.stok_tersedia') }}</span>
                        @else
                            <span class="stok-badge stok-habis">{{ __('detail.stok_habis') }}</span>
                        @endif
                    </div>

                    <p class="detail-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>

                    <p class="detail-desc">
                        {{ $produk->deskripsi ?? __('detail.deskripsi_kosong') }}
                    </p>

                    <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST" id="formTambahKeranjang">
                        @csrf

                        <div class="detail-qty-row">
                            <span class="font-medium text-slate-700">{{ __('detail.jumlah') }}</span>
                            <div class="qty-stepper">
                                <button type="button" class="qty-btn" onclick="ubahJumlah(-1)">&minus;</button>
                                <input type="number" name="jumlah" id="inputJumlah" value="1" min="1" max="{{ $produk->stok }}" class="qty-input" readonly>
                                <button type="button" class="qty-btn" onclick="ubahJumlah(1)">+</button>
                            </div>
                        </div>

                        <div class="detail-actions">
                            <button type="submit" name="aksi" value="tambah" class="btn-tambah-keranjang" @disabled($produk->stok < 1)>
                                {{ __('detail.tambah_ke_keranjang') }}
                            </button>
                            <button type="submit" name="aksi" value="beli-sekarang" class="btn-beli-sekarang" @disabled($produk->stok < 1)>
                                {{ __('detail.beli_sekarang') }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <!-- tabs -->
            <div class="detail-tabs mt-14">
                <div class="tab-nav">
                    <button type="button" class="tab-btn tab-btn-active" data-tab="deskripsi">{{ __('detail.tab_deskripsi') }}</button>
                    <button type="button" class="tab-btn" data-tab="spesifikasi">{{ __('detail.tab_spesifikasi') }}</button>
                    <button type="button" class="tab-btn" data-tab="ulasan">{{ __('detail.tab_ulasan') }} ({{ $jumlahUlasan }})</button>
                </div>

                <div class="tab-panel" id="tab-deskripsi">
                    <p>{{ $produk->deskripsi ?? __('detail.deskripsi_lengkap_kosong') }}</p>
                </div>

                {{-- Catatan: kolom spesifikasi belum ada di tabel produk.
                     Kalau mau tab ini benar-benar terisi, tambahkan kolom
                     'spesifikasi' (text/json) di migration produk. --}}
                <div class="tab-panel hidden" id="tab-spesifikasi">
                    <p class="text-slate-400">{{ __('detail.spesifikasi_kosong') }}</p>
                </div>

                {{-- Catatan: ulasan asli butuh tabel terpisah (ulasan_produk)
                     berelasi ke produk & user. Ini masih placeholder. --}}
                <div class="tab-panel hidden" id="tab-ulasan">
                    <p class="text-slate-400">{{ __('detail.ulasan_kosong') }}</p>
                </div>
            </div>

            <!-- produk terkait -->
            @if ($produkTerkait->isNotEmpty())
                <div class="mt-16">
                    <h2 class="related-title">{{ __('detail.produk_terkait') }}</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                        @foreach ($produkTerkait as $item)
                            <div class="related-card">
                                <a href="{{ route('produk.show', $item['id']) }}">
                                    <img src="{{ $item['gambar'] }}" class="related-image" alt="{{ $item['nama'] }}">
                                </a>
                                <div class="p-5">
                                    <a href="{{ route('produk.show', $item['id']) }}">
                                        <h3 class="related-name">{{ $item['nama'] }}</h3>
                                    </a>
                                    <p class="related-price">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                    <p class="related-rating">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="{{ $i <= round($item['rating']) ? 'star-filled' : 'star-empty' }}">&#9733;</span>
                                        @endfor
                                        <span class="text-slate-400">({{ $item['jumlah_ulasan'] }})</span>
                                    </p>
                                    <form action="{{ route('keranjang.tambah', $item['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-produk">{{ __('detail.tambah_keranjang') }}</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection

@push('scripts')
<script>
    function ubahJumlah(delta) {
        const input = document.getElementById('inputJumlah');
        const max = parseInt(input.max || 999, 10);
        let nilai = parseInt(input.value, 10) + delta;
        if (nilai < 1) nilai = 1;
        if (nilai > max) nilai = max;
        input.value = nilai;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabPanels = document.querySelectorAll('.tab-panel');

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tabButtons.forEach(b => b.classList.remove('tab-btn-active'));
                tabPanels.forEach(p => p.classList.add('hidden'));

                btn.classList.add('tab-btn-active');
                document.getElementById('tab-' + btn.dataset.tab).classList.remove('hidden');
            });
        });
    });
</script>
@endpush