<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $namaBulan }} {{ $tahun }} - AutoFix</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 9px; color: #0f172a; }
        h1 { font-size: 17px; margin: 0; }
        h2 { font-size: 11px; margin: 16px 0 6px; color: #576898; }
        .muted { color: #64748b; }
        .head { border-bottom: 2px solid #576898; padding-bottom: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        th { background: #576898; color: #fff; text-align: left; padding: 5px; font-size: 8px; text-transform: uppercase; }
        td { padding: 5px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr { page-break-inside: avoid; }
        tr:nth-child(even) td { background: #f8f8f5; }
        .right { text-align: right; }
        .total td { font-weight: bold; background: #eef0f8 !important; }
        .kartu { width: 100%; margin-bottom: 4px; }
        .kartu td { width: 25%; border: 1px solid #e2e8f0; background: #fff !important; padding: 8px; }
        .kartu .nilai { font-size: 13px; font-weight: bold; }
        .kartu .label { color: #64748b; font-size: 8px; }
        .foot { margin-top: 14px; font-size: 8px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    @php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

    <div class="head">
        <h1>Laporan AutoFix, {{ $namaBulan }} {{ $tahun }}</h1>
        <div class="muted">Penjualan sparepart, pelanggan baru, dan booking layanan</div>
    </div>

    {{-- ringkasan --}}
    <table class="kartu">
        <tr>
            @foreach ($stats as $stat)
                <td>
                    <div class="label">{{ $stat['label'] }}</div>
                    <div class="nilai">{{ $stat['value'] }}</div>
                    <div class="muted">{{ $stat['sub'] }}</div>
                </td>
            @endforeach
        </tr>
    </table>

    {{-- rekap tahunan --}}
    <h2>Rekap Bulanan {{ $tahun }}</h2>
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th class="right">Pesanan Dibayar</th>
                <th class="right">Pendapatan Sparepart</th>
                <th class="right">Booking Layanan</th>
                <th class="right">Pelanggan Baru</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekapTahunan as $r)
                <tr>
                    <td>{{ $r->label }}{{ $r->nomor === $bulan ? ' *' : '' }}</td>
                    <td class="right">{{ $r->pesanan }}</td>
                    <td class="right">{{ $rp($r->pendapatan) }}</td>
                    <td class="right">{{ $r->booking }}</td>
                    <td class="right">{{ $r->pelanggan }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td>Total</td>
                <td class="right">{{ $rekapTahunan->sum('pesanan') }}</td>
                <td class="right">{{ $rp($rekapTahunan->sum('pendapatan')) }}</td>
                <td class="right">{{ $rekapTahunan->sum('booking') }}</td>
                <td class="right">{{ $rekapTahunan->sum('pelanggan') }}</td>
            </tr>
        </tbody>
    </table>
    <div class="muted">* bulan laporan. Booking tidak menghitung yang dibatalkan.</div>

    {{-- produk terlaris --}}
    <h2>Produk Terlaris, {{ $namaBulan }}</h2>
    <table>
        <thead><tr><th>Produk</th><th class="right">Terjual</th><th class="right">Omzet</th></tr></thead>
        <tbody>
            @forelse ($produkTerlaris as $p)
                <tr>
                    <td>{{ $p->nama_produk }}</td>
                    <td class="right">{{ $p->terjual }}</td>
                    <td class="right">{{ $rp($p->omzet) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">Belum ada penjualan bulan ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- pelanggan teratas --}}
    <h2>Pelanggan Teratas (Belanja Sparepart), {{ $namaBulan }}</h2>
    <table>
        <thead><tr><th>Pelanggan</th><th class="right">Pesanan</th><th class="right">Total Belanja</th></tr></thead>
        <tbody>
            @forelse ($pelangganTeratas as $p)
                <tr>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td class="right">{{ $p->pesanan }}</td>
                    <td class="right">{{ $rp($p->belanja) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">Belum ada pembelian bulan ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- booking per jenis --}}
    <h2>Booking Layanan per Jenis, {{ $namaBulan }}</h2>
    <table>
        <thead><tr><th>Jenis Layanan</th><th class="right">Total</th><th class="right">Selesai</th><th class="right">Dibatalkan</th></tr></thead>
        <tbody>
            @foreach ($perTipe as $t)
                <tr>
                    <td>{{ $t->label }}</td>
                    <td class="right">{{ $t->total }}</td>
                    <td class="right">{{ $t->selesai }}</td>
                    <td class="right">{{ $t->batal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="muted">
        Status:
        @foreach ($perStatus as $status => $jumlah)
            {{ ucfirst($status) }} {{ $jumlah }}{{ ! $loop->last ? ' · ' : '' }}
        @endforeach
        &middot; Tingkat pembatalan {{ $batalPersen }}%
    </div>

    {{-- rekap montir --}}
    <h2>Rekap per Montir</h2>
    <table>
        <thead><tr><th>Montir</th><th class="right">Total Job</th><th class="right">Selesai</th><th class="right">Dibatalkan</th></tr></thead>
        <tbody>
            @forelse ($rekapMontir as $m)
                <tr>
                    <td>{{ $m->nama }}</td>
                    <td class="right">{{ $m->total }}</td>
                    <td class="right">{{ $m->selesai }}</td>
                    <td class="right">{{ $m->batal }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- daftar booking lengkap --}}
    <h2>Daftar Booking, {{ $namaBulan }} {{ $tahun }}</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Pelanggan</th><th>Motor</th><th>Layanan</th>
                <th>Alamat</th><th>Montir</th><th>Jadwal</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td>{{ $b->kode_booking }}</td>
                    <td>{{ $b->user->name ?? '-' }}</td>
                    <td>{{ $b->jenis_motor }} &middot; {{ $b->plat_nomor }}</td>
                    <td>{{ $tipeLabel[$b->tipe_layanan ?: 'bengkel'] ?? '-' }}</td>
                    <td>{{ ($b->tipe_layanan ?: 'bengkel') === 'bengkel' ? '-' : ($b->alamat_layanan ?: '-') }}</td>
                    <td>{{ $b->montir->nama ?? 'Belum ditugaskan' }}</td>
                    <td>{{ $b->jadwal->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ ucfirst($b->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Tidak ada booking pada bulan ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- pelanggan baru --}}
    <h2>Pelanggan Baru, {{ $namaBulan }} {{ $tahun }}</h2>
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Bergabung</th></tr></thead>
        <tbody>
            @forelse ($pelangganBaruList as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->phone ?? '-' }}</td>
                    <td>{{ $u->created_at->translatedFormat('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada pelanggan baru bulan ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">Dicetak {{ $dicetak->translatedFormat('d F Y, H:i') }} WIB &middot; AutoFix</div>
</body>
</html>