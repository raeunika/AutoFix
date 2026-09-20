@extends('layouts.app')

@section('title', 'Masuk - AutoFix')

@push('styles')
    @vite('resources/css/login.css')
@endpush

@section('content')

<section class="login-section">
    <div class="login-card">

        <h1 class="login-title">{{ __('login.judul') }}</h1>
        <p class="login-subtitle">{{ __('login.subjudul') }}</p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-5">
                <label for="email" class="form-label">{{ __('login.label_email') }}</label>
                <input type="email" id="email" name="email"
                    class="form-input"
                    placeholder="nama@email.com">
            </div>

            <div class="mb-6">
                <label for="password" class="form-label">{{ __('login.label_password') }}</label>
                <input type="password" id="password" name="password"
                    class="form-input"
                    placeholder="••••••••">
            </div>

            <button type="submit" class="btn-submit">
                {{ __('login.btn_masuk') }}
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            {{ __('login.belum_punya_akun') }} <a href="{{ route('register') }}" class="link-primary">{{ __('login.link_daftar') }}</a>
        </p>

    </div>
</section>

@endsection