@extends('layouts.app')

@section('title', __('checkout.konfirmasi_judul') . ' - AutoFix')

@push('styles')
    @vite('resources/css/checkout.css')
@endpush

@section('content')

    @php
        $ok      = $order->status === \App\Models\Order::STATUS_PAID;
        $pending = $order->status === \App\Models\Order::STATUS_PENDING;
        $badge   = $ok ? 'paid' : ($pending ? 'pending' : 'failed');
    @endphp

    <section class="checkout-section">
        <div class="max-w-7xl mx-auto px-6">

            <ol class="stepper" aria-label="{{ __('checkout.stepper_label') }}">
                <li class="step step-done"><span class="step-dot">1</span>{{ __('checkout.step_keranjang') }}</li>
                <li class="step step-done"><span class="step-dot">2</span>{{ __('checkout.step_pengiriman') }}</li>
                <li class="step step-done"><span class="step-dot">3</span>{{ __('checkout.step_pembayaran') }}</li>
                <li class="step step-active" aria-current="step"><span class="step-dot">4</span>{{ __('checkout.step_konfirmasi') }}</li>
            </ol>

            <div class="konfirmasi-card">
                <span class="konfirmasi-badge konfirmasi-badge-{{ $badge }}">
                    {{ __('checkout.status_' . $badge) }}
                </span>

                <h1 class="text-2xl font-extrabold text-slate-900 mt-4">{{ __('checkout.konfirmasi_judul') }}</h1>
                <p class="text-sm text-slate-500 mt-2">{{ __('checkout.konfirmasi_' . $badge . '_desc') }}</p>

                <dl class="summary-rows text-left mt-8">
                    <div class="summary-row"><dt>{{ __('checkout.no_pesanan') }}</dt><dd>{{ $order->kode }}</dd></div>
                    <div class="summary-row"><dt>{{ __('checkout.subtotal') }}</dt><dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd></div>
                    <div class="summary-row"><dt>{{ __('checkout.biaya_pengiriman') }}</dt><dd>Rp {{ number_format($order->ongkir, 0, ',', '.') }}</dd></div>
                    @if ($order->diskon > 0)
                        <div class="summary-row summary-row-promo"><dt>{{ __('checkout.diskon_promo') }}</dt><dd>-Rp {{ number_format($order->diskon, 0, ',', '.') }}</dd></div>
                    @endif
                </dl>

                <div class="summary-total text-left">
                    <span>{{ __('checkout.total') }}</span>
                    <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>

                @if ($badge === 'failed')
                    <a href="{{ route('keranjang.index') }}" class="btn-primary btn-block inline-block">{{ __('checkout.kembali_keranjang') }}</a>
                @else
                    <a href="{{ route('produk') }}" class="btn-primary btn-block inline-block">{{ __('checkout.lanjut_belanja') }}</a>
                @endif
            </div>
        </div>
    </section>

@endsection