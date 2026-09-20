@extends('layouts.app')

@section('title', 'Beranda - AutoFix')

@push('styles')
    @vite('resources/css/home.css')
@endpush

@section('content')

    <!-- hero -->
    <section class="hero-section">
        <div class="max-w-7xl mx-auto px-6 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="hero-badge">{{ __('home.hero_badge') }}</span>
                <h1 class="hero-title">
                    {{ __('home.hero_title') }}
                </h1>
                <p class="hero-text">
                    {{ __('home.hero_text') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#" class="btn-primary">{{ __('home.btn_booking') }}</a>
                    <a href="#produk" class="btn-outline">{{ __('home.btn_belanja') }}</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1583126162406-643011b3f69f?q=80&w=803&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                    alt="Bengkel motor modern" class="w-full h-80 md:h-96 object-cover">
            </div>
        </div>
    </section>

    <section id="layanan" class="layanan-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <p class="section-label">{{ __('home.layanan_label') }}</p>
                <h2 class="section-title">{{ __('home.layanan_title') }}</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.servis_rutin_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.servis_rutin_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.ganti_oli_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.ganti_oli_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.tune_up_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.tune_up_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.ganti_ban_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.ganti_ban_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.overhaul_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.overhaul_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.penjemputan_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.penjemputan_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="produk" class="produk-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-end justify-between mb-10 flex-wrap gap-4">
                <div>
                    <p class="section-label">{{ __('home.produk_label') }}</p>
                    <h2 class="section-title">{{ __('home.produk_title') }}</h2>
                </div>
                <a href="{{ route('produk') }}" class="border border-slate-300 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-white transition">{{ __('home.lihat_semua') }}</a>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">

                <div class="produk-card">
                    <img src="https://images.unsplash.com/photo-1635772435778-5d6cf42dc46e?w=500&q=80" class="produk-image" alt="Oli Motul">
                    <div class="p-5">
                        <h3 class="produk-name">Oli Motul 5100 4T 10W-40</h3>
                        <p class="produk-price">Rp 145.000</p>
                        <p class="produk-rating">★★★★★ <span class="text-slate-400">(128)</span></p>
                        <button class="btn-produk">{{ __('home.tambah_keranjang') }}</button>
                    </div>
                </div>

                <div class="produk-card">
                    <img src="https://images.unsplash.com/photo-1621361365424-06f0e1eb0eab?w=500&q=80" class="produk-image" alt="Kampas Rem">
                    <div class="p-5">
                        <h3 class="produk-name">Kampas Rem Daytona Lap Balap</h3>
                        <p class="produk-price">Rp 85.000</p>
                        <p class="produk-rating">★★★★☆ <span class="text-slate-400">(96)</span></p>
                        <button class="btn-produk">{{ __('home.tambah_keranjang') }}</button>
                    </div>
                </div>

                <div class="produk-card">
                    <img src="https://images.unsplash.com/photo-1592853625597-7d17be820d18?w=500&q=80" class="produk-image" alt="Busi NGK">
                    <div class="p-5">
                        <h3 class="produk-name">Busi NGK Iridium G-Power</h3>
                        <p class="produk-price">Rp 60.000</p>
                        <p class="produk-rating">★★★★★ <span class="text-slate-400">(210)</span></p>
                        <button class="btn-produk">{{ __('home.tambah_keranjang') }}</button>
                    </div>
                </div>

                <div class="produk-card">
                    <img src="https://images.unsplash.com/photo-1621963942357-587cc9d9d044?w=500&q=80" class="produk-image" alt="Ban Michelin">
                    <div class="p-5">
                        <h3 class="produk-name">Ban Michelin Pilot Street 90/80</h3>
                        <p class="produk-price">Rp 450.000</p>
                        <p class="produk-rating">★★★★☆ <span class="text-slate-400">(340)</span></p>
                        <button class="btn-produk">{{ __('home.tambah_keranjang') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="tentang-section">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-14 items-center">
            <div class="tentang-image">
                <img src="https://images.unsplash.com/photo-1599256621730-535171e28e50?w=900&q=80" alt="Mekanik bekerja" class="w-full h-96 object-cover">
            </div>
            <div>
                <p class="section-label">{{ __('home.tentang_label') }}</p>
                <h2 class="section-title mb-6">{{ __('home.tentang_title') }}</h2>
                <p class="text-slate-500 leading-relaxed mb-10">
                    {{ __('home.tentang_text') }}
                </p>
                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <p class="stat-number">500+</p>
                        <p class="stat-label">{{ __('home.stat_pelanggan') }}</p>
                    </div>
                    <div>
                        <p class="stat-number">10+</p>
                        <p class="stat-label">{{ __('home.stat_pengalaman') }}</p>
                    </div>
                    <div>
                        <p class="stat-number">50+</p>
                        <p class="stat-label">{{ __('home.stat_mekanik') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection