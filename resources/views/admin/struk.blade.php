@extends('layouts.admin')

@section('title', __('kasir.judul_struk'))

@push('styles')
    @vite('resources/css/admin/struk.css')
@endpush

@section('content')

    <div class="struk-aksi">
        <a href="{{ route('admin.kasir.index') }}" class="btn-kembali">{{ __('kasir.kasir_baru') }}</a>
        <button type="button" onclick="window.print()" class="btn-print">{{ __('kasir.cetak') }}</button>
    </div>

    <div class="struk-kertas">
        <div class="struk-header">
            <p class="struk-nama-bengkel">AutoFix</p>
            <p class="struk-alamat">{{ __('kasir.alamat_bengkel') }}</p>
        </div>

        <div class="struk-info">
            <div class="struk-info-baris">
                <span>{{ __('kasir.no_transaksi') }}</span>
                <span>{{ $transaksiKasir->nomor_transaksi }}</span>
            </div>
            <div class="struk-info-baris">
                <span>{{ __('kasir.tanggal') }}</span>
                <span>{{ $transaksiKasir->created_at->translatedFormat('d M Y, H:i') }}</span>
            </div>
            <div class="struk-info-baris">
                <span>{{ __('kasir.pembeli') }}</span>
                <span>{{ $transaksiKasir->nama_pembeli }}</span>
            </div>
        </div>

        <table class="struk-tabel">
            <thead>
                <tr>
                    <th>{{ __('kasir.item') }}</th>
                    <th class="kolom-kanan">{{ __('kasir.qty') }}</th>
                    <th class="kolom-kanan">{{ __('kasir.subtotal') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksiKasir->detail as $baris)
                    <tr>
                        <td>
                            {{ $baris->nama_sparepart }}
                            <span class="struk-harga-satuan">Rp {{ number_format($baris->harga_satuan, 0, ',', '.') }}</span>
                        </td>
                        <td class="kolom-kanan">{{ $baris->qty }}</td>
                        <td class="kolom-kanan">Rp {{ number_format($baris->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="struk-ringkasan">
            <div class="struk-ringkasan-baris struk-total">
                <span>{{ __('kasir.total') }}</span>
                <span>Rp {{ number_format($transaksiKasir->total, 0, ',', '.') }}</span>
            </div>
            <div class="struk-ringkasan-baris">
                <span>{{ __('kasir.metode_bayar') }}</span>
                <span>{{ $transaksiKasir->metode_bayar === 'tunai' ? __('kasir.tunai') : __('kasir.qris') }}</span>
            </div>
            @if ($transaksiKasir->metode_bayar === 'tunai')
                <div class="struk-ringkasan-baris">
                    <span>{{ __('kasir.uang_dibayar') }}</span>
                    <span>Rp {{ number_format($transaksiKasir->uang_dibayar, 0, ',', '.') }}</span>
                </div>
                <div class="struk-ringkasan-baris">
                    <span>{{ __('kasir.kembalian') }}</span>
                    <span>Rp {{ number_format($transaksiKasir->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <p class="struk-footer">{{ __('kasir.terima_kasih') }}</p>
    </div>

@endsection