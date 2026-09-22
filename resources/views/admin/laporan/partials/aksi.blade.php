{{-- Tombol Cetak + Export CSV. Butuh: $jenis = 'transaksi' | 'pelanggan' | 'montir' --}}
<button type="button" class="lpr-btn" onclick="window.print()">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
    {{ __('laporan.cetak') }}
</button>

<a href="{{ route('admin.laporan.export', array_merge(['jenis' => $jenis], request()->except('page'))) }}" class="lpr-btn lpr-btn-primary">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
    {{ __('laporan.export_csv') }}
</a>