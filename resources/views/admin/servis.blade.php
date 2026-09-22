@extends('layouts.admin')

@section('title', __('servis.judul_halaman'))

@push('styles')
    @vite('resources/css/admin/servis.css')
@endpush

@section('content')

    <div class="servis-header">
        <div>
            <p class="admin-breadcrumb">Admin / <span>{{ __('servis.breadcrumb') }}</span></p>
            <h1 class="admin-title">{{ __('servis.judul') }}</h1>
            <p class="admin-subtitle">{{ __('servis.subjudul') }}</p>
        </div>
        <button type="button" class="btn-tambah" onclick="bukaModalTambah()">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            {{ __('servis.tambah_servis') }}
        </button>
    </div>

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

    <form action="{{ route('admin.servis.index') }}" method="GET" class="servis-filter">
        <div class="cari-box">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="{{ __('servis.cari_placeholder') }}" class="cari-input">
        </div>

        <label class="kategori-box">
            <span>{{ __('servis.kategori') }}:</span>
            <select name="kategori" onchange="this.form.submit()" class="kategori-select">
                <option value="">{{ __('servis.semua') }}</option>
                @foreach ($kategoriList as $kategori)
                    <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
        </label>
    </form>

    <section class="kartu">
        <div class="tabel-scroll">
            <table class="servis-table">
                <thead>
                    <tr>
                        <th>{{ __('servis.nama_servis') }}</th>
                        <th>{{ __('servis.kategori') }}</th>
                        <th>{{ __('servis.deskripsi') }}</th>
                        <th>{{ __('servis.estimasi_waktu') }}</th>
                        <th>{{ __('servis.biaya_jasa') }}</th>
                        <th>{{ __('servis.status') }}</th>
                        <th class="kolom-kanan">{{ __('servis.aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servis as $item)
                        <tr>
                            <td class="servis-nama">{{ $item->nama }}</td>
                            <td class="servis-kategori">{{ $item->kategori }}</td>
                            <td class="servis-deskripsi" title="{{ $item->deskripsi }}">{{ $item->deskripsi }}</td>
                            <td>{{ $item->estimasi_label }}</td>
                            <td class="servis-biaya">Rp {{ number_format($item->biaya_jasa, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $item->aktif ? 'badge-aktif' : 'badge-nonaktif' }}">
                                    {{ $item->aktif ? __('servis.aktif') : __('servis.nonaktif') }}
                                </span>
                            </td>
                            <td class="kolom-kanan">
                                <div class="aksi-group">
                                    <button type="button"
                                        class="btn-aksi btn-aksi-edit"
                                        title="{{ __('servis.edit') }}"
                                        data-url="{{ route('admin.servis.update', $item) }}"
                                        data-nama="{{ $item->nama }}"
                                        data-kategori="{{ $item->kategori }}"
                                        data-deskripsi="{{ $item->deskripsi }}"
                                        data-estimasi="{{ $item->estimasi_menit }}"
                                        data-biaya="{{ $item->biaya_jasa }}"
                                        data-aktif="{{ $item->aktif ? 1 : 0 }}"
                                        onclick="bukaModalEdit(this)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </button>

                                    <form action="{{ route('admin.servis.destroy', $item) }}" method="POST" onsubmit="return confirm(@js(__('servis.konfirmasi_hapus')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-aksi btn-aksi-hapus" title="{{ __('servis.hapus') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="servis-kosong">{{ __('servis.kosong') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($servis->hasPages())
            <div class="servis-pagination">
                {{ $servis->links() }}
            </div>
        @endif
    </section>

    <div id="modal-servis" class="modal">
        <div class="modal-overlay" onclick="tutupModal()"></div>
        <div class="modal-kotak">
            <h2 id="modal-judul" class="kartu-judul"></h2>

            <form id="form-servis" action="{{ route('admin.servis.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div class="form-group">
                    <label class="form-label">{{ __('servis.nama_servis') }}</label>
                    <input type="text" name="nama" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('servis.kategori') }}</label>
                    <input type="text" name="kategori" list="daftar-kategori" class="form-input" required>
                    <datalist id="daftar-kategori">
                        @foreach ($kategoriList as $kategori)
                            <option value="{{ $kategori }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('servis.deskripsi') }}</label>
                    <textarea name="deskripsi" rows="3" class="form-input form-textarea"></textarea>
                </div>

                <div class="form-baris">
                    <div class="form-group">
                        <label class="form-label">{{ __('servis.estimasi_menit') }}</label>
                        <input type="number" name="estimasi_menit" min="1" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ __('servis.biaya_jasa_rp') }}</label>
                        <input type="number" name="biaya_jasa" min="0" class="form-input" required>
                    </div>
                </div>

                <div class="status-row">
                    <span class="form-label">{{ __('servis.status_servis') }}</span>
                    <label class="toggle">
                        <input type="checkbox" name="aktif" value="1" checked>
                        <span class="toggle-track"></span>
                    </label>
                </div>

                <div class="modal-aksi">
                    <button type="button" class="btn-batal" onclick="tutupModal()">{{ __('servis.batal') }}</button>
                    <button type="submit" class="btn-simpan">{{ __('servis.simpan') }}</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const modal = document.getElementById('modal-servis');
    const form = document.getElementById('form-servis');
    const judulModal = document.getElementById('modal-judul');
    const inputMethod = document.getElementById('form-method');
    const urlTambah = @js(route('admin.servis.store'));
    const teksTambah = @js(__('servis.tambah_servis'));
    const teksEdit = @js(__('servis.edit_servis'));

    function bukaModalTambah() {
        form.reset();
        form.action = urlTambah;
        inputMethod.value = 'POST';
        judulModal.textContent = teksTambah;
        modal.classList.add('terbuka');
    }

    function bukaModalEdit(tombol) {
        const data = tombol.dataset;
        form.action = data.url;
        inputMethod.value = 'PUT';
        judulModal.textContent = teksEdit;
        form.nama.value = data.nama;
        form.kategori.value = data.kategori;
        form.deskripsi.value = data.deskripsi;
        form.estimasi_menit.value = data.estimasi;
        form.biaya_jasa.value = data.biaya;
        form.aktif.checked = data.aktif === '1';
        modal.classList.add('terbuka');
    }

    function tutupModal() {
        modal.classList.remove('terbuka');
    }
</script>
@endpush