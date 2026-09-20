@extends('layouts.app')

@section('title', 'Keranjang Belanja - AutoFix')

@push('styles')
    @vite('resources/css/keranjang.css')
@endpush

@section('content')

    <!-- heading -->
    <section class="keranjang-heading">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="keranjang-title">Keranjang Belanja</h1>
        </div>
    </section>

    <!-- konten -->
    <section class="keranjang-section">
        <div class="max-w-7xl mx-auto px-6">

            @if ($items->isEmpty())

                <div class="cart-empty">
                    <p class="mb-4">Keranjang kamu masih kosong.</p>
                    <a href="{{ route('produk') }}" class="btn-terapkan">Mulai Belanja</a>
                </div>

            @else

                <div class="grid lg:grid-cols-[1fr_360px] gap-8 items-start">

                    <!-- daftar item -->
                    <div>
                        <div class="cart-table-head">
                            <span>Produk</span>
                            <span class="text-right">Harga</span>
                            <span class="text-center">Jumlah</span>
                            <span class="text-right">Subtotal</span>
                        </div>

                        @foreach ($items as $item)
                            <div class="cart-row">
                                <div class="cart-product">
                                    <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" class="cart-product-img">
                                    <div class="min-w-0">
                                        <p class="cart-product-name">{{ $item['nama'] }}</p>
                                        <p class="cart-product-meta">Suku Cadang &middot; {{ $item['kategori'] }}</p>
                                    </div>
                                </div>

                                <div class="cart-price">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </div>

                                <div class="cart-qty">
                                    <form action="{{ route('keranjang.update', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="kurang">
                                        <button type="submit" class="qty-btn" aria-label="Kurangi jumlah">&minus;</button>
                                    </form>

                                    <span class="qty-value">{{ $item['qty'] }}</span>

                                    <form action="{{ route('keranjang.update', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="tambah">
                                        <button type="submit" class="qty-btn" aria-label="Tambah jumlah">+</button>
                                    </form>
                                </div>

                                <div class="cart-subtotal">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </div>

                                <form action="{{ route('keranjang.destroy', $item['id']) }}" method="POST" class="cart-remove">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus dari keranjang">&times;</button>
                                </form>
                            </div>
                        @endforeach

                        <a href="{{ route('produk') }}" class="back-link">
                            &larr; Lanjut Belanja
                        </a>
                    </div>

                    <!-- ringkasan belanja -->
                    <aside class="summary-card">
                        <h2 class="summary-title">Ringkasan Belanja</h2>

                        <div class="summary-row">
                            <span>Subtotal Produk</span>
                            <span>Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Estimasi Ongkos Kirim</span>
                            <span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                        </div>

                        <form action="{{ route('keranjang.promo') }}" method="POST" class="promo-box">
                            @csrf
                            <input type="text" name="kode" placeholder="Kode Promo" class="promo-input">
                            <button type="submit" class="btn-terapkan">Terapkan</button>
                        </form>

                        <div class="summary-total">
                            <span class="summary-total-label">Total</span>
                            <span class="summary-total-value">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="#" class="btn-checkout block text-center">
                            Lanjut ke Checkout
                        </a>
                    </aside>

                </div>

            @endif

        </div>
    </section>

@endsection