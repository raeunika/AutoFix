@extends('layouts.admin')

@section('title', $kategori->nama . ' - ' . __('kategori.judul') . ' - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/produk.css')
@endpush

@section('content')

    <a href="{{ route('admin.kategori.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
        &larr; {{ __('kategori.kembali') }}
    </a>

    <div class="flex items-center justify-between mt-3 mb-2">
        <div>
            <h1 class="admin-title">{{ $kategori->nama }}</h1>
            <p class="admin-subtitle">{{ $kategori->deskripsi ?: __('kategori.tanpa_deskripsi') }}</p>
        </div>

        @if ($kategori->status === 'aktif')
            <span class="badge-ada">{{ __('kategori.status_aktif') }}</span>
        @else
            <span class="badge-habis">{{ __('kategori.status_nonaktif') }}</span>
        @endif
    </div>

    {{-- ringkasan --}}
    <div class="grid sm:grid-cols-3 gap-4 mt-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs uppercase font-semibold text-slate-500">{{ __('kategori.total_produk') }}</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $total }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs uppercase font-semibold text-slate-500">{{ __('kategori.produk_tersedia') }}</p>
            <p class="text-2xl font-extrabold text-green-600 mt-1">{{ $tersedia }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs uppercase font-semibold text-slate-500">{{ __('kategori.produk_habis') }}</p>
            <p class="text-2xl font-extrabold text-slate-500 mt-1">{{ $habis }}</p>
        </div>
    </div>

    <div class="admin-toolbar mt-8">
        <form method="GET" class="flex flex-wrap gap-3 w-full">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('kategori.cari_produk') }}" class="admin-search">
            <button type="submit" class="btn-tambah">{{ __('kategori.filter') }}</button>
            @if (request('search'))
                <a href="{{ route('admin.kategori.show', $kategori) }}" class="self-center text-sm text-slate-500 hover:text-slate-700">{{ __('kategori.reset') }}</a>
            @endif
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('kategori.gambar') }}</th>
                    <th>{{ __('kategori.nama_produk') }}</th>
                    <th>{{ __('kategori.harga') }}</th>
                    <th>{{ __('kategori.stok') }}</th>
                    <th>{{ __('kategori.status') }}</th>
                    <th style="text-align: right">{{ __('kategori.aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $produk)
                    <tr>
                        <td>
                            <img src="{{ $produk->gambar ? asset('storage/'.$produk->gambar) : asset('images/placeholder.png') }}"
                                 class="admin-table-img" alt="{{ $produk->nama }}">
                        </td>
                        <td>{{ $produk->nama }}</td>
                        <td class="admin-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td>{{ $produk->stok }}</td>
                        <td>
                            @if ($produk->status === 'Ada')
                                <span class="badge-ada">Ada</span>
                            @else
                                <span class="badge-habis">Habis</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center justify-end">
                                <a href="{{ route('admin.produk.index', ['search' => $produk->nama]) }}#panel-edit-{{ $produk->id }}"
                                   class="btn-icon-edit">{{ __('kategori.kelola') }}</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-slate-400 py-10">{{ __('kategori.produk_kosong') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $produks->links() }}
    </div>

@endsection