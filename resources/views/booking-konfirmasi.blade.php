@extends('layouts.app')

@section('title', 'Konfirmasi Booking - AutoFix')

@push('styles')
    @vite('resources/css/booking.css')
@endpush

@section('content')

    <section class="booking-heading">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="booking-heading-title">{{ __('booking.judul_halaman') }}</h1>
            <p class="booking-heading-subtitle">{{ __('booking.subjudul_halaman') }}</p>
        </div>
    </section>

    <section class="booking-section">
        <div class="max-w-7xl mx-auto px-6">

            @include('partials.booking-stepper')

            <div class="konfirmasi-wrap">
                <form method="POST" action="{{ route('booking.simpanKonfirmasi') }}" class="booking-card konfirmasi-card">
                    @csrf

                    <h2 class="booking-card-title">{{ __('booking.konfirmasi_judul') }}</h2>

                    @error('montir_id')
                        <p class="montir-error">{{ $message }}</p>
                    @enderror

                    @error('alamat_layanan')
                        <p class="montir-error">{{ $message }}</p>
                    @enderror

                    {{-- jadwal --}}
                    <div class="konfirmasi-group">
                        <div class="konfirmasi-group-head">
                            <h3>{{ __('booking.jadwal') }}</h3>
                            <a href="{{ route('booking.index') }}">{{ __('booking.ubah') }}</a>
                        </div>
                        <dl class="konfirmasi-list">
                            <div><dt>{{ __('booking.tanggal') }}</dt><dd>{{ $tanggalLabel }}</dd></div>
                            <div><dt>{{ __('booking.jam') }}</dt><dd>{{ $waktuLabel }}</dd></div>
                            <div><dt>{{ __('booking.montir') }}</dt><dd>{{ $montir->nama }}</dd></div>
                        </dl>
                    </div>

                    {{-- layanan --}}
                    <div class="konfirmasi-group">
                        <div class="konfirmasi-group-head">
                            <h3>{{ __('booking.layanan_judul') }}</h3>
                            <a href="{{ route('booking.index') }}">{{ __('booking.ubah') }}</a>
                        </div>
                        <dl class="konfirmasi-list">
                            <div><dt>{{ __('booking.layanan_judul') }}</dt><dd>{{ $layananLabel }}</dd></div>
                            @if ($alamatLayanan)
                                <div><dt>{{ __('booking.alamat') }}</dt><dd>{{ $alamatLayanan }}</dd></div>
                            @endif
                        </dl>
                    </div>

                    {{-- kendaraan --}}
                    <div class="konfirmasi-group">
                        <div class="konfirmasi-group-head">
                            <h3>{{ __('booking.kendaraan') }}</h3>
                            <a href="{{ route('booking.kendaraan') }}">{{ __('booking.ubah') }}</a>
                        </div>
                        <dl class="konfirmasi-list">
                            <div><dt>{{ __('booking.plat_nomor') }}</dt><dd>{{ $kendaraan['plat_nomor'] }}</dd></div>
                            <div><dt>{{ __('booking.merek_motor') }}</dt><dd>{{ $kendaraan['jenis_motor'] }}</dd></div>
                            <div>
                                <dt>{{ __('booking.keluhan') }}</dt>
                                <dd>{{ $kendaraan['keluhan'] ?: __('booking.tidak_ada_keluhan') }}</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- akun --}}
                    <div class="konfirmasi-group">
                        <div class="konfirmasi-group-head">
                            <h3>{{ __('booking.data_pemesan') }}</h3>
                        </div>
                        <dl class="konfirmasi-list">
                            <div><dt>{{ __('booking.nama') }}</dt><dd>{{ $user->name }}</dd></div>
                            <div><dt>{{ __('booking.email') }}</dt><dd>{{ $user->email }}</dd></div>
                        </dl>
                    </div>

                    <div class="konfirmasi-actions">
                        <a href="{{ route('booking.kendaraan') }}" class="konfirmasi-back">{{ __('booking.kembali') }}</a>
                        <button type="submit" class="btn-lanjut">
                            {{ __('booking.konfirmasi_booking') }}
                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none">
                                <path d="M5 10.5l3 3 7-7" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>

@endsection