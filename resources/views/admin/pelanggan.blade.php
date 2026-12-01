@extends('layouts.admin')

@section('title', 'Kelola Pelanggan - Admin AutoFix')

@push('styles')
    @vite('resources/css/admin/pelanggan.css')
@endpush

@section('content')

    <div>
        <h1 class="admin-title">Kelola Pelanggan</h1>
        <p class="admin-subtitle">Total pelanggan terdaftar: {{ $pelanggans->total() }}</p>
    </div>

    <div class="admin-toolbar mt-6">
        <form method="GET" class="flex-1 flex">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, email, atau no. telepon..." class="admin-search">
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Pesanan</th>
                    <th>Bergabung</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $p)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                @if ($p->foto)
                                    <img src="{{ asset('storage/'.$p->foto) }}" class="admin-avatar" alt="{{ $p->name }}">
                                @else
                                    <div class="admin-avatar admin-avatar-initial">{{ $p->inisial }}</div>
                                @endif
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $p->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->phone ?? '-' }}</td>
                        <td class="max-w-[220px] truncate">{{ $p->alamat ?? '-' }}</td>
                        <td>{{ $p->pesanan_count }}</td>
                        <td>{{ $p->created_at->format('d M Y') }}</td>
                        <td class="text-right space-x-3">
                            <a href="#panel-edit-{{ $p->id }}" class="btn-icon-edit">Edit</a>
                            <form action="{{ route('admin.pelanggan.destroy', $p) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-slate-400 py-10">Belum ada pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $pelanggans->links() }}
    </div>

    {{-- Panel edit ditaruh DI LUAR tabel --}}
    @foreach ($pelanggans as $p)
        <div id="panel-edit-{{ $p->id }}" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">Edit Pelanggan</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>
                <form action="{{ route('admin.pelanggan.update', $p) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ $p->name }}" class="form-input" required>
                    </div>
                    <div class="mb-5">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $p->email }}" class="form-input" required>
                    </div>
                    <div class="mb-5">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" value="{{ $p->phone }}" class="form-input">
                    </div>
                    <div class="mb-6">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="3" class="form-textarea">{{ $p->alamat }}</textarea>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="btn-batal text-center">Batal</a>
                        <button type="submit" class="btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

@endsection