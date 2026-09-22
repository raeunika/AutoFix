@extends('layouts.admin')

@section('title', __('laporan.judul_halaman_pelanggan'))

@push('styles')
    @vite('resources/css/admin/laporan.css')
@endpush

@section('content')

    @php
        $fieldPelanggan = [
            ['name' => 'nama', 'label' => __('laporan.nama'), 'type' => 'text'],
            ['name' => 'email', 'label' => __('laporan.email'), 'type' => 'email'],
            ['name' => 'telepon', 'label' => __('laporan.telepon'), 'type' => 'tel'],
            ['name' => 'motor', 'label' => __('laporan.motor'), 'type' => 'text'],
            [
                'name' => 'status',
                'label' => __('laporan.status'),
                'type' => 'select',
                'options' => [
                    'aktif' => __('laporan.status_aktif'),
                    'nonaktif' => __('laporan.status_nonaktif'),
                ],
            ],
        ];
    @endphp

    <div class="lpr-head">
        <div>
            <nav class="lpr-breadcrumb" aria-label="Breadcrumb">
                <span>{{ __('laporan.breadcrumb_admin') }}</span>
                <span>/</span>
                <span>{{ __('laporan.menu_laporan') }}</span>
                <span>/</span>
                <span class="lpr-breadcrumb-current">{{ __('laporan.menu_pelanggan') }}</span>
            </nav>
            <h1 class="admin-title">{{ __('laporan.judul_pelanggan') }}</h1>
            <p class="admin-subtitle">{{ __('laporan.subjudul_pelanggan') }}</p>
        </div>

        <div class="lpr-actions">
            @include('admin.laporan.partials.aksi', ['jenis' => 'pelanggan'])
        </div>
    </div>

    @include('admin.laporan.partials.alerts')

    @include('admin.laporan.partials.stats', ['stats' => $stats])

    {{-- Daftar pelanggan --}}
    <div class="admin-table-wrap mt-6">
        <div class="lpr-panel-head">
            <h2 class="lpr-panel-title">{{ __('laporan.daftar_pelanggan') }}</h2>

            <div class="lpr-toolbar">
                <form method="GET" action="{{ route('admin.laporan.pelanggan.index') }}" class="lpr-filter">
                    <label class="lpr-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('laporan.cari_pelanggan') }}" aria-label="{{ __('laporan.cari_pelanggan') }}">
                    </label>

                    <select name="status" class="lpr-select" aria-label="{{ __('laporan.status') }}" onchange="this.form.submit()">
                        <option value="">{{ __('laporan.semua_status') }}</option>
                        @foreach (['aktif', 'nonaktif'] as $opsi)
                            <option value="{{ $opsi }}" @selected(request('status') === $opsi)>{{ __('laporan.status_' . $opsi) }}</option>
                        @endforeach
                    </select>
                </form>

                <button type="button" class="lpr-btn lpr-btn-primary" data-modal-open="modal-pelanggan">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    {{ __('laporan.tambah_pelanggan') }}
                </button>
            </div>
        </div>

        <div class="lpr-table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('laporan.id_pelanggan') }}</th>
                        <th>{{ __('laporan.pelanggan') }}</th>
                        <th>{{ __('laporan.telepon') }}</th>
                        <th>{{ __('laporan.motor') }}</th>
                        <th>{{ __('laporan.total_transaksi') }}</th>
                        <th>{{ __('laporan.total_belanja') }}</th>
                        <th>{{ __('laporan.bergabung') }}</th>
                        <th>{{ __('laporan.status') }}</th>
                        <th class="lpr-col-aksi">{{ __('laporan.aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paginator as $pelanggan)
                        <tr>
                            <td class="lpr-id">{{ $pelanggan->id }}</td>
                            <td>
                                <span class="lpr-name">{{ $pelanggan->nama }}</span>
                                <span class="lpr-sub">{{ $pelanggan->email }}</span>
                            </td>
                            <td class="lpr-muted">{{ $pelanggan->telepon }}</td>
                            <td>{{ $pelanggan->motor }}</td>
                            <td>{{ number_format($pelanggan->total_transaksi, 0, ',', '.') }}</td>
                            <td class="lpr-amount">Rp {{ number_format($pelanggan->total_belanja, 0, ',', '.') }}</td>
                            <td class="lpr-muted">{{ $pelanggan->bergabung->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="lpr-badge-{{ $pelanggan->status }}">{{ __('laporan.status_' . $pelanggan->status) }}</span>
                            </td>
                            <td class="lpr-col-aksi">
                                <div class="lpr-row-actions">
                                    <button type="button" class="lpr-icon-btn"
                                            data-modal-open="modal-pelanggan"
                                            data-item="{{ json_encode([
                                                'id' => $pelanggan->id,
                                                'nama' => $pelanggan->nama,
                                                'email' => $pelanggan->email,
                                                'telepon' => $pelanggan->telepon,
                                                'motor' => $pelanggan->motor,
                                                'status' => $pelanggan->status,
                                            ]) }}"
                                            aria-label="{{ __('laporan.ubah') }} {{ $pelanggan->nama }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4z"/></svg>
                                    </button>

                                    <form method="POST" action="{{ route('admin.laporan.pelanggan.destroy', $pelanggan->id) }}"
                                          onsubmit="return confirm({{ Js::from(__('laporan.konfirmasi_hapus', ['nama' => $pelanggan->nama])) }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lpr-icon-btn lpr-icon-btn--danger" aria-label="{{ __('laporan.hapus') }} {{ $pelanggan->nama }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-slate-400 py-10">{{ __('laporan.pelanggan_kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('admin.laporan.partials.pagination', ['paginator' => $paginator])
    </div>

    @include('admin.laporan.partials.form-modal', [
        'modalId' => 'modal-pelanggan',
        'judulTambah' => __('laporan.tambah_pelanggan'),
        'judulEdit' => __('laporan.edit_pelanggan'),
        'storeUrl' => route('admin.laporan.pelanggan.store'),
        'updateUrl' => route('admin.laporan.pelanggan.update', ['id' => '__ID__']),
        'fields' => $fieldPelanggan,
    ])

@endsection