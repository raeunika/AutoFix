@extends('layouts.admin')

@section('title', __('laporan.judul_halaman_montir'))

@push('styles')
    @vite('resources/css/admin/laporan.css')
@endpush

@section('content')

    @php
        $fieldMontir = [
            ['name' => 'nama', 'label' => __('laporan.nama'), 'type' => 'text'],
            ['name' => 'telepon', 'label' => __('laporan.telepon'), 'type' => 'tel'],
            [
                'name' => 'spesialisasi',
                'label' => __('laporan.spesialisasi'),
                'type' => 'select',
                'options' => collect($spesialisasiList)->mapWithKeys(fn ($s) => [$s => $s])->all(),
            ],
            ['name' => 'pengalaman', 'label' => __('laporan.pengalaman'), 'type' => 'number'],
            [
                'name' => 'status_kerja',
                'label' => __('laporan.status_kerja'),
                'type' => 'select',
                'options' => [
                    'aktif' => __('laporan.status_aktif'),
                    'cuti' => __('laporan.status_cuti'),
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
                <span class="lpr-breadcrumb-current">{{ __('laporan.menu_montir') }}</span>
            </nav>
            <h1 class="admin-title">{{ __('laporan.judul_montir') }}</h1>
            <p class="admin-subtitle">{{ __('laporan.subjudul_montir') }}</p>
        </div>

        <div class="lpr-actions">
            @include('admin.laporan.partials.aksi', ['jenis' => 'montir'])
        </div>
    </div>

    @include('admin.laporan.partials.alerts')

    @include('admin.laporan.partials.stats', ['stats' => $stats])

    {{-- Daftar montir --}}
    <div class="admin-table-wrap mt-6">
        <div class="lpr-panel-head">
            <h2 class="lpr-panel-title">{{ __('laporan.daftar_montir') }}</h2>

            <div class="lpr-toolbar">
                <form method="GET" action="{{ route('admin.laporan.montir.index') }}" class="lpr-filter">
                    <label class="lpr-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('laporan.cari_montir') }}" aria-label="{{ __('laporan.cari_montir') }}">
                    </label>

                    <select name="status" class="lpr-select" aria-label="{{ __('laporan.status') }}" onchange="this.form.submit()">
                        <option value="">{{ __('laporan.semua_status') }}</option>
                        @foreach (['tersedia', 'penuh', 'cuti'] as $opsi)
                            <option value="{{ $opsi }}" @selected(request('status') === $opsi)>{{ __('laporan.status_' . $opsi) }}</option>
                        @endforeach
                    </select>
                </form>

                <button type="button" class="lpr-btn lpr-btn-primary" data-modal-open="modal-montir">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    {{ __('laporan.tambah_montir') }}
                </button>
            </div>
        </div>

        <div class="lpr-table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>{{ __('laporan.id_montir') }}</th>
                        <th>{{ __('laporan.montir') }}</th>
                        <th>{{ __('laporan.telepon') }}</th>
                        <th>{{ __('laporan.spesialisasi') }}</th>
                        <th>{{ __('laporan.pengalaman') }}</th>
                        <th>{{ __('laporan.beban_kerja') }}</th>
                        <th>{{ __('laporan.status') }}</th>
                        <th class="lpr-col-aksi">{{ __('laporan.aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paginator as $montir)
                        <tr>
                            <td class="lpr-id">{{ $montir->id }}</td>
                            <td><span class="lpr-name">{{ $montir->nama }}</span></td>
                            <td class="lpr-muted">{{ $montir->telepon }}</td>
                            <td>{{ $montir->spesialisasi }}</td>
                            <td class="lpr-muted">{{ __('laporan.pengalaman_tahun', ['tahun' => $montir->pengalaman]) }}</td>
                            <td>
                                <span class="lpr-load {{ $montir->status === 'penuh' ? 'lpr-load--full' : '' }}">
                                    <span class="lpr-load-count">{{ $montir->beban }}</span>
                                    /{{ $kapasitasMaks }} {{ __('laporan.satuan_job') }}
                                </span>
                            </td>
                            <td>
                                <span class="lpr-badge-{{ $montir->status }}">{{ __('laporan.status_' . $montir->status) }}</span>
                            </td>
                            <td class="lpr-col-aksi">
                                <div class="lpr-row-actions">
                                    <button type="button" class="lpr-icon-btn"
                                            data-modal-open="modal-montir"
                                            data-item="{{ json_encode([
                                                'id' => $montir->id,
                                                'nama' => $montir->nama,
                                                'telepon' => $montir->telepon,
                                                'spesialisasi' => $montir->spesialisasi,
                                                'pengalaman' => $montir->pengalaman,
                                                'status_kerja' => $montir->status_kerja,
                                            ]) }}"
                                            aria-label="{{ __('laporan.ubah') }} {{ $montir->nama }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4z"/></svg>
                                    </button>

                                    <form method="POST" action="{{ route('admin.laporan.montir.destroy', $montir->id) }}"
                                          onsubmit="return confirm({{ Js::from(__('laporan.konfirmasi_hapus', ['nama' => $montir->nama])) }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lpr-icon-btn lpr-icon-btn--danger" aria-label="{{ __('laporan.hapus') }} {{ $montir->nama }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-slate-400 py-10">{{ __('laporan.montir_kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('admin.laporan.partials.pagination', ['paginator' => $paginator])
    </div>

    @include('admin.laporan.partials.form-modal', [
        'modalId' => 'modal-montir',
        'judulTambah' => __('laporan.tambah_montir'),
        'judulEdit' => __('laporan.edit_montir'),
        'storeUrl' => route('admin.laporan.montir.store'),
        'updateUrl' => route('admin.laporan.montir.update', ['id' => '__ID__']),
        'fields' => $fieldMontir,
    ])

@endsection