@extends('layouts.admin')

@section('title', __('montir.page_title'))

@push('styles')
    @vite(['resources/css/admin/produk.css', 'resources/css/admin/montir.css'])
@endpush

@section('content')

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="admin-title">{{ __('montir.title') }}</h1>
            <p class="admin-subtitle">{{ __('montir.subtitle', ['total' => $montirs->total()]) }}</p>
        </div>
        <a href="#panel-tambah" class="btn-tambah">{{ __('montir.add') }}</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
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

    <div class="admin-toolbar mt-6">
        <form method="GET">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="{{ __('montir.search_placeholder') }}" class="admin-search">
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('montir.col_photo') }}</th>
                    <th>{{ __('montir.col_name') }}</th>
                    <th>{{ __('montir.col_specialty') }}</th>
                    <th>{{ __('montir.col_phone') }}</th>
                    <th>{{ __('montir.col_status') }}</th>
                    <th class="text-right">{{ __('montir.col_action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($montirs as $montir)
                    <tr>
                        <td>
                            <img src="{{ $montir->foto ? asset('storage/' . $montir->foto) : asset('images/avatar-default.png') }}"
                                class="montir-table-img" alt="{{ $montir->nama }}">
                        </td>
                        <td>{{ $montir->nama }}</td>
                        <td>{{ $montir->spesialisasi ?? '-' }}</td>
                        <td>{{ $montir->no_hp ?? '-' }}</td>
                        <td>
                            @if ($montir->status === 'aktif')
                                <span class="badge-ada">{{ __('montir.status_aktif') }}</span>
                            @else
                                <span class="badge-habis">{{ __('montir.status_libur') }}</span>
                            @endif
                        </td>
                        <td class="text-right space-x-3">
                            <a href="#panel-edit-{{ $montir->id }}" class="btn-icon-edit">{{ __('montir.edit') }}</a>
                            <form action="{{ route('admin.montir.destroy', $montir) }}" method="POST" class="inline"
                                onsubmit="return confirm('{{ __('montir.confirm_delete') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon-delete">{{ __('montir.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-slate-400 py-10">{{ __('montir.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $montirs->links() }}
    </div>

    {{-- Panel Edit (satu per montir, di luar tabel) --}}
    @foreach ($montirs as $montir)
        <div id="panel-edit-{{ $montir->id }}" class="hidden target:block">
            <div class="panel-overlay"></div>
            <div class="panel-box">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="panel-title">{{ __('montir.panel_edit') }}</h2>
                    <a href="#" class="panel-close">✕</a>
                </div>
                <form action="{{ route('admin.montir.update', $montir) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="form-label">{{ __('montir.label_name') }}</label>
                        <input type="text" name="nama" value="{{ $montir->nama }}" class="form-input">
                    </div>
                    <div class="mb-5">
                        <label class="form-label">{{ __('montir.label_specialty') }}</label>
                        <input type="text" name="spesialisasi" value="{{ $montir->spesialisasi }}" class="form-input">
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="form-label">{{ __('montir.label_phone') }}</label>
                            <input type="text" name="no_hp" value="{{ $montir->no_hp }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">{{ __('montir.label_status') }}</label>
                            <select name="status" class="form-input">
                                <option value="aktif" @selected($montir->status === 'aktif')>{{ __('montir.status_aktif') }}</option>
                                <option value="libur" @selected($montir->status === 'libur')>{{ __('montir.status_libur') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="upload-box block">
                            <input type="file" name="foto" class="hidden" onchange="tampilkanNamaFile(this)">
                            <span class="upload-box-text">
                                @if ($montir->foto)
                                    ✓ {{ __('montir.upload_current', ['file' => basename($montir->foto)]) }}
                                @else
                                    {{ __('montir.upload_text') }}
                                @endif
                                <br>
                                <span class="text-xs">{{ __('montir.upload_hint') }}</span>
                            </span>
                        </label>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="btn-batal text-center">{{ __('montir.cancel') }}</a>
                        <button type="submit" class="btn-simpan">{{ __('montir.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    {{-- Panel Tambah --}}
    <div id="panel-tambah" class="hidden target:block">
        <div class="panel-overlay"></div>
        <div class="panel-box">
            <div class="flex items-center justify-between mb-6">
                <h2 class="panel-title">{{ __('montir.panel_add') }}</h2>
                <a href="#" class="panel-close">✕</a>
            </div>
            <form action="{{ route('admin.montir.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-5">
                    <label class="form-label">{{ __('montir.label_name') }}</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                        placeholder="{{ __('montir.ph_name') }}" class="form-input">
                </div>
                <div class="mb-5">
                    <label class="form-label">{{ __('montir.label_specialty') }}</label>
                    <input type="text" name="spesialisasi" value="{{ old('spesialisasi') }}"
                        placeholder="{{ __('montir.ph_specialty') }}" class="form-input">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="form-label">{{ __('montir.label_phone') }}</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                            placeholder="{{ __('montir.ph_phone') }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">{{ __('montir.label_status') }}</label>
                        <select name="status" class="form-input">
                            <option value="aktif">{{ __('montir.status_aktif') }}</option>
                            <option value="libur">{{ __('montir.status_libur') }}</option>
                        </select>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="upload-box block">
                        <input type="file" name="foto" class="hidden" onchange="tampilkanNamaFile(this)">
                        <span class="upload-box-text">
                            {{ __('montir.upload_text') }}<br>
                            <span class="text-xs">{{ __('montir.upload_hint') }}</span>
                        </span>
                    </label>
                </div>
                <div class="flex gap-3">
                    <a href="#" class="btn-batal text-center">{{ __('montir.cancel') }}</a>
                    <button type="submit" class="btn-simpan">{{ __('montir.save') }}</button>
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