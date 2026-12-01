@extends('layouts.admin')

@section('title', __('kategori.judul') . ' - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/produk.css')
@endpush

@section('content')

    @php
        $modeLama = old('_mode');
        $reopen = $errors->any() && $modeLama;
    @endphp

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="admin-title">{{ __('kategori.judul') }}</h1>
            <p class="admin-subtitle">{{ __('kategori.subjudul') }}</p>
        </div>
        <button type="button" id="btnTambah" class="btn-tambah">+ {{ __('kategori.tambah') }}</button>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-lg bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mt-4 rounded-lg bg-red-50 text-red-600 text-sm px-4 py-3">{{ session('error') }}</div>
    @endif

    <div class="admin-toolbar mt-6">
        <form method="GET" action="{{ route('admin.kategori.index') }}" class="flex flex-wrap gap-3 w-full">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('kategori.cari') }}" class="admin-search">

            <select name="status" class="admin-filter">
                <option value="">{{ __('kategori.semua_status') }}</option>
                <option value="aktif" @selected(request('status') === 'aktif')>{{ __('kategori.status_aktif') }}</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>{{ __('kategori.status_nonaktif') }}</option>
            </select>

            <button type="submit" class="btn-tambah">{{ __('kategori.filter') }}</button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.kategori.index') }}" class="self-center text-sm text-slate-500 hover:text-slate-700">{{ __('kategori.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('kategori.nama') }}</th>
                    <th>{{ __('kategori.deskripsi') }}</th>
                    <th>{{ __('kategori.jumlah_produk') }}</th>
                    <th>{{ __('kategori.status') }}</th>
                    <th style="text-align: center">{{ __('kategori.aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td>
                            <a href="{{ route('admin.kategori.show', $kategori) }}" class="admin-price hover:text-[#576898]">
                                {{ $kategori->nama }}
                            </a><br>
                            <span class="text-xs text-slate-400">{{ $kategori->slug }}</span>
                        </td>
                        <td class="text-slate-500">{{ Str::limit($kategori->deskripsi, 60) ?: '-' }}</td>
                        <td>{{ $kategori->produks_count }}</td>
                        <td>
                            @if ($kategori->status === 'aktif')
                                <span class="badge-ada">{{ __('kategori.status_aktif') }}</span>
                            @else
                                <span class="badge-habis">{{ __('kategori.status_nonaktif') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('admin.kategori.show', $kategori) }}" class="btn-icon-edit">
                                    {{ __('kategori.detail') }}
                                </a>

                                <button type="button" class="btn-icon-edit btn-ubah"
                                    data-id="{{ $kategori->id }}"
                                    data-url="{{ route('admin.kategori.update', $kategori) }}"
                                    data-nama="{{ $kategori->nama }}"
                                    data-deskripsi="{{ $kategori->deskripsi }}"
                                    data-status="{{ $kategori->status }}">
                                    {{ __('kategori.edit') }}
                                </button>

                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                      onsubmit="return confirm(@js(__('kategori.konfirmasi_hapus')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-delete">{{ __('kategori.hapus') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-10">{{ __('kategori.kosong') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $kategoris->links() }}
    </div>

    <!-- Panel Tambah / Ubah Kategori (muncul dari kanan) -->
    <div id="panel-kategori" class="hidden">
        <div class="panel-overlay" id="overlayKategori"></div>
        <div class="panel-box">
            <div class="flex items-center justify-between mb-6">
                <h2 class="panel-title" id="panelJudul">{{ __('kategori.tambah') }}</h2>
                <button type="button" class="panel-close" id="btnTutup">✕</button>
            </div>

            <form method="POST" id="formKategori"
                  action="{{ $reopen && $modeLama === 'ubah' ? route('admin.kategori.update', old('_id')) : route('admin.kategori.store') }}">
                @csrf
                <input type="hidden" name="_method" value="PUT" @disabled(! ($reopen && $modeLama === 'ubah'))>
                <input type="hidden" name="_mode" value="{{ $modeLama }}">
                <input type="hidden" name="_id" value="{{ old('_id') }}">

                <div class="mb-5">
                    <label class="form-label">{{ __('kategori.nama') }}</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" maxlength="100" required
                           placeholder="Contoh: Oli Mesin" class="form-input">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">{{ __('kategori.deskripsi') }}</label>
                    <textarea name="deskripsi" rows="3" maxlength="500"
                              placeholder="Deskripsi singkat kategori..." class="form-textarea">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="form-label">{{ __('kategori.status') }}</label>
                    <select name="status" required class="form-input">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>{{ __('kategori.status_aktif') }}</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>{{ __('kategori.status_nonaktif') }}</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="button" class="btn-batal text-center" id="btnBatal">{{ __('kategori.batal') }}</button>
                    <button type="submit" class="btn-simpan">{{ __('kategori.simpan') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    (() => {
        const panel = document.getElementById('panel-kategori');
        const form = document.getElementById('formKategori');
        const el = form.elements;
        const judul = document.getElementById('panelJudul');
        const urlStore = @js(route('admin.kategori.store'));
        const T = { tambah: @js(__('kategori.tambah')), ubah: @js(__('kategori.ubah')) };

        function buka(mode, d = {}) {
            const ubah = mode === 'ubah';
            form.action = ubah ? d.url : urlStore;
            el._method.disabled = !ubah;   // _method=PUT hanya aktif saat ubah
            el._mode.value = mode;
            el._id.value = d.id ?? '';
            el.nama.value = d.nama ?? '';
            el.deskripsi.value = d.deskripsi ?? '';
            el.status.value = d.status ?? 'aktif';
            judul.textContent = ubah ? T.ubah : T.tambah;
            panel.classList.remove('hidden');
            el.nama.focus();
        }

        function tutup() {
            panel.classList.add('hidden');
        }

        document.getElementById('btnTambah').addEventListener('click', () => buka('tambah'));
        document.querySelectorAll('.btn-ubah').forEach(btn =>
            btn.addEventListener('click', () => buka('ubah', btn.dataset)));

        document.getElementById('btnTutup').addEventListener('click', tutup);
        document.getElementById('btnBatal').addEventListener('click', tutup);
        document.getElementById('overlayKategori').addEventListener('click', tutup);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });

        @if ($reopen)
            // validasi gagal: buka panel lagi dengan isian lama + pesan error
            judul.textContent = {{ $modeLama === 'ubah' ? 'T.ubah' : 'T.tambah' }};
            panel.classList.remove('hidden');
        @endif
    })();
</script>
@endpush
@extends('layouts.admin')

@section('title', __('kategori.judul') . ' - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/produk.css')
@endpush

@section('content')

    @php
        $modeLama = old('_mode');
        $reopen = $errors->any() && $modeLama;
    @endphp

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="admin-title">{{ __('kategori.judul') }}</h1>
            <p class="admin-subtitle">{{ __('kategori.subjudul') }}</p>
        </div>
        <button type="button" id="btnTambah" class="btn-tambah">+ {{ __('kategori.tambah') }}</button>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-lg bg-green-50 text-green-700 text-sm px-4 py-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mt-4 rounded-lg bg-red-50 text-red-600 text-sm px-4 py-3">{{ session('error') }}</div>
    @endif

    <div class="admin-toolbar mt-6">
        <form method="GET" action="{{ route('admin.kategori.index') }}" class="flex flex-wrap gap-3 w-full">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('kategori.cari') }}" class="admin-search">

            <select name="status" class="admin-filter">
                <option value="">{{ __('kategori.semua_status') }}</option>
                <option value="aktif" @selected(request('status') === 'aktif')>{{ __('kategori.status_aktif') }}</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>{{ __('kategori.status_nonaktif') }}</option>
            </select>

            <button type="submit" class="btn-tambah">{{ __('kategori.filter') }}</button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.kategori.index') }}" class="self-center text-sm text-slate-500 hover:text-slate-700">{{ __('kategori.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('kategori.nama') }}</th>
                    <th>{{ __('kategori.deskripsi') }}</th>
                    <th>{{ __('kategori.jumlah_produk') }}</th>
                    <th>{{ __('kategori.status') }}</th>
                    <th class="text-right">{{ __('kategori.aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td>
                            <span class="admin-price">{{ $kategori->nama }}</span><br>
                            <span class="text-xs text-slate-400">{{ $kategori->slug }}</span>
                        </td>
                        <td>{{ Str::limit($kategori->deskripsi, 60) ?: '-' }}</td>
                        <td>{{ $kategori->produks_count }}</td>
                        <td>
                            @if ($kategori->status === 'aktif')
                                <span class="badge-ada">{{ __('kategori.status_aktif') }}</span>
                            @else
                                <span class="badge-habis">{{ __('kategori.status_nonaktif') }}</span>
                            @endif
                        </td>
                        <td class="text-right space-x-3">
                            <button type="button" class="btn-icon-edit btn-ubah"
                                data-id="{{ $kategori->id }}"
                                data-url="{{ route('admin.kategori.update', $kategori) }}"
                                data-nama="{{ $kategori->nama }}"
                                data-deskripsi="{{ $kategori->deskripsi }}"
                                data-status="{{ $kategori->status }}">
                                {{ __('kategori.edit') }}
                            </button>

                            <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="inline"
                                  onsubmit="return confirm(@js(__('kategori.konfirmasi_hapus')))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon-delete">{{ __('kategori.hapus') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-10">{{ __('kategori.kosong') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $kategoris->links() }}
    </div>

    <!-- Panel Tambah / Ubah Kategori (muncul dari kanan) -->
    <div id="panel-kategori" class="hidden">
        <div class="panel-overlay" id="overlayKategori"></div>
        <div class="panel-box">
            <div class="flex items-center justify-between mb-6">
                <h2 class="panel-title" id="panelJudul">{{ __('kategori.tambah') }}</h2>
                <button type="button" class="panel-close" id="btnTutup">✕</button>
            </div>

            <form method="POST" id="formKategori"
                  action="{{ $reopen && $modeLama === 'ubah' ? route('admin.kategori.update', old('_id')) : route('admin.kategori.store') }}">
                @csrf
                <input type="hidden" name="_method" value="PUT" @disabled(! ($reopen && $modeLama === 'ubah'))>
                <input type="hidden" name="_mode" value="{{ $modeLama }}">
                <input type="hidden" name="_id" value="{{ old('_id') }}">

                <div class="mb-5">
                    <label class="form-label">{{ __('kategori.nama') }}</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" maxlength="100" required
                           placeholder="Contoh: Oli Mesin" class="form-input">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">{{ __('kategori.deskripsi') }}</label>
                    <textarea name="deskripsi" rows="3" maxlength="500"
                              placeholder="Deskripsi singkat kategori..." class="form-textarea">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="form-label">{{ __('kategori.status') }}</label>
                    <select name="status" required class="form-input">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>{{ __('kategori.status_aktif') }}</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>{{ __('kategori.status_nonaktif') }}</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="button" class="btn-batal text-center" id="btnBatal">{{ __('kategori.batal') }}</button>
                    <button type="submit" class="btn-simpan">{{ __('kategori.simpan') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    (() => {
        const panel = document.getElementById('panel-kategori');
        const form = document.getElementById('formKategori');
        const el = form.elements;
        const judul = document.getElementById('panelJudul');
        const urlStore = @js(route('admin.kategori.store'));
        const T = { tambah: @js(__('kategori.tambah')), ubah: @js(__('kategori.ubah')) };

        function buka(mode, d = {}) {
            const ubah = mode === 'ubah';
            form.action = ubah ? d.url : urlStore;
            el._method.disabled = !ubah;   // _method=PUT hanya aktif saat ubah
            el._mode.value = mode;
            el._id.value = d.id ?? '';
            el.nama.value = d.nama ?? '';
            el.deskripsi.value = d.deskripsi ?? '';
            el.status.value = d.status ?? 'aktif';
            judul.textContent = ubah ? T.ubah : T.tambah;
            panel.classList.remove('hidden');
            el.nama.focus();
        }

        function tutup() {
            panel.classList.add('hidden');
        }

        document.getElementById('btnTambah').addEventListener('click', () => buka('tambah'));
        document.querySelectorAll('.btn-ubah').forEach(btn =>
            btn.addEventListener('click', () => buka('ubah', btn.dataset)));

        document.getElementById('btnTutup').addEventListener('click', tutup);
        document.getElementById('btnBatal').addEventListener('click', tutup);
        document.getElementById('overlayKategori').addEventListener('click', tutup);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutup(); });

        @if ($reopen)
            // validasi gagal: buka panel lagi dengan isian lama + pesan error
            judul.textContent = {{ $modeLama === 'ubah' ? 'T.ubah' : 'T.tambah' }};
            panel.classList.remove('hidden');
        @endif
    })();
</script>
@endpush