<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $judul }} - AutoFix</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 10px; color: #0f172a; }
        h1 { font-size: 18px; margin: 0; }
        .muted { color: #64748b; }
        .head { border-bottom: 2px solid #576898; padding-bottom: 8px; margin-bottom: 12px; }
        .rekap { margin-bottom: 12px; }
        .rekap span { display: inline-block; background: #eef0f8; color: #576898; padding: 4px 10px; border-radius: 4px; margin-right: 6px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #576898; color: #fff; text-align: left; padding: 6px; font-size: 9px; text-transform: uppercase; }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) td { background: #f8f8f5; }
        .foot { margin-top: 14px; font-size: 9px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <div class="head">
        <h1>Laporan {{ $judul }} AutoFix</h1>
        <div class="muted">
            Periode:
            {{ $dari ? \Carbon\Carbon::parse($dari)->translatedFormat('d M Y') : 'Awal' }}
            &ndash;
            {{ $sampai ? \Carbon\Carbon::parse($sampai)->translatedFormat('d M Y') : 'Sekarang' }}
        </div>
    </div>

    <div class="rekap">
        <span>Total Data: {{ $rows->count() }}</span>
        <span>Total Pelanggan: {{ $totalUser }}</span>
        @foreach ($rekap as $status => $jumlah)
            <span>{{ ucfirst($status ?: '-') }}: {{ $jumlah }}</span>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Telepon</th>
                <th>Motor</th>
                <th>{{ $tab === 'booking' ? 'Layanan' : 'Alamat' }}</th>
                <th>Montir</th>
                <th>Jadwal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $b->kode_booking }}</td>
                    <td>{{ $b->user->name ?? '-' }}</td>
                    <td>{{ $b->user->phone ?? '-' }}</td>
                    <td>{{ $b->jenis_motor }} &middot; {{ $b->plat_nomor }}</td>
                    <td>
                        @if ($tab === 'booking')
                            {{ $tipeLabel[$b->tipe_layanan] ?? '-' }}
                        @else
                            {{ $b->alamat_layanan ?: '-' }}
                        @endif
                    </td>
                    <td>{{ $b->montir->nama ?? 'Belum ditugaskan' }}</td>
                    <td>{{ $b->jadwal->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ ucfirst($tab === 'penjemputan' ? ($b->status_jemput ?: 'menunggu') : $b->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;padding:20px;" class="muted">Tidak ada data pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">Dicetak {{ $dicetak->translatedFormat('d F Y, H:i') }} WIB &middot; AutoFix</div>
</body>
</html>