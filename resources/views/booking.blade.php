@extends('layouts.app')

@section('title', 'Booking Servis - AutoFix')

@push('styles')
    @vite('resources/css/booking.css')
@endpush

@section('content')

    {{-- heading --}}
    <section class="booking-heading">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="booking-heading-title">{{ __('booking.judul_halaman') }}</h1>
            <p class="booking-heading-subtitle">{{ __('booking.subjudul_halaman') }}</p>
        </div>
    </section>

    {{-- konten booking --}}
    <section class="booking-section">
        <div class="max-w-7xl mx-auto px-6">

            @include('partials.booking-stepper')

            {{-- card pilih tanggal & jam --}}
            <form method="POST" action="{{ route('booking.simpanWaktu') }}" class="booking-card">
                @csrf

                <h2 class="booking-card-title">{{ __('booking.pilih_tanggal_jam') }}</h2>

                {{-- kalender --}}
                <div class="calendar-box">
                    <div class="calendar-nav">
                        <a href="{{ route('booking.index', ['bulan' => $bulanSebelumnya, 'tanggal' => $tanggalTerpilihNilai]) }}"
                            class="calendar-nav-btn" aria-label="{{ __('booking.bulan_sebelumnya') }}">&lsaquo;</a>
                        <span class="calendar-month">{{ $bulanAktif }}</span>
                        <a href="{{ route('booking.index', ['bulan' => $bulanBerikutnya, 'tanggal' => $tanggalTerpilihNilai]) }}"
                            class="calendar-nav-btn" aria-label="{{ __('booking.bulan_berikutnya') }}">&rsaquo;</a>
                    </div>

                    <div class="calendar-grid mb-2">
                        @foreach (['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $hari)
                            <span class="calendar-day-label">{{ $hari }}</span>
                        @endforeach
                    </div>

                    <div class="calendar-grid gap-y-3">
                        @foreach ($tanggalList as $tgl)
                            <a href="{{ route('booking.index', ['bulan' => $bulanParam, 'tanggal' => $tgl['nilai']]) }}"
                                class="calendar-date {{ $tgl['diLuarBulan'] ? 'calendar-date-muted' : '' }} {{ $tgl['aktif'] ? 'calendar-date-active' : '' }}">
                                {{ $tgl['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- waktu --}}
                <div>
                    <input type="hidden" name="tanggal" value="{{ $tanggalTerpilihNilai }}">

                    <p class="waktu-label">{{ __('booking.waktu_tersedia', ['tanggal' => $tanggalTerpilihLabel]) }}</p>
                    <div class="waktu-list">
                        @foreach ($waktuList as $waktu)
                            <label class="waktu-slot {{ $waktu['tersedia'] ? '' : 'waktu-slot-disabled' }}">
                                <input type="radio" name="waktu" value="{{ $waktu['nilai'] }}" class="sr-only"
                                    data-server-disabled="{{ $waktu['tersedia'] ? '0' : '1' }}"
                                    {{ $waktu['aktif'] ? 'checked' : '' }}
                                    {{ $waktu['tersedia'] ? '' : 'disabled' }}>
                                {{ $waktu['label'] }}
                            </label>
                        @endforeach
                    </div>

                    @error('waktu')
                        <p class="montir-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- montir --}}
                <div class="montir-wrap">
                    <p class="waktu-label">{{ __('booking.pilih_montir') }}</p>

                    <div class="montir-list">
                        @foreach ($montirList as $montir)
                            <label class="montir-card {{ $montir['penuh'] ? 'montir-card-penuh' : '' }}">
                                <input type="radio" name="montir_id" value="{{ $montir['id'] }}" class="sr-only"
                                    data-penuh="{{ $montir['penuh'] ? '1' : '0' }}"
                                    {{ $montir['aktif'] ? 'checked' : '' }}
                                    {{ $montir['penuh'] ? 'disabled' : '' }}>

                                <span class="montir-dot"></span>

                                <span class="montir-info">
                                    <span class="montir-nama">{{ $montir['nama'] }}</span>
                                    <span class="montir-status">
                                        {{ $montir['penuh'] ? __('booking.kapasitas_penuh') : __('booking.tersedia') }}
                                    </span>
                                </span>

                                <span class="montir-job">
                                    <strong>{{ $montir['jumlah'] }}</strong> /{{ $montir['maks'] }} {{ __('booking.job') }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error('montir_id')
                        <p class="montir-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- layanan: datang ke bengkel / jemput motor / home service --}}
                <div class="layanan-wrap">
                    <p class="waktu-label">{{ __('booking.pilih_layanan') }}</p>

                    <div class="layanan-list">
                        @foreach ($layananList as $kode)
                            <label class="layanan-card">
                                <input type="radio" name="tipe_layanan" value="{{ $kode }}" class="sr-only"
                                    {{ $tipeLayanan === $kode ? 'checked' : '' }}>
                                <span class="layanan-nama">{{ __('booking.layanan_' . $kode) }}</span>
                                <span class="layanan-desc">{{ __('booking.layanan_' . $kode . '_desc') }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('tipe_layanan')
                        <p class="montir-error">{{ $message }}</p>
                    @enderror

                    <div class="layanan-alamat" id="layanan-alamat" {{ $tipeLayanan === 'bengkel' ? 'hidden' : '' }}>
                        <label for="alamat_layanan" class="form-label">{{ __('booking.alamat_label') }}</label>
                        <textarea id="alamat_layanan" name="alamat_layanan" rows="3" maxlength="500"
                            class="form-input" placeholder="{{ __('booking.alamat_placeholder') }}">{{ $alamatLayanan }}</textarea>
                        <p class="layanan-hint">{{ __('booking.alamat_hint') }}</p>

                        @error('alamat_layanan')
                            <p class="montir-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="btn-lanjut-wrap">
                    <button type="submit" class="btn-lanjut">
                        {{ __('booking.lanjut') }}
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none">
                            <path d="M4 10h12M11 5l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </form>

        </div>
    </section>

    <script>
        (function () {
            // contoh: {"14.00": ["1","3"], "10.30": ["2"]}
            const terpesan = @json($terpesan);
            const waktuInputs = document.querySelectorAll('input[name="waktu"]');
            const montirInputs = document.querySelectorAll('input[name="montir_id"]');
            const tipeInputs = document.querySelectorAll('input[name="tipe_layanan"]');
            const alamatBox = document.getElementById('layanan-alamat');
            const alamatInput = document.getElementById('alamat_layanan');

            function refresh() {
                const montirDipilih = document.querySelector('input[name="montir_id"]:checked');
                const waktuDipilih = document.querySelector('input[name="waktu"]:checked');

                // slot jam: mati kalau dimatikan server, atau montir terpilih sudah terpesan di jam itu
                waktuInputs.forEach(input => {
                    const bentrok = montirDipilih && (terpesan[input.value] || []).includes(montirDipilih.value);
                    const mati = input.dataset.serverDisabled === '1' || !!bentrok;
                    input.disabled = mati;
                    if (mati) input.checked = false;
                    input.closest('label').classList.toggle('waktu-slot-disabled', mati);
                });

                // montir: mati kalau kapasitas penuh atau sudah terpesan di jam terpilih
                montirInputs.forEach(input => {
                    const bentrok = waktuDipilih && (terpesan[waktuDipilih.value] || []).includes(input.value);
                    const mati = input.dataset.penuh === '1' || !!bentrok;
                    input.disabled = mati;
                    if (mati) input.checked = false;
                    input.closest('label').classList.toggle('montir-card-penuh', mati);
                });
            }

            // alamat hanya muncul untuk jemput motor / home service
            function syncLayanan() {
                const t = document.querySelector('input[name="tipe_layanan"]:checked');
                alamatBox.hidden = !(t && t.value !== 'bengkel');
            }

            document.querySelectorAll('input[name="waktu"], input[name="montir_id"]')
                .forEach(i => i.addEventListener('change', refresh));
            tipeInputs.forEach(i => i.addEventListener('change', syncLayanan));

            // bawa montir, layanan, dan alamat saat pindah tanggal/bulan
            document.querySelectorAll('.calendar-date, .calendar-nav-btn').forEach(a => {
                a.addEventListener('click', e => {
                    e.preventDefault();
                    const url = new URL(a.href);

                    const m = document.querySelector('input[name="montir_id"]:checked');
                    if (m) url.searchParams.set('montir_id', m.value);

                    const t = document.querySelector('input[name="tipe_layanan"]:checked');
                    if (t) url.searchParams.set('tipe_layanan', t.value);

                    if (alamatInput && alamatInput.value.trim() !== '') {
                        url.searchParams.set('alamat_layanan', alamatInput.value);
                    }

                    window.location.href = url.toString();
                });
            });

            refresh();
            syncLayanan();
        })();
    </script>

@endsection