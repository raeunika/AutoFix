@extends('layouts.app')

@section('title', 'Edit Profil - AutoFix')

@push('styles')
    @vite('resources/css/edit.css')
@endpush

@section('content')

@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->nama ?? '')))
        ->filter()
        ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<section class="profil-section">

    <p class="breadcrumb">
        <a href="{{ route('profil.index') }}">Profil Saya</a> / {{ __('edit.judul') }}
    </p>
    <h1 class="page-title">{{ __('edit.judul') }}</h1>
    <p class="page-subtitle">{{ __('edit.subjudul') }}</p>

    {{-- Form 1: Foto Profil --}}
    <div class="profil-card">
        <h2 class="card-title">{{ __('edit.section_foto') }}</h2>
        <p class="card-desc">{{ __('edit.desc_foto') }}</p>

        <form method="POST" action="{{ route('profil.foto') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="photo-row">
                @if($user->foto_url)
                    <img class="avatar" src="{{ $user->foto_url }}" alt="Foto profil {{ $user->nama }}">
                @else
                    <div class="avatar avatar-initial" aria-label="Foto profil {{ $user->nama }}">
                        {{ $initials ?: '?' }}
                    </div>
                @endif

                <div class="photo-actions">
                    <div class="photo-buttons">
                        <label for="foto" class="btn-outline">{{ __('edit.btn_ganti_foto') }}</label>
                        <input type="file" id="foto" name="foto" class="hidden" accept="image/*" onchange="this.form.submit()">

                        @if($user->foto_url)
                            <button type="submit" formaction="{{ route('profil.foto.hapus') }}" class="btn-outline btn-danger-outline">
                                {{ __('edit-profil.btn_hapus_foto') }}
                            </button>
                        @endif
                    </div>
                    <p class="hint">{{ __('edit.hint_foto') }}</p>
                    @error('foto')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </form>
    </div>

    {{-- Form 2: Informasi Pribadi --}}
    <div class="profil-card">
        <h2 class="card-title">{{ __('edit.section_pribadi') }}</h2>
        <p class="card-desc">{{ __('edit.desc_pribadi') }}</p>

        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="nama" class="form-label">{{ __('edit.label_nama') }}</label>
                    <input type="text" id="nama" name="nama" class="form-input" value="{{ old('nama', $user->nama) }}">
                    @error('nama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="email" class="form-label">{{ __('edit.label_email') }}</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="telepon" class="form-label">{{ __('edit.label_telepon') }}</label>
                    <input type="tel" id="telepon" name="telepon" class="form-input" value="{{ old('telepon', $user->telepon) }}">
                    @error('telepon') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="lahir" class="form-label">{{ __('edit.label_lahir') }}</label>
                    <input type="date" id="lahir" name="tanggal_lahir" class="form-input" value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}">
                    @error('tanggal_lahir') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field field-full">
                    <label for="alamat" class="form-label">{{ __('edit.label_alamat') }}</label>
                    <textarea id="alamat" name="alamat" class="form-input form-textarea">{{ old('alamat', $user->alamat) }}</textarea>
                    @error('alamat') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="actions-row">
                <a href="{{ route('profil.index') }}" class="btn-secondary">{{ __('edit.btn_batal') }}</a>
                <button type="submit" class="btn-submit">{{ __('edit.btn_simpan') }}</button>
            </div>
        </form>
    </div>

    {{-- Form 3: Ubah Kata Sandi --}}
    <div class="profil-card">
        <h2 class="card-title">{{ __('edit.section_password') }}</h2>
        <p class="card-desc">{{ __('edit.desc_password') }}</p>

        <form method="POST" action="{{ route('profil.password') }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="pass_lama" class="form-label">{{ __('edit.label_pass_lama') }}</label>
                    <input type="password" id="pass_lama" name="password_lama" class="form-input" placeholder="{{ __('edit.placeholder_pass_lama') }}">
                    @error('password_lama') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field"></div>
                <div class="field">
                    <label for="pass_baru" class="form-label">{{ __('edit.label_pass_baru') }}</label>
                    <input type="password" id="pass_baru" name="password" class="form-input" placeholder="{{ __('edit.placeholder_pass_baru') }}">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="pass_konfirmasi" class="form-label">{{ __('edit.label_pass_konfirmasi') }}</label>
                    <input type="password" id="pass_konfirmasi" name="password_confirmation" class="form-input" placeholder="{{ __('edit.placeholder_pass_konfirmasi') }}">
                </div>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn-submit">{{ __('edit.btn_perbarui_sandi') }}</button>
            </div>
        </form>
    </div>

    {{-- Zona Berbahaya (belum ada route hapus akun, jadi tombolnya masih statis) --}}
    <div class="profil-card danger-zone">
        <h2 class="card-title text-danger">{{ __('edit.section_bahaya') }}</h2>
        <div class="danger-row">
            <p class="danger-desc">{{ __('edit.desc_bahaya') }}</p>
            <button type="button" class="btn-danger">{{ __('edit.btn_hapus_akun') }}</button>
        </div>
    </div>

</section>

@endsection