@extends('layouts.admin')

@section('title', __('dashboard.judul_halaman'))

@push('styles')
    @vite('resources/css/admin/dashboard.css')
@endpush

@section('content')

    <div class="flex items-center justify-between mb-2 flex-wrap gap-4">
        <div>
            <h1 class="admin-title">{{ __('admin-dashboard.selamat_datang', ['nama' => auth()->user()->name ?? 'Admin']) }}</h1>
            <p class="admin-subtitle">
                {{ __('admin-dashboard.hari_ini_adalah') }} {{ ucfirst($today->translatedFormat('l, d F Y')) }}
                &bull;
                {{ __('admin-dashboard.update_terakhir', ['waktu' => $lastUpdated->diffForHumans()]) }}
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-refresh">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2v6h-6M3 22v-6h6M3.5 9a9 9 0 0115-4l2.5 2M20.5 15a9 9 0 01-15 4L3 17"/></svg>
            {{ __('admin-dashboard.refresh_data') }}
        </a>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="stat-grid mt-6">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">{{ __('admin-dashboard.total_produk') }}</span>
                <span class="stat-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($totalProduk, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ __('admin-dashboard.produk_baru_minggu_ini', ['jumlah' => $produkBaruMinggu]) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">{{ __('admin-dashboard.booking_hari_ini') }}</span>
                <span class="stat-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($bookingHariIni, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ __('admin-dashboard.booking_dalam_antrean', ['jumlah' => $bookingAntrean]) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">{{ __('admin-dashboard.pendapatan_bulan_ini') }}</span>
                <span class="stat-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></svg>
                </span>
            </div>
            <div class="stat-value">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ __('admin-dashboard.yoy_naik', ['persen' => $pendapatanYoy]) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">{{ __('admin-dashboard.pelanggan_baru') }}</span>
                <span class="stat-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($pelangganBaru, 0, ',', '.') }}</div>
            <div class="stat-sub">{{ __('admin-dashboard.kenaikan_pesat') }}</div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="chart-grid mt-6">

        <div class="chart-panel">
            <div class="chart-head">
                <h2 class="chart-title">{{ __('admin-dashboard.tren_pendapatan') }}</h2>
                <span class="chart-unit">{{ __('admin-dashboard.satuan_juta_rupiah') }}</span>
            </div>

            @php
                $maxPendapatan = collect($pendapatanBulanan)->max('value') ?: 1;
            @endphp

            <div class="bar-chart">
                @foreach ($pendapatanBulanan as $bulan)
                    <div class="bar-col">
                        <span class="bar-val">{{ $bulan['value'] }}</span>
                        <div class="bar" style="height: {{ round($bulan['value'] / $maxPendapatan * 100, 1) }}%"></div>
                        <span class="bar-label">{{ $bulan['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Pesanan suku cadang terbaru --}}
    <div class="admin-table-wrap mt-6">
        <h2 class="table-panel-title">{{ __('admin-dashboard.pesanan_terbaru') }}</h2>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('admin-dashboard.id_pesanan') }}</th>
                        <th>{{ __('admin-dashboard.pelanggan') }}</th>
                        <th>{{ __('admin-dashboard.produk') }}</th>
                        <th>{{ __('admin-dashboard.total_bayar') }}</th>
                        <th>{{ __('admin-dashboard.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="mono">{{ $pesanan->id_pesanan }}</td>
                            <td>{{ $pesanan->pelanggan }}</td>
                            <td>{{ $pesanan->produk }}</td>
                            <td class="amount">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge-{{ $pesanan->status }}">
                                    {{ __('admin-dashboard.status_' . $pesanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-slate-400 py-10">{{ __('admin-dashboard.pesanan_kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Booking servis terjadwal --}}
    <div class="admin-table-wrap mt-6">
        <h2 class="table-panel-title">{{ __('admin-dashboard.booking_terjadwal') }}</h2>
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('admin-dashboard.id_booking') }}</th>
                        <th>{{ __('admin-dashboard.pelanggan') }}</th>
                        <th>{{ __('admin-dashboard.layanan') }}</th>
                        <th>{{ __('admin-dashboard.tanggal_jam') }}</th>
                        <th>{{ __('admin-dashboard.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookingTerjadwal as $booking)
                        <tr>
                            <td class="mono">{{ $booking->id_booking }}</td>
                            <td>{{ $booking->pelanggan }}</td>
                            <td>{{ $booking->layanan }}</td>
                            <td class="tgl">{{ $booking->tanggal->translatedFormat('d M Y') }}, {{ $booking->jam }} WIB</td>
                            <td>
                                <span class="badge-{{ $booking->status }}">
                                    {{ __('admin-dashboard.status_' . $booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-slate-400 py-10">{{ __('admin-dashboard.booking_kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection