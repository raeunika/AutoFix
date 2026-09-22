@extends('layouts.admin')

@section('title', __('penjemputan.judul_halaman'))

@push('styles')
    @vite('resources/css/admin/penjemputan.css')
@endpush

@section('content')

    <div class="mb-2">
        <nav class="pjm-breadcrumb" aria-label="Breadcrumb">
            <span>{{ __('penjemputan.breadcrumb_admin') }}</span>
            <span>/</span>
            <span class="pjm-breadcrumb-current">{{ __('penjemputan.breadcrumb_halaman') }}</span>
        </nav>
        <h1 class="admin-title">{{ __('penjemputan.judul') }}</h1>
        <p class="admin-subtitle">{{ __('penjemputan.subjudul') }}</p>
    </div>

    {{-- Kartu ringkasan --}}
    <div class="pjm-stat-grid mt-6">
        <div class="pjm-stat-card">
            <div class="pjm-stat-top">
                <span class="pjm-stat-label">{{ __('penjemputan.permintaan_baru') }}</span>
                <span class="pjm-stat-icon pjm-stat-icon--amber">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
                </span>
            </div>
            <div class="pjm-stat-value">{{ number_format($permintaanBaru, 0, ',', '.') }}</div>
        </div>

        <div class="pjm-stat-card">
            <div class="pjm-stat-top">
                <span class="pjm-stat-label">{{ __('penjemputan.menunggu_montir') }}</span>
                <span class="pjm-stat-icon pjm-stat-icon--indigo">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/></svg>
                </span>
            </div>
            <div class="pjm-stat-value">{{ number_format($menungguMontir, 0, ',', '.') }}</div>
        </div>

        <div class="pjm-stat-card">
            <div class="pjm-stat-top">
                <span class="pjm-stat-label">{{ __('penjemputan.sedang_dijemput') }}</span>
                <span class="pjm-stat-icon pjm-stat-icon--purple">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 3h15v13H1zM16 8h4l3 3v5h-7z"/><circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="18.5" r="2"/></svg>
                </span>
            </div>
            <div class="pjm-stat-value">{{ number_format($sedangDijemput, 0, ',', '.') }}</div>
        </div>

        <div class="pjm-stat-card">
            <div class="pjm-stat-top">
                <span class="pjm-stat-label">{{ __('penjemputan.selesai_diangkut') }}</span>
                <span class="pjm-stat-icon pjm-stat-icon--green">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/></svg>
                </span>
            </div>
            <div class="pjm-stat-value">{{ number_format($selesaiDiangkut, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="pjm-layout mt-6">

        {{-- Tabel penjemputan --}}
        <div class="admin-table-wrap">
            <div class="pjm-table-scroll">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('penjemputan.id') }}</th>
                            <th>{{ __('penjemputan.pelanggan') }}</th>
                            <th>{{ __('penjemputan.lokasi_jemput') }}</th>
                            <th>{{ __('penjemputan.motor') }}</th>
                            <th>{{ __('penjemputan.waktu_jemput') }}</th>
                            <th>{{ __('penjemputan.montir') }}</th>
                            <th>{{ __('penjemputan.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjemputan as $item)
                            <tr>
                                <td class="pjm-id">{{ $item->id_penjemputan }}</td>
                                <td>
                                    <span class="pjm-name">{{ $item->pelanggan }}</span>
                                    <span class="pjm-sub">{{ $item->telepon }}</span>
                                </td>
                                <td>{{ $item->lokasi }}</td>
                                <td class="pjm-motor">{{ $item->motor }}</td>
                                <td class="pjm-waktu">{{ $item->waktu->translatedFormat('d M, H:i') }}</td>
                                <td>
                                    @if ($item->montir)
                                        {{ $item->montir }}
                                    @else
                                        <span class="pjm-unassigned">{{ __('penjemputan.belum_ditugaskan') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="pjm-badge-{{ $item->status }}">
                                        {{ __('penjemputan.status_' . $item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-slate-400 py-10">{{ __('penjemputan.penjemputan_kosong') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kapasitas & antrean montir --}}
        <aside class="pjm-side">
            <h2 class="pjm-side-title">{{ __('penjemputan.kapasitas_judul') }}</h2>
            <p class="pjm-side-sub">{{ __('penjemputan.kapasitas_subjudul', ['maks' => $kapasitasMaks]) }}</p>

            <ul class="pjm-montir-list">
                @forelse ($montirList as $montir)
                    <li class="pjm-montir">
                        <div class="pjm-montir-info">
                            <span class="pjm-dot {{ $montir->penuh ? 'pjm-dot--full' : 'pjm-dot--ok' }}"></span>
                            <div class="min-w-0">
                                <span class="pjm-montir-name">{{ $montir->nama }}</span>
                                <span class="pjm-montir-status {{ $montir->penuh ? 'pjm-montir-status--full' : '' }}">
                                    {{ $montir->penuh ? __('penjemputan.montir_penuh') : __('penjemputan.montir_tersedia') }}
                                </span>
                            </div>
                        </div>
                        <span class="pjm-load {{ $montir->penuh ? 'pjm-load--full' : '' }}">
                            <span class="pjm-load-count">{{ $montir->beban }}</span>
                            /{{ $kapasitasMaks }} {{ __('penjemputan.satuan_job') }}
                        </span>
                    </li>
                @empty
                    <li class="text-center text-slate-400 text-sm py-6">{{ __('penjemputan.montir_kosong') }}</li>
                @endforelse
            </ul>

            <div class="pjm-side-foot">
                <p class="pjm-side-hint">{{ __('penjemputan.petunjuk_tugaskan') }}</p>
                <button type="button" class="pjm-btn-assign">{{ __('penjemputan.tugaskan_montir_siaga') }}</button>
            </div>
        </aside>

    </div>

@endsection