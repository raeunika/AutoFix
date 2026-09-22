@extends('layouts.app')

@section('title', __('checkout.judul_halaman') . ' - AutoFix')

@push('styles')
    @vite('resources/css/checkout.css')
@endpush

@section('content')

    <section class="checkout-section">
        <div class="max-w-7xl mx-auto px-6">

            {{-- stepper --}}
            <ol class="stepper" aria-label="{{ __('checkout.stepper_label') }}">
                <li class="step step-done"><span class="step-dot">1</span>{{ __('checkout.step_keranjang') }}</li>
                <li class="step step-active" aria-current="step"><span class="step-dot">2</span>{{ __('checkout.step_pengiriman') }}</li>
                <li class="step"><span class="step-dot">3</span>{{ __('checkout.step_pembayaran') }}</li>
                <li class="step"><span class="step-dot">4</span>{{ __('checkout.step_konfirmasi') }}</li>
            </ol>

            <div id="checkoutAlert" class="checkout-alert hidden" role="alert"></div>

            <div class="grid lg:grid-cols-[1fr_420px] gap-8 items-start">

                {{-- kolom kiri: form pengiriman --}}
                <form id="checkoutForm" class="space-y-8" novalidate>
                    @csrf

                    <div class="checkout-card">
                        <h2 class="checkout-card-title">{{ __('checkout.info_pengiriman') }}</h2>

                        <div class="grid sm:grid-cols-2 gap-x-4 gap-y-5">
                            <div>
                                <label class="field-label" for="nama">{{ __('checkout.nama_lengkap') }}</label>
                                <input class="field-input" type="text" id="nama" name="nama"
                                       value="{{ old('nama', $user->name) }}" autocomplete="name" required>
                            </div>
                            <div>
                                <label class="field-label" for="telepon">{{ __('checkout.no_telepon') }}</label>
                                <input class="field-input" type="tel" id="telepon" name="telepon"
                                       value="{{ old('telepon', $user->telepon ?? '') }}" autocomplete="tel" required>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="field-label" for="alamat">{{ __('checkout.alamat_lengkap') }}</label>
                                <input class="field-input" type="text" id="alamat" name="alamat"
                                       value="{{ old('alamat', $user->alamat ?? '') }}" autocomplete="street-address" required>
                            </div>
                            <div>
                                <label class="field-label" for="kota">{{ __('checkout.kota') }}</label>
                                <input class="field-input" type="text" id="kota" name="kota"
                                       value="{{ old('kota', $user->kota ?? '') }}" autocomplete="address-level2" required>
                            </div>
                            <div>
                                <label class="field-label" for="kode_pos">{{ __('checkout.kode_pos') }}</label>
                                <input class="field-input" type="text" id="kode_pos" name="kode_pos" inputmode="numeric"
                                       value="{{ old('kode_pos', $user->kode_pos ?? '') }}" autocomplete="postal-code" required>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-card">
                        <h2 class="checkout-card-title">{{ __('checkout.metode_pengiriman') }}</h2>

                        <div class="space-y-4">
                            @foreach ($opsiPengiriman as $kode => $opsi)
                                <label class="ship-option">
                                    <input type="radio" name="pengiriman" value="{{ $kode }}"
                                           data-ongkir="{{ $opsi['harga'] }}"
                                           {{ $loop->first ? 'checked' : '' }}>
                                    <span class="ship-radio" aria-hidden="true"></span>
                                    <span class="ship-info">
                                        <span class="ship-name">{{ __('checkout.pengiriman_' . $kode) }}</span>
                                        <span class="ship-desc">{{ __('checkout.pengiriman_' . $kode . '_desc') }}</span>
                                    </span>
                                    <span class="ship-price">Rp {{ number_format($opsi['harga'], 0, ',', '.') }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>

                {{-- kolom kanan: promo + ringkasan --}}
                <div class="space-y-6">

                    <form class="checkout-card promo-card" method="POST" action="{{ route('keranjang.promo') }}">
                        @csrf
                        <input type="hidden" name="kembali" value="checkout">
                        <label class="promo-title" for="kode_promo">{{ __('checkout.punya_promo') }}</label>
                        <div class="flex gap-3">
                            <input class="field-input flex-1 min-w-0" type="text" id="kode_promo" name="kode"
                                   value="{{ $promo['kode'] ?? '' }}" placeholder="{{ __('checkout.kode_promo_placeholder') }}">
                            <button type="submit" class="btn-primary btn-small">{{ __('checkout.gunakan') }}</button>
                        </div>
                    </form>

                    <div class="checkout-card">
                        <h2 class="checkout-card-title">{{ __('checkout.ringkasan_order') }}</h2>

                        <ul class="space-y-4 mb-6">
                            @foreach ($items as $item)
                                <li class="summary-item">
                                    <img src="{{ $item['produk']->gambar }}" alt="{{ $item['produk']->nama }}" class="summary-thumb">
                                    <div>
                                        <p class="summary-name">{{ $item['produk']->nama }}</p>
                                        <p class="summary-meta">{{ $item['qty'] }}x &bull; Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <dl class="summary-rows">
                            <div class="summary-row">
                                <dt>{{ __('checkout.subtotal') }}</dt>
                                <dd>Rp <span id="subtotalValue">{{ number_format($subtotal, 0, ',', '.') }}</span></dd>
                            </div>
                            <div class="summary-row">
                                <dt>{{ __('checkout.biaya_pengiriman') }}</dt>
                                <dd>Rp <span id="ongkirValue">{{ number_format($ongkir, 0, ',', '.') }}</span></dd>
                            </div>
                            @if ($diskon > 0)
                                <div class="summary-row summary-row-promo">
                                    <dt>{{ __('checkout.diskon_promo') }}</dt>
                                    <dd>-Rp <span id="diskonValue">{{ number_format($diskon, 0, ',', '.') }}</span></dd>
                                </div>
                            @endif
                        </dl>

                        <div class="summary-total">
                            <span>{{ __('checkout.total') }}</span>
                            <strong>Rp <span id="totalValue">{{ number_format($total, 0, ',', '.') }}</span></strong>
                        </div>

                        <button type="submit" form="checkoutForm" id="btnBayar" class="btn-primary btn-block">
                            <span id="btnBayarLabel">{{ __('checkout.lanjut_pembayaran') }}</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    {{-- Midtrans Snap --}}
    <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form       = document.getElementById('checkoutForm');
            const btn        = document.getElementById('btnBayar');
            const btnLabel   = document.getElementById('btnBayarLabel');
            const alertBox   = document.getElementById('checkoutAlert');
            const labelIdle  = btnLabel.textContent;
            const labelBusy  = @json(__('checkout.memproses'));
            const selesaiUrl = @json(route('checkout.selesai', ['order' => '__KODE__']));

            const subtotal = {{ (int) $subtotal }};
            const diskon   = {{ (int) $diskon }};

            // token snap disimpan supaya kalau popup ditutup, klik lagi tidak bikin order baru
            let snapToken = null;
            let orderKode = null;

            const rupiah = n => Number(n).toLocaleString('id-ID');

            function updateTotal() {
                const ongkir = Number(form.querySelector('input[name="pengiriman"]:checked').dataset.ongkir);
                document.getElementById('ongkirValue').textContent = rupiah(ongkir);
                document.getElementById('totalValue').textContent  = rupiah(Math.max(subtotal + ongkir - diskon, 0));
            }

            function showAlert(messages) {
                alertBox.innerHTML = '';
                [].concat(messages).forEach(m => {
                    const p = document.createElement('p');
                    p.textContent = m;
                    alertBox.appendChild(p);
                });
                alertBox.classList.remove('hidden');
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            function setBusy(busy) {
                btn.disabled = busy;
                btnLabel.textContent = busy ? labelBusy : labelIdle;
            }

            function bukaSnap() {
                window.snap.pay(snapToken, {
                    onSuccess: () => { window.location.href = selesaiUrl.replace('__KODE__', orderKode); },
                    onPending: () => { window.location.href = selesaiUrl.replace('__KODE__', orderKode); },
                    onError:   () => { setBusy(false); showAlert(@json(__('checkout.pembayaran_gagal'))); },
                    onClose:   () => { setBusy(false); },
                });
            }

            // data berubah -> token lama tidak valid lagi
            form.addEventListener('input',  () => { snapToken = null; });
            form.addEventListener('change', () => { snapToken = null; updateTotal(); });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                alertBox.classList.add('hidden');
                setBusy(true);

                if (snapToken) { bukaSnap(); return; }

                try {
                    const res = await fetch(@json(route('checkout.store')), {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        },
                        body: new FormData(form),
                    });
                    const data = await res.json();

                    if (res.status === 422) {
                        setBusy(false);
                        showAlert(Object.values(data.errors).flat());
                        return;
                    }
                    if (!res.ok) throw new Error(data.message || 'error');

                    snapToken = data.snap_token;
                    orderKode = data.order_kode;
                    bukaSnap();
                } catch (err) {
                    setBusy(false);
                    showAlert(@json(__('checkout.error_umum')));
                }
            });
        });
    </script>
@endpush