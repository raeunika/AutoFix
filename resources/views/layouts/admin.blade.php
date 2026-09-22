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

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-100 p-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg font-heading mb-10">
                AutoFix
            </a>
            <nav class="space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Dashboard</a>
                <a href="{{ route('admin.produk.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.produk.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Produk</a>
                <a href="#"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">Kelola
                    Booking</a>
                <a href="#"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">Kelola
                    Layanan</a>
                <a href="{{ route('admin.penjemputan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.penjemputan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Kelola
                    Penjemputan</a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-slate-600 hover:bg-slate-50">Laporan</a>
                <a href="{{ route('admin.pengaturan.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#e2e7f0] text-[#576898] font-medium' : 'text-slate-600 hover:bg-slate-50' }}">Pengaturan</a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>

    </div>

    @stack('scripts')

</body>

</html>