@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/produk.css')
@endpush

@section('content')

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="admin-title">Kelola Produk</h1>
            <p class="admin-subtitle">Total katalog aktif saat ini: {{ $produks->total() }} Suku Cadang & Aksesoris</p>
        </div>
        <a href="#panel-tambah" class="btn-tambah">+ Tambah Produk</a>
    </div>

    <div class="admin-toolbar mt-6">
        <form method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="admin-search">
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $produk)
                    <tr>
                        <td>
                            <img src="{{ $produk->gambar ? asset('storage/'.$produk->gambar) : asset('images/placeholder.png') }}" class="admin-table-img" alt="{{ $produk->nama }}">
                        </td>
                        <td>{{ $produk->nama }}</td>
                        <td>{{ $produk->kategori?->nama ?? '-' }}</td>
                        <td class="admin-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td>{{ $produk->stok }}</td>
                        <td>
                            @if ($produk->status === 'Ada')
                                <span class="badge-ada">Ada</span>
                            @else
                                <span class="badge-habis">Habis</span>
                            @endif
                        </td>
                        <td class="text-right space-x-3">
                            <a href="#panel-edit-{{ $produk->id }}" class="btn-icon-edit">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Panel Edit khusus produk ini -->
                    <div id="panel-edit-{{ $produk->id }}" class="hidden target:block">
                        <div class="panel-overlay"></div>
                        <div class="panel-box">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="panel-title">Edit Produk</h2>
                                <a href="#" class="panel-close">✕</a>
                            </div>
                            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-5">
                                    <label class="form-label">Nama Produk</label>
                                    <input type="text" name="nama" value="{{ $produk->nama }}" class="form-input">
                                </div>
                                <div class="mb-5">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori_id" class="form-input" required>
                                        <option value="">-- Pilih kategori --</option>
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" @selected(old('kategori_id', $produk->kategori_id) == $kategori->id)>
                                                {{ $kategori->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-5">
                                    <div>
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="harga" value="{{ $produk->harga }}" class="form-input">
                                    </div>
                                    <div>
                                        <label class="form-label">Stok</label>
                                        <input type="number" name="stok" value="{{ $produk->stok }}" class="form-input">
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <label class="form-label">Deskripsi Produk</label>
                                    <textarea name="deskripsi" rows="3" class="form-textarea">{{ $produk->deskripsi }}</textarea>
                                </div>
                                <div class="mb-6">
                                    <label class="upload-box block">
                                        <input type="file" name="gambar" class="hidden" onchange="tampilkanNamaFile(this)">
                                        <span class="upload-box-text">
                                            @if ($produk->gambar)
                                                ✓ Gambar saat ini: {{ basename($produk->gambar) }} (klik untuk ganti)
                                            @else
                                                Klik untuk unggah gambar
                                            @endif
                                            <br>
                                            <span class="text-xs">Format PNG, JPG maksimal 5MB</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="flex gap-3">
                                    <a href="#" class="btn-batal text-center">Batal</a>
                                    <button type="submit" class="btn-simpan">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $produks->links() }}
    </div>

    <!-- Panel Tambah Produk Baru -->
    <div id="panel-tambah" class="hidden target:block">
        <div class="panel-overlay"></div>
        <div class="panel-box">
            <div class="flex items-center justify-between mb-6">
                <h2 class="panel-title">Tambah Produk Baru</h2>
                <a href="#" class="panel-close">✕</a>
            </div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-5">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama" placeholder="Contoh: Rantai SSS Gold..." class="form-input">
                </div>
                <div class="mb-5">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-input" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id', $produk->kategori_id) == $kategori->id)>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" placeholder="145000" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" placeholder="24" class="form-input">
                    </div>
                </div>
                <div class="mb-5">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" placeholder="Oli mesin premium dengan performa andal..." class="form-textarea"></textarea>
                </div>
                <div class="mb-6">
                    <label class="upload-box block">
                        <input type="file" name="gambar" class="hidden" onchange="tampilkanNamaFile(this)">
                        <span class="upload-box-text">
                            Klik untuk unggah gambar<br>
                            <span class="text-xs">Format PNG, JPG maksimal 5MB</span>
                        </span>
                    </label>
                </div>
                <div class="flex gap-3">
                    <a href="#" class="btn-batal text-center">Batal</a>
                    <button type="submit" class="btn-simpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function tampilkanNamaFile(input) {
        const textEl = input.parentElement.querySelector('.upload-box-text');
        if (input.files && input.files.length > 0) {
            textEl.innerHTML = '✓ ' + input.files[0].name;
        }
    }
</script>
@endpush