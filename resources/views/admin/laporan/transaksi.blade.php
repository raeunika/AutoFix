@extends('layouts.admin')

@section('title', __('laporan.judul_halaman_transaksi'))

@push('styles')
    @vite('resources/css/admin/laporan.css')
@endpush

@section('content')

    <div class="lpr-head">
        <div>
            <nav class="lpr-breadcrumb" aria-label="Breadcrumb">
                <span>{{ __('laporan.breadcrumb_admin') }}</span>
                <span>/</span>
                <span class="lpr-breadcrumb-current">{{ __('laporan.menu_laporan') }}</span>
            </nav>
            <h1 class="admin-title">{{ __('laporan.judul') }}</h1>
            <p class="admin-subtitle">{{ __('laporan.subjudul') }}</p>
        </div>

        <div class="lpr-actions">
            <form method="GET" action="{{ route('admin.laporan.transaksi.index') }}" class="lpr-daterange">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg>
                <input type="date" name="dari" value="{{ $dari }}" aria-label="{{ __('laporan.dari') }}" onchange="this.form.submit()">
                <span aria-hidden="true">-</span>
                <input type="date" name="sampai" value="{{ $sampai }}" aria-label="{{ __('laporan.sampai') }}" onchange="this.form.submit()">
            </form>

            @include('admin.laporan.partials.aksi', ['jenis' => 'transaksi'])
        </div>
    </div>

    @include('admin.laporan.partials.alerts')

    @include('admin.laporan.partials.stats', ['stats' => $stats])

    {{-- Riwayat transaksi --}}
    <div class="admin-table-wrap mt-6">
        <div class="lpr-panel-head">
            <h2 class="lpr-panel-title">{{ __('laporan.riwayat_transaksi') }}</h2>
        </div>

        <div class="lpr-table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('laporan.id_transaksi') }}</th>
                        <th>{{ __('laporan.pelanggan') }}</th>
                        <th>{{ __('laporan.jenis') }}</th>
                        <th>{{ __('laporan.item') }}</th>
                        <th>{{ __('laporan.total') }}</th>
                        <th>{{ __('laporan.tanggal') }}</th>
                        <th>{{ __('laporan.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paginator as $transaksi)
                        <tr>
                            <td class="lpr-id">{{ $transaksi->id }}</td>
                            <td>{{ $transaksi->pelanggan }}</td>
                            <td>
                                <span class="lpr-jenis-{{ $transaksi->jenis }}">{{ __('laporan.jenis_' . $transaksi->jenis) }}</span>
                            </td>
                            <td>{{ $transaksi->item }}</td>
                            <td class="lpr-amount">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                            <td class="lpr-muted">{{ $transaksi->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="lpr-badge-{{ $transaksi->status }}">{{ __('laporan.status_' . $transaksi->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-slate-400 py-10">{{ __('laporan.transaksi_kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('admin.laporan.partials.pagination', ['paginator' => $paginator])
    </div>

@endsection