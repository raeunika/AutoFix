@extends('layouts.app')

@section('title', 'Booking Berhasil - AutoFix')

@push('styles')
    @vite('resources/css/booking.css')
@endpush

@section('content')

    <section class="booking-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="konfirmasi-wrap">
                <div class="sukses-card">

                    <div class="sukses-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M6 12.5l4 4 8-9" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <h2 class="sukses-title">{{ __('booking.sukses_judul') }}</h2>
                    <p class="sukses-desc">{{ __('booking.sukses_catatan') }}</p>

                    <dl class="konfirmasi-list sukses-list">
                        <div>
                            <dt>{{ __('booking.kode_booking') }}</dt>
                            <dd>{{ $booking->kode_booking }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('booking.tanggal') }}</dt>
                            <dd>{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('booking.jam') }}</dt>
                            <dd>{{ $booking->jadwal->format('h:i A') }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('booking.montir') }}</dt>
                            <dd>{{ $booking->montir->nama ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('booking.layanan_judul') }}</dt>
                            <dd>{{ $booking->layanan_nama }}</dd>
                        </div>
                        @if ($booking->alamat_layanan)
                            <div>
                                <dt>{{ __('booking.alamat') }}</dt>
                                <dd>{{ $booking->alamat_layanan }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt>{{ __('booking.kendaraan') }}</dt>
                            <dd>{{ $booking->jenis_motor }} &bull; {{ $booking->plat_nomor }}</dd>
                        </div>
                    </dl>

                    <div class="sukses-actions">
                        <a href="{{ route('home') }}" class="sukses-link">{{ __('booking.ke_beranda') }}</a>
                        <a href="{{ route('booking.index') }}" class="btn-lanjut">{{ __('booking.booking_lagi') }}</a>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection