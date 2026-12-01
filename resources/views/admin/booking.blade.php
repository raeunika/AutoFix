@extends('layouts.admin')

@section('title', 'Kelola Booking - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/booking.css')
@endpush

@section('content')

    <p class="admin-breadcrumb mb-2">
        <span>Admin</span> / <a href="{{ route('admin.booking.index') }}">Kelola Booking</a>
    </p>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="admin-title">Kelola Booking</h1>
            <p class="admin-subtitle">Antrean booking, penugasan montir, dan pengaturan jam booking AutoFix</p>
        </div>
        @if ($tab === 'jam')
            <a href="#panel-tambah-jam" class="lyn-btn-tambah">+ Jam Baru</a>
        @else
            <a href="#panel-tambah" class="lyn-btn-tambah">+ Booking Baru</a>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 text-emerald-600 text-sm rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 text-red-600 text-sm rounded-lg p-3 mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="lyn-stat-grid mb-6">
        <div class="lyn-stat-card"><span class="lyn-stat-label">Total Booking</span><span class="lyn-stat-value">{{ $ringkasan['total'] }}</span></div>
        <div class="lyn-stat-card"><span class="lyn-stat-label">Menunggu</span><span class="lyn-stat-value">{{ $ringkasan['menunggu'] }}</span></div>
        <div class="lyn-stat-card"><span class="lyn-stat-label">Booking Hari Ini</span><span class="lyn-stat-value">{{ $ringkasan['hariIni'] }}</span></div>
        <div class="lyn-stat-card"><span class="lyn-stat-label">Jam Aktif</span><span class="lyn-stat-value">{{ $ringkasan['jamAktif'] }}</span></div>
    </div>

    {{-- Tab --}}
    <div class="lyn-tabs mb-4">
        <a href="{{ route('admin.booking.index') }}" class="lyn-tab {{ $tab === 'booking' ? 'lyn-tab--active' : '' }}">Semua Booking</a>
        <a href="{{ route('admin.booking.index', ['tab' => 'jam']) }}" class="lyn-tab {{ $tab === 'jam' ? 'lyn-tab--active' : '' }}">Jam Booking</a>
    </div>

    @if ($tab === 'jam')

        {{-- ================= TAB JAM BOOKING ================= --}}
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Jam</th>
                        <th>Kuota per Jam</th>
                        <th>Terpakai Hari Ini</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jamList as $jam)
                        <tr>
                            <td class="font-semibold">{{ $jam->jam_tampil }}</td>
                            <td>{{ $jam->kuota }} booking</td>
                            <td class="text-slate-500">{{ $jam->terpakai(today()->toDateString()) }} / {{ $jam->kuota }}</td>
                            <td>
                                <span class="lyn-badge {{ $jam->aktif ? 'lyn-badge--selesai' : 'lyn-badge--dibatalkan' }}">
                                    {{ $jam->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-right space-x-3">
                                <a href="#panel-edit-jam-{{ $jam->id }}" class="lyn-link">Edit</a>
                                @if ($booking->status === 'menunggu')
                                    <form action="{{ route('admin.booking.status', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="lyn-link">Mulai</button>
                                    </form>
                                @elseif ($booking->status === 'diproses')
                                    <form action="{{ route('admin.booking.status', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="lyn-link">Selesai</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.jam-booking.destroy', $jam) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus jam {{ $jam->jam_tampil }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="lyn-link lyn-link--danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-slate-400 py-10">Belum ada jam booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Panel edit jam --}}
        @foreach ($jamList as $jam)
            <div id="panel-edit-jam-{{ $jam->id }}" class="hidden target:block">
                <div class="panel-overlay"></div>
                <div class="panel-box">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="panel-title">Edit Jam {{ $jam->jam_tampil }}</h2>
                        <a href="#" class="panel-close">✕</a>
                    </div>
                    <form action="{{ route('admin.jam-booking.update', $jam) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="form-label">Jam</label>
                            <input type="time" name="jam" value="{{ $jam->jam_label }}" class="form-input">
                        </div>
                        <div class="mb-5">
                            <label class="form-label">Kuota per Jam</label>
                            <input type="number" name="kuota" min="1" max="50" value="{{ $jam->kuota }}" class="form-input">
                        </div>
                        <label class="flex items-center gap-2 mb-6 text-sm text-slate-700">
                            <input type="checkbox" name="aktif" value="1" {{ $jam->aktif ? 'checked' : '' }}>
                            Aktif (bisa dipilih pelanggan)
                        </label>

                        <div class="flex gap-3">
                            <a href="#" class="btn-batal text-center">Batal</a>
                            <button type="submit" class="btn-simpan">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        {{-- Panel tambah jam --}}
        <div id="panel-tambah-jam" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">Jam Booking Baru</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>
                <form action="{{ route('admin.jam-booking.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="form-label">Jam</label>
                        <input type="time" name="jam" class="form-input">
                    </div>
                    <div class="mb-5">
                        <label class="form-label">Kuota per Jam</label>
                        <input type="number" name="kuota" min="1" max="50" value="5" class="form-input">
                    </div>
                    <label class="flex items-center gap-2 mb-6 text-sm text-slate-700">
                        <input type="checkbox" name="aktif" value="1" checked>
                        Aktif (bisa dipilih pelanggan)
                    </label>

                    <div class="flex gap-3">
                        <a href="#" class="btn-batal text-center">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    @else

        {{-- ================= TAB SEMUA BOOKING ================= --}}
        <form method="GET" class="lyn-toolbar mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pelanggan / plat / ID..." class="lyn-input lyn-input--search">

            <select name="status" class="lyn-input">
                <option value="">Status: Semua</option>
                @foreach ($statusList as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>

            <select name="jenis_motor" class="lyn-input">
                <option value="">Jenis Motor: Semua</option>
                @foreach ($jenisMotorList as $j)
                    <option value="{{ $j }}" {{ request('jenis_motor') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>

            <button type="submit" class="lyn-btn-filter">Terapkan</button>
            <a href="{{ route('admin.booking.index') }}" class="lyn-btn-reset">Reset</a>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>Keluhan</th>
                        <th>Montir</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="font-semibold">{{ $booking->kode_booking }}</td>
                            <td>
                                <span class="lyn-name">{{ $booking->user->name ?? '-' }}</span>
                                <span class="lyn-sub">{{ $booking->user->phone ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="lyn-name">{{ $booking->jenis_motor }}</span>
                                <span class="lyn-sub">{{ $booking->plat_nomor }}</span>
                            </td>
                            <td class="text-slate-500">{{ \Illuminate\Support\Str::limit($booking->keluhan, 30) ?: '-' }}</td>
                            <td>
                                @if ($booking->montir)
                                    {{ $booking->montir->nama }}
                                @else
                                    <span class="lyn-unassigned">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-slate-500">{{ $booking->jadwal->translatedFormat('d M Y, H:i') }}</td>
                            <td>
                                <span class="lyn-badge lyn-badge--{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                            </td>
                            <td class="text-right space-x-3">
                                <a href="#panel-edit-{{ $booking->id }}" class="lyn-link">Edit</a>
                                @if ($booking->status !== 'dibatalkan')
                                    <form action="{{ route('admin.booking.destroy', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lyn-link lyn-link--danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-slate-400 py-10">Belum ada booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>

        {{-- Panel edit per booking --}}
        @foreach ($bookings as $booking)
            @php $jamSekarang = \App\Models\JamBooking::keInput($booking->waktu); @endphp
            <div id="panel-edit-{{ $booking->id }}" class="hidden target:block">
                <div class="panel-overlay"></div>
                <div class="panel-box">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="panel-title">Edit Booking {{ $booking->kode_booking }}</h2>
                        <a href="#" class="panel-close">✕</a>
                    </div>
                    <form action="{{ route('admin.booking.update', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="form-label">Montir</label>
                            <select name="montir_id" class="form-input">
                                <option value="">Belum Ditugaskan</option>
                                @foreach ($montirs as $montir)
                                    <option value="{{ $montir->id }}" {{ $booking->montir_id == $montir->id ? 'selected' : '' }}>{{ $montir->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-5">
                            <div>
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ $booking->tanggal->format('Y-m-d') }}" class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Jam</label>
                                <select name="jam" class="form-input">
                                    {{-- jam lama tetap muncul walau sudah bukan slot aktif --}}
                                    @unless ($jamAktif->contains(fn ($j) => $j->jam_label === $jamSekarang))
                                        <option value="{{ $jamSekarang }}" selected>{{ $jamSekarang }} (jam lama)</option>
                                    @endunless
                                    @foreach ($jamAktif as $jam)
                                        <option value="{{ $jam->jam_label }}" {{ $jamSekarang === $jam->jam_label ? 'selected' : '' }}>{{ $jam->jam_tampil }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-input">
                                @foreach ($statusList as $s)
                                    <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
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

        {{-- Panel tambah booking baru --}}
        <div id="panel-tambah" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">Booking Baru</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>
                <form action="{{ route('admin.booking.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-input">
                            @foreach ($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}">{{ $pelanggan->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plat_nomor" placeholder="N 1234 AB" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Jenis Motor</label>
                            <select name="jenis_motor" class="form-input">
                                @foreach ($jenisMotorList as $j)
                                    <option value="{{ $j }}">{{ $j }}</option>
                                @endforeach
                            </select>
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
                            @foreach ($montirs as $montir)
                                <option value="{{ $montir->id }}">{{ $montir->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Jam</label>
                            <select name="jam" class="form-input">
                                @foreach ($jamAktif as $jam)
                                    <option value="{{ $jam->jam_label }}">{{ $jam->jam_tampil }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <a href="#" class="btn-batal text-center">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

    @endif

@endsection