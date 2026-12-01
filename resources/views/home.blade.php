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
                    <a href="{{ route('booking.index') }}" class="btn-primary">{{ __('home.btn_booking') }}</a>
                    <a href="{{ route('produk') }}" class="btn-outline">{{ __('home.btn_belanja') }}</a>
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
            <div class="flex items-end justify-between mb-10 flex-wrap gap-4">
                <div>
                    <p class="section-label">{{ __('home.layanan_label') }}</p>
                    <h2 class="section-title">{{ __('home.layanan_title') }}</h2>
                </div>
                <a href="{{ route('layanan') }}"
                    class="border border-slate-300 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-white transition">{{ __('home.lihat_semua_layanan') }}</a>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.servis_rutin_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.servis_rutin_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.tune_up_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.tune_up_text') }}</p>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.ganti_oli_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.ganti_oli_text') }}</p>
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
                <a href="{{ route('produk') }}"
                    class="border border-slate-300 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-white transition">{{ __('home.lihat_semua_produk') }}</a>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse ($produks as $produk)
                    <div class="produk-card">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="produk-image" alt="{{ $produk->nama }}">
                        @else
                            <div class="produk-image-kosong"></div>
                        @endif
                        <div class="p-5">
                            <h3 class="produk-name">{{ $produk->nama }}</h3>
                            <p class="produk-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                            <button class="btn-produk">{{ __('home.tambah_keranjang') }}</button>
                        </div>
                    </div>
                @empty
                    <p class="produk-kosong">{{ __('home.produk_kosong') }}</p>
                @endforelse
            </div>

        </div>
    </section>

    {{-- tentang --}}
    <section id="tentang" class="tentang-section">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-2 gap-14 items-center">
                <div class="tentang-image">
                    <img src="https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Mekanik bekerja"
                        class="w-full h-96 object-cover">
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

            {{-- Jam operasional --}}
            @php
                $urutanHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
                $pengaturanHome = \App\Models\Pengaturan::first();
                $jamTersimpan = $pengaturanHome?->jam_operasional ?? [];

                $jadwal = [];
                foreach ($urutanHari as $hari) {
                    $jam = $jamTersimpan[$hari] ?? [
                        'buka'      => $hari !== 'minggu',
                        'jam_buka'  => '08:00',
                        'jam_tutup' => '17:00',
                    ];

                    $jadwal[] = [
                        'hari'  => $hari,
                        'buka'  => $jam['jam_buka'],
                        'tutup' => $jam['jam_tutup'],
                        'libur' => !$jam['buka'],
                    ];
                }
            @endphp

            <div class="jadwal-card">
                <h3 class="jadwal-title">{{ __('home.jadwal_title') }}</h3>

                <div class="overflow-x-auto">
                    <table class="jadwal-table">
                        <thead>
                            <tr>
                                <th class="text-left">{{ __('home.jadwal_hari') }}</th>
                                <th class="text-left">{{ __('home.jadwal_buka') }}</th>
                                <th class="text-left">{{ __('home.jadwal_tutup') }}</th>
                                <th class="text-right">{{ __('home.jadwal_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwal as $j)
                                <tr>
                                    <td class="font-medium">{{ __('home.hari_' . $j['hari']) }}</td>
                                    <td>
                                        <span class="jadwal-jam">
                                            {{ $j['buka'] }}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                                            </svg>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="jadwal-jam">
                                            {{ $j['tutup'] }}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                                            </svg>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        @if ($j['libur'])
                                            <span class="badge-libur">{{ __('home.status_libur') }}</span>
                                        @else
                                            <span class="badge-buka">{{ __('home.status_buka') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

@endsection