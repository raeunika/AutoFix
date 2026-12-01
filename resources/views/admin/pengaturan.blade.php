@extends('layouts.admin')

@section('title', __('pengaturan.judul_halaman'))

@push('styles')
    @vite('resources/css/admin/pengaturan.css')
@endpush

@section('content')

    <p class="admin-breadcrumb">Admin / <span>{{ __('pengaturan.breadcrumb') }}</span></p>
    <h1 class="admin-title">{{ __('pengaturan.judul') }}</h1>
    <p class="admin-subtitle">{{ __('pengaturan.subjudul') }}</p>

    @if (session('sukses'))
        <div class="alert-sukses">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="pengaturan-grid">
            <div class="pengaturan-kolom">
                <section class="kartu">
                    <h2 class="kartu-judul">{{ __('pengaturan.profil_bengkel') }}</h2>

                    <div class="profil-atas">
                        <label class="logo-box">
                            <input type="file" name="logo" accept="image/png,image/jpeg"
                                onchange="previewGambar(this, 'previewLogo', '.logo-box-text')">
                            <img id="previewLogo"
                                src="{{ $pengaturan->logo ? asset('storage/' . $pengaturan->logo) : asset('images/Logo-cropped.png') }}"
                                class="logo-box-img" alt="Logo"
                                style="width:100%;height:80px;object-fit:contain;">
                            <span class="logo-box-text">{{ __('pengaturan.ganti_logo') }}</span>
                        </label>

                        <div class="profil-atas-field">
                            <div class="form-group">
                                <label class="form-label">{{ __('pengaturan.nama_bengkel') }}</label>
                                <input type="text" name="nama_bengkel" value="{{ old('nama_bengkel', $pengaturan->nama_bengkel) }}" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ __('pengaturan.telepon') }}</label>
                                <input type="text" name="telepon" value="{{ old('telepon', $pengaturan->telepon) }}" class="form-input">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.alamat') }}</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $pengaturan->alamat) }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.email_bengkel') }}</label>
                        <input type="email" name="email_bengkel" value="{{ old('email_bengkel', $pengaturan->email_bengkel) }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.deskripsi') }}</label>
                        <input type="text" name="deskripsi" value="{{ old('deskripsi', $pengaturan->deskripsi) }}" class="form-input">
                    </div>
                </section>

                <section class="kartu">
                    <h2 class="kartu-judul">{{ __('pengaturan.jam_operasional') }}</h2>

                    <table class="jam-table">
                        <thead>
                            <tr>
                                <th>{{ __('pengaturan.hari_label') }}</th>
                                <th>{{ __('pengaturan.jam_buka') }}</th>
                                <th>{{ __('pengaturan.jam_tutup') }}</th>
                                <th class="kolom-kanan">{{ __('pengaturan.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jamOperasional as $hari => $jam)
                                <tr>
                                    <td class="jam-hari">{{ __('pengaturan.hari.' . $hari) }}</td>
                                    <td>
                                        <input type="time" name="jam[{{ $hari }}][jam_buka]"
                                            value="{{ old("jam.$hari.jam_buka", $jam['jam_buka']) }}" class="jam-input">
                                    </td>
                                    <td>
                                        <input type="time" name="jam[{{ $hari }}][jam_tutup]"
                                            value="{{ old("jam.$hari.jam_tutup", $jam['jam_tutup']) }}" class="jam-input">
                                    </td>
                                    <td class="kolom-kanan">
                                        <label class="status-toggle">
                                            <input type="checkbox" name="jam[{{ $hari }}][buka]" value="1"
                                                @checked(session()->hasOldInput() ? old("jam.$hari.buka") : $jam['buka'])>
                                            <span class="status-buka">{{ __('pengaturan.buka') }}</span>
                                            <span class="status-libur">{{ __('pengaturan.libur') }}</span>
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
            </div>

            <div class="pengaturan-kolom">
                <section class="kartu">
                    <h2 class="kartu-judul">{{ __('pengaturan.akun_admin') }}</h2>

                    {{-- Foto profil admin --}}
                    <div class="form-group" style="display:flex;align-items:center;gap:16px;">
                        @if ($admin->foto)
                            <img id="previewFoto" src="{{ asset('storage/' . $admin->foto) }}"
                                style="width:72px;height:72px;border-radius:50%;object-fit:cover;" alt="Foto admin">
                        @else
                            <img id="previewFoto" src="" alt="Foto admin"
                                style="display:none;width:72px;height:72px;border-radius:50%;object-fit:cover;">
                            <div id="inisialFoto"
                                style="width:72px;height:72px;border-radius:50%;background:#e2e7f0;color:#576898;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:600;">
                                {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                        <label class="form-label" style="cursor:pointer;margin:0;">
                            <span id="teksFoto">Ganti Foto</span>
                            <input type="file" name="foto" accept="image/png,image/jpeg" style="display:none"
                                onchange="previewFotoAdmin(this)">
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.nama_admin') }}</label>
                        <input type="text" name="nama_admin" value="{{ old('nama_admin', $admin->name) }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.email_admin') }}</label>
                        <input type="email" name="email_admin" value="{{ old('email_admin', $admin->email) }}" class="form-input">
                    </div>

                    <hr class="kartu-pemisah">

                    <h3 class="kartu-subjudul">{{ __('pengaturan.ubah_kata_sandi') }}</h3>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.kata_sandi_lama') }}</label>
                        <input type="password" name="password_lama" autocomplete="current-password" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.kata_sandi_baru') }}</label>
                        <input type="password" name="password_baru" autocomplete="new-password"
                            placeholder="{{ __('pengaturan.placeholder_baru') }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('pengaturan.konfirmasi_kata_sandi') }}</label>
                        <input type="password" name="password_baru_confirmation" autocomplete="new-password"
                            placeholder="{{ __('pengaturan.placeholder_ulangi') }}" class="form-input">
                    </div>
                </section>

                <section class="kartu">
                    <h2 class="kartu-judul">{{ __('pengaturan.sistem_integrasi') }}</h2>

                    @foreach (['notif_email_booking', 'notif_whatsapp', 'auto_confirm_antrean', 'mode_maintenance'] as $kunci)
                        <div class="toggle-row">
                            <div>
                                <p class="toggle-judul">{{ __("pengaturan.toggle.$kunci.judul") }}</p>
                                <p class="toggle-deskripsi">{{ __("pengaturan.toggle.$kunci.deskripsi") }}</p>
                            </div>
                            <label class="toggle">
                                <input type="checkbox" name="{{ $kunci }}" value="1"
                                    @checked(session()->hasOldInput() ? old($kunci) : $pengaturan->$kunci)>
                                <span class="toggle-track"></span>
                            </label>
                        </div>
                    @endforeach
                </section>

                <div class="aksi-simpan">
                    <button type="submit" class="btn-simpan-besar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        {{ __('pengaturan.simpan_perubahan') }}
                    </button>
                </div>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
<script>
    // Preview logo bengkel
    function previewGambar(input, imgId, teksSelector) {
        if (!input.files || !input.files[0]) return;
        document.getElementById(imgId).src = URL.createObjectURL(input.files[0]);
        if (teksSelector) {
            input.parentElement.querySelector(teksSelector).textContent = '✓ ' + input.files[0].name;
        }
    }

    // Preview foto admin
    function previewFotoAdmin(input) {
        if (!input.files || !input.files[0]) return;
        const img = document.getElementById('previewFoto');
        const inisial = document.getElementById('inisialFoto');
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = 'block';
        if (inisial) inisial.style.display = 'none';
        document.getElementById('teksFoto').textContent = '✓ ' + input.files[0].name;
    }

    // Nonaktifkan input jam kalau hari berstatus Libur
    document.querySelectorAll('.jam-table tbody tr').forEach(row => {
        const cek = row.querySelector('input[type=checkbox]');
        const jam = row.querySelectorAll('input[type=time]');
        const atur = () => jam.forEach(i => {
            i.disabled = !cek.checked;
            i.style.opacity = cek.checked ? 1 : .4;
        });
        cek.addEventListener('change', atur);
        atur();
    });
</script>
@endpush