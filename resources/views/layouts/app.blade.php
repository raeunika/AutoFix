<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AutoFix')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Platypi:ital,wght@0,300..800;1,300..800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans text-slate-800">

    <header class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-10 py-3">

            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/Logo-cropped.png') }}" alt="AutoFix" class="h-8 w-auto">
            </a>

            <nav class="hidden md:flex items-center gap-10 text-sm">
                <a href="{{ route('home') }}">{{ __('nav.beranda') }}</a>
                <a href="#">{{ __('nav.layanan') }}</a>
                <a href="{{ route('produk') }}">{{ __('nav.produk') }}</a>
                <a href="{{ route('home') }}#tentang">{{ __('nav.tentang') }}</a>
            </nav>

            <div class="flex items-center gap-6">
                <div class="relative" id="lang-dropdown">
                    <button id="lang-toggle-btn" type="button"
                        class="flex items-center gap-1.5 text-slate-600 hover:text-slate-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21a9 9 0 100-18 9 9 0 000 18zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18" />
                        </svg>
                        <span class="text-sm font-medium uppercase">{{ app()->getLocale() }}</span>
                    </button>

                    <div id="lang-menu"
                        class="absolute right-0 mt-2 w-32 bg-white border border-slate-100 rounded-lg shadow-lg py-2 hidden z-50">
                        <a href="{{ route('lang.switch', 'id') }}"
                            class="block px-4 py-2 text-sm hover:bg-slate-50">Indonesia</a>
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="block px-4 py-2 text-sm hover:bg-slate-50">English</a>
                    </div>
                </div>
                @php $jumlahKeranjang = collect(session('keranjang', []))->sum(); @endphp

                <a href="{{ route('keranjang.index') }}" class="relative text-slate-600 hover:text-slate-900"
                    aria-label="Keranjang">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.756-4.887 1.83-7.615a48.474 48.474 0 00-.161-3.75H5.106M7.5 14.25L5.106 5.25M7.5 14.25L9 20.25m6-6l1.5 6m-7.5 0h9" />
                    </svg>
                    @if ($jumlahKeranjang > 0)
                        <span
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">
                            {{ $jumlahKeranjang }}
                        </span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('chat.index') }}" class="text-slate-600 hover:text-slate-900" aria-label="Chat">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="bg-[#576898] text-white px-2.5 py-1.5 rounded-lg">
                        {{ __('nav.masuk') }}
                    </a>
                @endguest

                @auth
                    <a href="{{ route('profil.index') }}"
                        class="w-10 h-10 rounded-full overflow-hidden flex items-center justify-center bg-[#576898] text-white font-semibold shrink-0">
                        @if (auth()->user()->foto)
                            <img src="{{ Storage::url(auth()->user()->foto) }}" alt="{{ auth()->user()->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <span>{{ auth()->user()->inisial }}</span>
                        @endif
                    </a>
                @endauth
            </div>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#4E5D75] text-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-6">

            <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-10">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg font-heading">
                        AutoFix
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ __('footer.deskripsi') }}</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer.navigasi') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">{{ __('footer.beranda') }}</a></li>
                        <li><a href="{{ route('produk') }}" class="hover:text-white">{{ __('footer.katalog_produk') }}</a></li>
                        <li><a href="{{ route('booking.index') }}" class="hover:text-white">{{ __('footer.booking_servis') }}</a></li>
                        <li><a href="{{ route('home') }}#tentang" class="hover:text-white">{{ __('footer.tentang_kami') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer.layanan') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white">{{ __('footer.servis_rutin') }}</a></li>
                        <li><a href="#" class="hover:text-white">{{ __('footer.ganti_oli') }}</a></li>
                        <li><a href="#" class="hover:text-white">{{ __('footer.overhaul_mesin') }}</a></li>
                        <li><a href="#" class="hover:text-white">{{ __('footer.tune_up') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">{{ __('footer.hubungi_kami') }}</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>Jl. Kaliurang KM 5, No. 42, Sleman, Yogyakarta</li>
                        <li>support@autofix.com</li>
                        <li>+62 812-3456-7890</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10">
                <div class="max-w-7xl mx-auto px-6 py-6 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-slate-400 text-sm">© 2026 AutoFix. All rights reserved.</p>
                    <div class="flex gap-4 text-slate-300">
                        <a href="#">Instagram</a>
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                    </div>
                </div>
            </div>

        </div>
    </footer>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggleBtn = document.getElementById('lang-toggle-btn');
                const menu = document.getElementById('lang-menu');

                toggleBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                });

                document.addEventListener('click', function (e) {
                    if (!menu.contains(e.target) && !toggleBtn.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush
    @stack('scripts')

</body>

</html>