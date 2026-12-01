@extends('layouts.admin')

@section('title', 'Kelola Layanan - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/layanan.css')
@endpush

@section('content')

    @php
        $tabs = ['booking' => 'Semua Booking', 'penjemputan' => 'Penjemputan', 'home_service' => 'Home Service'];
        $isJemput = $tab === 'penjemputan';
    @endphp

    <p class="admin-breadcrumb mb-2">
        <span>Admin</span> / <span class="lyn-breadcrumb-current">Kelola Layanan</span>
    </p>

    <div class="flex items-center justify-between mb-2 flex-wrap gap-3">
        <div>
            <h1 class="admin-title">Kelola Layanan</h1>
            <p class="admin-subtitle">Booking servis, penjemputan motor, dan home service AutoFix dalam satu halaman</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="#panel-tambah" class="lyn-btn-tambah">+ Booking Baru</a>
            <a href="{{ route('admin.layanan.export', request()->except('page')) }}" class="lyn-btn-pdf">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Unduh PDF
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 text-emerald-600 text-sm rounded-lg p-3 mt-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 text-sm rounded-lg p-3 mt-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Kartu ringkasan --}}
    <div class="lyn-stat-grid mt-6">
        <div class="lyn-stat-card">
            <span class="lyn-stat-label">Total Pelanggan</span>
            <div class="lyn-stat-value">{{ number_format($ringkasan['pelanggan'], 0, ',', '.') }}</div>
        </div>
        <div class="lyn-stat-card">
            <span class="lyn-stat-label">Total Booking</span>
            <div class="lyn-stat-value">{{ number_format($ringkasan['booking'], 0, ',', '.') }}</div>
        </div>
        <div class="lyn-stat-card">
            <span class="lyn-stat-label">Penjemputan Aktif</span>
            <div class="lyn-stat-value">{{ number_format($ringkasan['jemputAktif'], 0, ',', '.') }}</div>
        </div>
        <div class="lyn-stat-card">
            <span class="lyn-stat-label">Home Service Aktif</span>
            <div class="lyn-stat-value">{{ number_format($ringkasan['homeAktif'], 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Tab --}}
    <div class="lyn-tabs mt-6">
        @foreach ($tabs as $kunci => $label)
            <a href="{{ route('admin.layanan.index', ['tab' => $kunci]) }}" class="lyn-tab {{ $tab === $kunci ? 'lyn-tab--active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" class="lyn-toolbar mt-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pelanggan / motor / plat / ID..." class="lyn-input lyn-input--search">

        <select name="status" class="lyn-input">
            <option value="">Status: Semua</option>
            @foreach ($statusList as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <input type="date" name="dari" value="{{ request('dari') }}" class="lyn-input" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="lyn-input" title="Sampai tanggal">

        <button type="submit" class="lyn-btn-filter">Terapkan</button>
        <a href="{{ route('admin.layanan.index', ['tab' => $tab]) }}" class="lyn-btn-reset">Reset</a>
    </form>

    {{-- Tabel --}}
    <div class="admin-table-wrap">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>{{ $tab === 'booking' ? 'Layanan' : 'Alamat' }}</th>
                        <th>Montir</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $b)
                        @php $st = $isJemput ? ($b->status_jemput ?: 'menunggu') : $b->status; @endphp
                        <tr>
                            <td class="font-semibold">{{ $b->kode_booking }}</td>
                            <td>
                                <span class="lyn-name">{{ $b->user->name ?? '-' }}</span>
                                <span class="lyn-sub">{{ $b->user->phone ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="lyn-name">{{ $b->jenis_motor }}</span>
                                <span class="lyn-sub">{{ $b->plat_nomor }}</span>
                            </td>
                            @if ($tab === 'booking')
                                <td><span class="lyn-tipe lyn-tipe--{{ $b->tipe_layanan }}">{{ $tipeLabel[$b->tipe_layanan] ?? '-' }}</span></td>
                            @else
                                <td class="lyn-wrap text-slate-600">{{ $b->alamat_layanan ?: '-' }}</td>
                            @endif
                            <td>
                                @if ($b->montir)
                                    {{ $b->montir->nama }}
                                @else
                                    <span class="lyn-unassigned">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-slate-500">{{ $b->jadwal->translatedFormat('d M Y, H:i') }}</td>
                            <td><span class="lyn-badge lyn-badge--{{ $st }}">{{ ucfirst($st) }}</span></td>
                            <td class="text-right space-x-3">
                                <a href="#panel-detail-{{ $b->id }}" class="lyn-link">Detail</a>
                                <a href="#panel-edit-{{ $b->id }}" class="lyn-link">Edit</a>
                                @if ($b->status !== 'dibatalkan')
                                    <form action="{{ route('admin.layanan.destroy', $b) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lyn-link lyn-link--danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-slate-400 py-10">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $data->links() }}
    </div>

    {{-- Panel detail & edit per baris --}}
    @foreach ($data as $b)
        {{-- DETAIL --}}
        <div id="panel-detail-{{ $b->id }}" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">Detail {{ $b->kode_booking }}</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>

                <dl class="lyn-dl">
                    <div><dt>Pelanggan</dt><dd>{{ $b->user->name ?? '-' }}</dd></div>
                    <div><dt>Telepon</dt><dd>{{ $b->user->phone ?? '-' }}</dd></div>
                    <div><dt>Motor</dt><dd>{{ $b->jenis_motor }}</dd></div>
                    <div><dt>Plat Nomor</dt><dd>{{ $b->plat_nomor }}</dd></div>
                    <div><dt>Keluhan</dt><dd class="whitespace-normal">{{ $b->keluhan ?: '-' }}</dd></div>
                    <div><dt>Layanan</dt><dd>{{ $tipeLabel[$b->tipe_layanan] ?? '-' }}</dd></div>
                    @if ($b->tipe_layanan !== 'bengkel')
                        <div><dt>{{ $b->tipe_layanan === 'jemput' ? 'Alamat Jemput' : 'Alamat Home Service' }}</dt><dd class="whitespace-normal">{{ $b->alamat_layanan ?: '-' }}</dd></div>
                    @endif
                    <div><dt>Jadwal</dt><dd>{{ $b->jadwal->translatedFormat('l, d F Y, H:i') }} WIB</dd></div>
                    <div><dt>Montir</dt><dd>{{ $b->montir->nama ?? 'Belum ditugaskan' }}</dd></div>
                    <div><dt>Status Booking</dt><dd><span class="lyn-badge lyn-badge--{{ $b->status }}">{{ ucfirst($b->status) }}</span></dd></div>
                    @if ($b->tipe_layanan === 'jemput')
                        <div><dt>Status Jemput</dt><dd><span class="lyn-badge lyn-badge--{{ $b->status_jemput ?: 'menunggu' }}">{{ ucfirst($b->status_jemput ?: 'menunggu') }}</span></dd></div>
                    @endif
                </dl>

                <div class="flex gap-3 mt-8">
                    <a href="#" class="btn-batal text-center">Tutup</a>
                    <a href="#panel-edit-{{ $b->id }}" class="btn-simpan text-center">Edit</a>
                </div>
            </div>
        </div>

        {{-- EDIT --}}
        <div id="panel-edit-{{ $b->id }}" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">Edit {{ $b->kode_booking }}</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>
                <form action="{{ route('admin.layanan.update', $b) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="form-label">Montir</label>
                        <select name="montir_id" class="form-input">
                            <option value="">Belum Ditugaskan</option>
                            @foreach ($montirs as $m)
                                <option value="{{ $m->id }}" {{ $b->montir_id == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="form-label">Layanan</label>
                        <select name="tipe_layanan" class="form-input" data-tipe-select>
                            @foreach ($tipeLabel as $nilai => $label)
                                <option value="{{ $nilai }}" {{ $b->tipe_layanan === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5" data-alamat-box>
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat_layanan" rows="2" class="form-input" placeholder="Alamat lengkap pelanggan">{{ $b->alamat_layanan }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ $b->tanggal->format('Y-m-d') }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Jam</label>
                            <input type="time" name="jam" value="{{ substr($b->waktu, 0, 5) }}" class="form-input">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label">Status Booking</label>
                        <select name="status" class="form-input">
                            @foreach ($statusBooking as $s)
                                <option value="{{ $s }}" {{ $b->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6" data-jemput-box>
                        <label class="form-label">Status Penjemputan</label>
                        <select name="status_jemput" class="form-input">
                            @foreach ($statusJemputList as $s)
                                <option value="{{ $s }}" {{ ($b->status_jemput ?: 'menunggu') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <a href="#" class="btn-batal text-center">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    {{-- TAMBAH --}}
    <div id="panel-tambah" class="hidden target:block">
        <div class="panel-overlay"></div>
        <div class="panel-box">
            <div class="flex items-center justify-between mb-6">
                <h2 class="panel-title">Booking Baru</h2>
                <a href="#" class="panel-close">✕</a>
            </div>
            <form action="{{ route('admin.layanan.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-input">
                        @foreach ($pelanggans as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="form-label">Merek / Tipe Motor</label>
                        <input type="text" name="jenis_motor" placeholder="Vario 125" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" name="plat_nomor" placeholder="N 1234 AB" class="form-input">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label">Keluhan</label>
                    <input type="text" name="keluhan" placeholder="Rem bunyi, mesin susah menyala, dll" class="form-input">
                </div>

                <div class="mb-5">
                    <label class="form-label">Montir</label>
                    <select name="montir_id" class="form-input">
                        <option value="">Belum Ditugaskan</option>
                        @foreach ($montirs as $m)
                            <option value="{{ $m->id }}">{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="form-label">Layanan</label>
                    <select name="tipe_layanan" class="form-input" data-tipe-select>
                        @foreach ($tipeLabel as $nilai => $label)
                            <option value="{{ $nilai }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5" data-alamat-box>
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_layanan" rows="2" class="form-input" placeholder="Alamat lengkap pelanggan"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Jam</label>
                        <input type="time" name="jam" class="form-input">
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="#" class="btn-batal text-center">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // alamat hanya tampil untuk jemput/home service; status jemput hanya untuk jemput
        document.querySelectorAll('[data-tipe-select]').forEach(function (sel) {
            var form = sel.closest('form');
            var alamat = form.querySelector('[data-alamat-box]');
            var jemput = form.querySelector('[data-jemput-box]');
            var sync = function () {
                if (alamat) alamat.classList.toggle('hidden', sel.value === 'bengkel');
                if (jemput) jemput.classList.toggle('hidden', sel.value !== 'jemput');
            };
            sel.addEventListener('change', sync);
            sync();
        });
    </script>

@endsection