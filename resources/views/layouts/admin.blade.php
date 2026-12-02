<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - AutoFix')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans bg-[#F8F8F5]">

    @php
        $pengaturanGlobal = \App\Models\Pengaturan::first();
        $logoSrc = $pengaturanGlobal?->logo
            ? asset('storage/' . $pengaturanGlobal->logo)
            : asset('images/Logo-cropped.png');
        $userLogin = auth()->user();
    @endphp

    <div class="flex min-h-screen">

        <!-- Sidebar (sticky, gak ikut scroll) -->
        <aside class="w-64 shrink-0 bg-white border-r border-slate-100 p-6 sticky top-0 h-screen overflow-y-auto flex flex-col">
            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-10">
                <img src="{{ $logoSrc }}" alt="{{ $pengaturanGlobal->nama_bengkel ?? 'AutoFix' }}" class="h-10 w-auto">
            </a>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Dashboard</a>
                <a href="{{ route('admin.produk.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.produk.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Produk</a>
                <a href="{{ route('admin.kategori.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.kategori.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Kategori</a>
                <a href="{{ route('admin.montir.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.montir.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Montir</a>
                <a href="{{ route('admin.pelanggan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pelanggan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Pelanggan</a>
                <a href="{{ route('admin.chat.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.chat.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                    Chat</a>
                <a href="{{ route('admin.booking.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.booking.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Booking</a>
                <a href="{{ route('admin.layanan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.layanan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Layanan</a>
                <a href="{{ route('admin.penjemputan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.penjemputan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Penjemputan</a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                    Laporan</a>
                <a href="{{ route('admin.pengaturan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                    Pengaturan</a>
            </nav>

            <!-- Language switcher, nempel di atas kartu profil -->
            <div class="mt-auto pt-4 border-t border-slate-100">
                <details class="relative">
                    <summary class="cursor-pointer list-none flex items-center justify-between gap-2 px-4 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-50">
                        <span class="flex items-center gap-2">
                            <span aria-hidden="true">🌐</span>
                            <span>{{ app()->getLocale() === 'id' ? 'Indonesia' : 'English' }}</span>
                        </span>
                        <span class="text-slate-400 text-xs">▾</span>
                    </summary>
                    <div class="mt-1 bg-slate-50 rounded-lg py-1 text-sm">
                        <a href="{{ route('lang.switch', 'id') }}"
                            class="block px-4 py-2 rounded-lg hover:bg-white {{ app()->getLocale() === 'id' ? 'font-semibold text-[#576898]' : 'text-slate-600' }}">
                            🇮🇩 Indonesia
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="block px-4 py-2 rounded-lg hover:bg-white {{ app()->getLocale() === 'en' ? 'font-semibold text-[#576898]' : 'text-slate-600' }}">
                            🇬🇧 English
                        </a>
                    </div>
                </details>
            </div>

            <!-- Info admin, nempel di paling bawah sidebar -->
            <div class="pt-4 mt-2 border-t border-slate-100 flex items-center gap-3">
                @if ($userLogin?->foto)
                    <img src="{{ asset('storage/' . $userLogin->foto) }}"
                        class="w-10 h-10 rounded-full object-cover shrink-0"
                        alt="{{ $userLogin->name }}">
                @else
                    <div class="w-10 h-10 rounded-full bg-[#e2e7f0] text-[#576898] flex items-center justify-center font-semibold shrink-0">
                        {{ strtoupper(substr($userLogin->name ?? 'A', 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $userLogin->name ?? 'Admin' }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $userLogin->jabatan ?? 'Kepala Bengkel' }}</p>
                </div>
            </div>
        </aside>

        <!-- Content -->
        <main class="flex-1 min-w-0 p-8">
            @yield('content')
        </main>

    </div>

    @stack('scripts')

</body>

</html>