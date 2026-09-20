@extends('layouts.app')

@section('title', 'Daftar - AutoFix')

@push('styles')
    @vite('resources/css/register.css')
@endpush

@section('content')

    <section class="register-section">
        <div class="register-card">

            <h1 class="register-title">{{ __('register.judul') }}</h1>
            <p class="register-subtitle">{{ __('register.subjudul') }}</p>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                @if ($errors->any())
                    <div class="error-box">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-5">
                    <label for="nama" class="form-label">{{ __('register.label_nama') }}</label>
                    <input type="text" id="nama" name="nama"
                        class="form-input"
                        placeholder="{{ __('register.placeholder_nama') }}">
                </div>

                <div class="mb-5">
                    <label for="email" class="form-label">{{ __('register.label_email') }}</label>
                    <input type="email" id="email" name="email"
                        class="form-input"
                        placeholder="nama@email.com">
                </div>

                <div class="mb-5">
                    <label for="no" class="form-label">{{ __('register.label_telepon') }}</label>
                    <input type="tel" id="no" name="no"
                        class="form-input"
                        placeholder="0812xxxxxxxx">
                </div>

                <div class="mb-6">
                    <label for="password" class="form-label">{{ __('register.label_password') }}</label>
                    <input type="password" id="password" name="password"
                        class="form-input"
                        placeholder="••••••••">
                </div>

                <div class="mb-6">
                    <label for="konfirmPw" class="form-label">{{ __('register.label_konfirmasi_password') }}</label>
                    <input type="password" id="konfirmPw" name="password_confirmation"
                        class="form-input"
                        placeholder="••••••••">
                </div>

                <div class="mb-6 flex items-start gap-2">
                    <input type="checkbox" id="agree" name="agree" class="checkbox-input">
                    <label for="agree" class="checkbox-label">
                        {{ __('register.setuju_syarat') }}
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    {{ __('register.btn_daftar') }}
                </button>
            </form>

            <p class="text-center text-sm text-slate-500 mt-6">
                {{ __('register.sudah_punya_akun') }} <a href="{{ route('login') }}" class="link-primary">{{ __('register.link_masuk') }}</a>
            </p>

        </div>
    </section>

@endsection