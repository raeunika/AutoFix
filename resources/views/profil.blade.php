@extends('layouts.app')

@section('title', 'Profil Saya - AutoFix')

@push('styles')
    @vite('resources/css/profil.css')
@endpush

@section('content')

    <section class="profil-section">
        <div class="max-w-7xl mx-auto px-6">

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <!-- header card -->
            <div class="profil-header-card">
                <div class="flex items-center gap-4">
                    <div class="profil-avatar">
                        @if ($user->foto)
                            <img src="{{ Storage::url($user->foto) }}" alt="{{ $user->nama }}">
                        @else
                            <span>{{ $user->inisial }}</span>
                        @endif
                    </div>
                    <div>
                        <h1 class="profil-name">{{ $user->nama }}</h1>
                        <p class="profil-meta">{{ $user->email }} &bull; Member sejak
                            {{ $user->created_at->translatedFormat('F Y') }}</p>
                    </div>
                </div>

                <a href="{{ route('profil.edit') }}" class="btn-edit-profil">Edit Profil</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar Akun</button>
                </form>
            </div>

            <div class="grid lg:grid-cols-[360px_1fr] gap-6 mt-6 items-start">

                <!-- informasi pribadi (read-only) -->
                <div class="profil-card">
                    <h2 class="profil-card-title">Informasi Pribadi</h2>

                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value">{{ $user->nama }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. Telepon</span>
                        <span class="info-value">{{ $user->no_telepon ?: '-' }}</span>
                    </div>
                    <div class="info-row info-row-last">
                        <span class="info-label">Alamat Utama</span>
                        <span class="info-value">{{ $user->alamat ?: '-' }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-6">

                    <!-- riwayat booking servis -->
                    <div class="profil-card">
                        <h2 class="profil-card-title">Riwayat Booking Servis</h2>

                        @if ($riwayatBooking->isEmpty())
                            <p class="text-sm text-slate-400">Belum ada riwayat booking servis.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="riwayat-table">
                                    <thead>
                                        <tr>
                                            <th>ID Booking</th>
                                            <th>Layanan</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($riwayatBooking as $booking)
                                            <tr>
                                                <td class="font-semibold">{{ $booking->id_booking }}</td>
                                                <td>{{ $booking->layanan }}</td>
                                                <td class="text-slate-400">{{ $booking->tanggal }}</td>
                                                <td><span
                                                        class="status-badge status-{{ \Illuminate\Support\Str::slug($booking->status) }}">{{ $booking->status }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <!-- riwayat pembelian suku cadang -->
                    <div class="profil-card">
                        <h2 class="profil-card-title">Riwayat Pembelian Suku Cadang</h2>

                        @if ($riwayatPembelian->isEmpty())
                            <p class="text-sm text-slate-400">Belum ada riwayat pembelian.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="riwayat-table">
                                    <thead>
                                        <tr>
                                            <th>ID Order</th>
                                            <th>Produk</th>
                                            <th>Total Belanja</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($riwayatPembelian as $order)
                                            <tr>
                                                <td class="font-semibold">{{ $order->id_order }}</td>
                                                <td>{{ $order->produk }}</td>
                                                <td class="font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                                <td><span
                                                        class="status-badge status-{{ \Illuminate\Support\Str::slug($order->status) }}">{{ $order->status }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection