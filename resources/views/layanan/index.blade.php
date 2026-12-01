@extends('layouts.app')

@section('title', 'Layanan - AutoFix')

@push('styles')
    @vite('resources/css/home.css')
@endpush

@section('content')

    <section class="layanan-section">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <p class="section-label">{{ __('home.layanan_label') }}</p>
                <h2 class="section-title">{{ __('home.layanan_title') }}</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.servis_rutin_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.servis_rutin_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.ganti_oli_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.ganti_oli_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.tune_up_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.tune_up_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.ganti_ban_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.ganti_ban_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.overhaul_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.overhaul_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
                <div class="layanan-card">
                    <div class="layanan-icon"></div>
                    <h3 class="layanan-card-title">{{ __('home.penjemputan_title') }}</h3>
                    <p class="layanan-card-text">{{ __('home.penjemputan_text') }}</p>
                    <a href="#" class="btn-outline mt-4 inline-block">{{ __('home.btn_booking') }}</a>
                </div>
            </div>
        </div>
    </section>

@endsection