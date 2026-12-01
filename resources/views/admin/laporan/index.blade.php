@extends('layouts.admin')

@section('title', 'Laporan - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/laporan-bulanan.css')
@endpush

@section('content')

    @php
        // format rupiah: 1500000 -> "Rp 1.500.000"
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

        // tinggi maksimal batang grafik (px)
        $tinggiMaks = 140;
    @endphp

    {{-- ===== Header + filter bulan/tahun + tombol PDF ===== --}}
    <div class="lap-head">
        <div>
            <p class="lap-breadcrumb">Admin / <span>Laporan</span></p>
            <h1 class="lap-title">Laporan {{ $namaBulan }} {{ $tahun }}</h1>
            <p class="lap-subtitle">Penjualan sparepart, pelanggan baru, dan booking layanan</p>
        </div>

        <div class="lap-actions">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="lap-filter">
                <select name="bulan" class="lap-select" aria-label="Bulan" onchange="this.form.submit()">
                    @foreach ($daftarBulan as $nomor => $nama)
                        <option value="{{ $nomor }}" @selected($bulan === $nomor)>{{ $nama }}</option>
                    @endforeach
                </select>
                <select name="tahun" class="lap-select" aria-label="Tahun" onchange="this.form.submit()">
                    @foreach ($daftarTahun as $th)
                        <option value="{{ $th }}" @selected($tahun === $th)>{{ $th }}</option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('admin.laporan.export', ['tahun' => $tahun, 'bulan' => $bulan]) }}" class="lap-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Unduh PDF
            </a>
        </div>
    </div>

    {{-- ===== Kartu ringkasan bulan terpilih ===== --}}
    <div class="lap-stat-grid">
        @foreach ($stats as $stat)
            <div class="lap-stat-card">
                <span class="lap-stat-label">{{ $stat['label'] }}</span>
                <div class="lap-stat-value">{{ $stat['value'] }}</div>
                <div class="lap-stat-sub">{{ $stat['sub'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- ===== Pendapatan sparepart per bulan (setahun) ===== --}}
    <div class="lap-card">
        <div class="lap-card-head">
            <h2 class="lap-card-title">Pendapatan Sparepart per Bulan, {{ $tahun }}</h2>
            <span class="lap-note">Satuan grafik: juta rupiah</span>
        </div>

        <div class="lap-chart">
            @foreach ($rekapTahunan as $r)
                @php
                    $tinggi = $maxPendapatan > 0
                        ? max(2, (int) round($r->pendapatan / $maxPendapatan * $tinggiMaks))
                        : 2;
                @endphp
                <div class="lap-bar-col">
                    <span class="lap-bar-val">{{ $r->pendapatan > 0 ? round($r->pendapatan / 1000000, 1) : 0 }}</span>
                    <div class="lap-bar {{ $r->nomor === $bulan ? 'lap-bar--aktif' : '' }}" style="height: {{ $tinggi }}px"></div>
                    <span class="lap-bar-label">{{ $r->singkat }}</span>
                </div>
            @endforeach
        </div>

        <div class="lap-table-scroll">
            <table class="lap-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th class="lap-right">Pesanan Dibayar</th>
                        <th class="lap-right">Pendapatan</th>
                        <th class="lap-right">Booking Layanan</th>
                        <th class="lap-right">Pelanggan Baru</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekapTahunan as $r)
                        <tr class="{{ $r->nomor === $bulan ? 'lap-row--aktif' : '' }}">
                            <td>{{ $r->label }}</td>
                            <td class="lap-right">{{ number_format($r->pesanan, 0, ',', '.') }}</td>
                            <td class="lap-right">{{ $rp($r->pendapatan) }}</td>
                            <td class="lap-right">{{ number_format($r->booking, 0, ',', '.') }}</td>
                            <td class="lap-right">{{ number_format($r->pelanggan, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total {{ $tahun }}</td>
                        <td class="lap-right">{{ number_format($rekapTahunan->sum('pesanan'), 0, ',', '.') }}</td>
                        <td class="lap-right">{{ $rp($rekapTahunan->sum('pendapatan')) }}</td>
                        <td class="lap-right">{{ number_format($rekapTahunan->sum('booking'), 0, ',', '.') }}</td>
                        <td class="lap-right">{{ number_format($rekapTahunan->sum('pelanggan'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <p class="lap-note lap-note--pad">Kolom booking tidak menghitung booking yang dibatalkan.</p>
    </div>

    {{-- ===== Produk terlaris & pelanggan teratas ===== --}}
    <div class="lap-grid-2">
        <div class="lap-card">
            <div class="lap-card-head"><h2 class="lap-card-title">Produk Terlaris, {{ $namaBulan }}</h2></div>
            <div class="lap-table-scroll">
                <table class="lap-table">
                    <thead>
                        <tr><th>Produk</th><th class="lap-right">Terjual</th><th class="lap-right">Omzet</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($produkTerlaris as $p)
                            <tr>
                                <td>{{ $p->nama_produk }}</td>
                                <td class="lap-right">{{ number_format($p->terjual, 0, ',', '.') }}</td>
                                <td class="lap-right">{{ $rp($p->omzet) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="lap-empty">Belum ada penjualan bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lap-card">
            <div class="lap-card-head"><h2 class="lap-card-title">Pelanggan Teratas (Belanja Sparepart)</h2></div>
            <div class="lap-table-scroll">
                <table class="lap-table">
                    <thead>
                        <tr><th>Pelanggan</th><th class="lap-right">Pesanan</th><th class="lap-right">Total Belanja</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($pelangganTeratas as $p)
                            <tr>
                                <td>{{ $p->user->name ?? '-' }}</td>
                                <td class="lap-right">{{ number_format($p->pesanan, 0, ',', '.') }}</td>
                                <td class="lap-right">{{ $rp($p->belanja) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="lap-empty">Belum ada pembelian bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== Booking layanan ===== --}}
    <div class="lap-card">
        <div class="lap-card-head">
            <h2 class="lap-card-title">Booking Layanan, {{ $namaBulan }} {{ $tahun }}</h2>
            <span class="lap-note">Tingkat pembatalan: {{ $batalPersen }}%</span>
        </div>

        {{-- per jenis layanan --}}
        <div class="lap-tipe-grid">
            @foreach ($perTipe as $t)
                <div class="lap-tipe-card">
                    <span class="lap-tipe-label">{{ $t->label }}</span>
                    <span class="lap-tipe-value">{{ $t->total }}</span>
                    <span class="lap-tipe-sub">{{ $t->selesai }} selesai · {{ $t->batal }} dibatalkan</span>
                </div>
            @endforeach
        </div>

        {{-- per status --}}
        <div class="lap-chips">
            @foreach ($perStatus as $status => $jumlah)
                <span class="lap-badge lap-badge--{{ $status }}">{{ ucfirst($status) }}: {{ $jumlah }}</span>
            @endforeach
        </div>

        {{-- daftar booking (10 teratas; PDF memuat semuanya) --}}
        <div class="lap-table-scroll">
            <table class="lap-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>Layanan</th>
                        <th>Montir</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings->take(10) as $b)
                        <tr>
                            <td class="lap-strong">{{ $b->kode_booking }}</td>
                            <td>{{ $b->user->name ?? '-' }}</td>
                            <td>{{ $b->jenis_motor }} <span class="lap-muted">· {{ $b->plat_nomor }}</span></td>
                            <td>{{ $tipeLabel[$b->tipe_layanan ?: 'bengkel'] ?? '-' }}</td>
                            <td>{{ $b->montir->nama ?? 'Belum ditugaskan' }}</td>
                            <td class="lap-muted">{{ $b->jadwal->translatedFormat('d M Y, H:i') }}</td>
                            <td><span class="lap-badge lap-badge--{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="lap-empty">Tidak ada booking pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bookings->count() > 10)
            <p class="lap-note lap-note--pad">Menampilkan 10 dari {{ $bookings->count() }} booking. Unduh PDF untuk daftar lengkap.</p>
        @endif
    </div>

    {{-- ===== Rekap montir & pelanggan baru ===== --}}
    <div class="lap-grid-2">
        <div class="lap-card">
            <div class="lap-card-head"><h2 class="lap-card-title">Rekap per Montir</h2></div>
            <div class="lap-table-scroll">
                <table class="lap-table">
                    <thead>
                        <tr><th>Montir</th><th class="lap-right">Total Job</th><th class="lap-right">Selesai</th><th class="lap-right">Batal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapMontir as $m)
                            <tr>
                                <td>{{ $m->nama }}</td>
                                <td class="lap-right">{{ $m->total }}</td>
                                <td class="lap-right">{{ $m->selesai }}</td>
                                <td class="lap-right">{{ $m->batal }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="lap-empty">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lap-card">
            <div class="lap-card-head"><h2 class="lap-card-title">Pelanggan Baru, {{ $namaBulan }}</h2></div>
            <div class="lap-table-scroll">
                <table class="lap-table">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Bergabung</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($pelangganBaruList->take(10) as $u)
                            <tr>
                                <td>{{ $u->name }}</td>
                                <td class="lap-muted">{{ $u->email }}</td>
                                <td class="lap-muted">{{ $u->created_at->translatedFormat('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="lap-empty">Belum ada pelanggan baru bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($pelangganBaruList->count() > 10)
                <p class="lap-note lap-note--pad">Menampilkan 10 dari {{ $pelangganBaruList->count() }} pelanggan. Unduh PDF untuk daftar lengkap.</p>
            @endif
        </div>
    </div>

@endsection