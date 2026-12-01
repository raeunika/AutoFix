@extends('layouts.app')

@section('title', 'Data Kendaraan - AutoFix')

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

            <form method="POST" action="{{ route('booking.simpanKendaraan') }}" class="kendaraan-card">
                @csrf

                <h2 class="booking-card-title">{{ __('booking.data_kendaraan') }}</h2>

                <div class="form-group">
                    <label for="plat_nomor" class="form-label">{{ __('booking.plat_nomor') }}</label>
                    <input type="text" id="plat_nomor" name="plat_nomor"
                        value="{{ old('plat_nomor', $kendaraan['plat_nomor'] ?? '') }}"
                        placeholder="{{ __('booking.plat_nomor_placeholder') }}"
                        class="form-input form-input-plat">
                    @error('plat_nomor')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_motor" class="form-label">{{ __('booking.merek_motor') }}</label>
                    <input type="text" id="jenis_motor" name="jenis_motor" maxlength="50"
                        value="{{ old('jenis_motor', $kendaraan['jenis_motor'] ?? '') }}"
                        placeholder="{{ __('booking.merek_motor_placeholder') }}"
                        class="form-input">
                    @error('jenis_motor')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keluhan" class="form-label">
                        {{ __('booking.keluhan') }}
                        <span class="form-hint">({{ __('booking.opsional') }})</span>
                    </label>
                    <textarea id="keluhan" name="keluhan" rows="4"
                        placeholder="{{ __('booking.keluhan_placeholder') }}"
                        class="form-input">{{ old('keluhan', $kendaraan['keluhan'] ?? '') }}</textarea>
                    @error('keluhan')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="kendaraan-actions">
                    <a href="{{ route('booking.index') }}" class="btn-kembali">{{ __('booking.kembali') }}</a>
                    <button type="submit" class="btn-lanjut">
                        {{ __('booking.lanjut') }}
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none">
                            <path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </form>

        </div>
    </section>

@endsection