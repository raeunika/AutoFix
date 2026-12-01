@extends('layouts.app')

@section('title', __('checkout.judul_halaman'))

@push('styles')
    @vite('resources/css/checkout.css')
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <h1 class="checkout-title">{{ __('checkout.judul') }}</h1>

    @if (session('error'))
        <div class="checkout-alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="checkout-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.bayar') }}" method="POST" class="checkout-grid">
        @csrf

        <section class="checkout-kartu">
            <h2 class="checkout-kartu-judul">{{ __('checkout.data_pengiriman') }}</h2>

            <div class="checkout-form-group">
                <label class="checkout-form-label">{{ __('checkout.nama_penerima') }}</label>
                <input type="text" name="nama_penerima"
                    value="{{ old('nama_penerima', auth()->user()->name) }}"
                    class="checkout-form-input" required>
            </div>

            <div class="checkout-form-group">
                <label class="checkout-form-label">{{ __('checkout.no_telepon') }}</label>
                <input type="text" name="no_telepon"
                    value="{{ old('no_telepon', auth()->user()->phone) }}"
                    class="checkout-form-input" required>
            </div>

            <div class="checkout-form-group">
                <label class="checkout-form-label">Detail Alamat (jalan, nomor rumah, RT/RW)</label>
                <textarea name="alamat" rows="3" class="checkout-form-input checkout-form-textarea"
                        placeholder="Contoh: Jl. Mawar No.73, RT 02/RW 05" required>{{ old('alamat') }}</textarea>
            </div>

            {{-- ===== Pilih tujuan & kurir (RajaOngkir) ===== --}}
            <div class="checkout-form-group" style="position:relative">
                <label class="checkout-form-label">Kecamatan / Kelurahan / Kode Pos Tujuan</label>
                <input type="text" id="cari-tujuan" class="checkout-form-input"
                       placeholder="Ketik min. 3 huruf, mis. Wonokromo" autocomplete="off">
                <ul id="hasil-tujuan" class="checkout-form-input"
                    style="display:none; position:absolute; z-index:20; width:100%; max-height:220px; overflow:auto; padding:0; list-style:none; background:#fff"></ul>
                <input type="hidden" name="tujuan_id" id="tujuan_id" value="{{ old('tujuan_id') }}">
                <input type="hidden" name="tujuan_label" id="tujuan_label" value="{{ old('tujuan_label') }}">
            </div>

            <div class="checkout-form-group">
                <label class="checkout-form-label">Pilih Pengiriman</label>
                <select id="pilih-layanan" class="checkout-form-input" disabled>
                    <option>Pilih tujuan dulu</option>
                </select>
                <input type="hidden" name="kurir" id="kurir">
                <input type="hidden" name="layanan" id="layanan">
            </div>
        </section>

        <section class="checkout-kartu">
            <h2 class="checkout-kartu-judul">{{ __('checkout.ringkasan_belanja') }}</h2>

            <div class="checkout-daftar-item">
                @foreach ($item as $baris)
                    <div class="checkout-item">
                        <div class="checkout-item-info">
                            <span class="checkout-item-nama">{{ $baris['produk']->nama }}</span>
                            <span class="checkout-item-qty">{{ $baris['qty'] }}x</span>
                        </div>
                        <span class="checkout-item-subtotal">Rp {{ number_format($baris['subtotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="checkout-ringkasan">
                <div class="checkout-ringkasan-baris">
                    <span>{{ __('checkout.subtotal_produk') }}</span>
                    <span>Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
                </div>
                <div class="checkout-ringkasan-baris">
                    <span>{{ __('checkout.ongkos_kirim') }}</span>
                    <span id="ongkir-teks">Pilih pengiriman</span>
                </div>
                <div class="checkout-ringkasan-baris checkout-total">
                    <span>{{ __('checkout.total_bayar') }}</span>
                    <span id="total-teks">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" id="btn-bayar" class="checkout-btn-bayar" disabled>{{ __('checkout.bayar_sekarang') }}</button>
        </section>
    </form>
</div>

<script>
(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '{{ csrf_token() }}';
    const subtotal = @json($subtotalProduk);
    const rp = n => 'Rp ' + n.toLocaleString('id-ID');

    const inputCari = document.getElementById('cari-tujuan');
    const daftar    = document.getElementById('hasil-tujuan');
    const tujuanId  = document.getElementById('tujuan_id');
    const select    = document.getElementById('pilih-layanan');
    const btnBayar  = document.getElementById('btn-bayar');
    let timer, opsi = [];

    inputCari.addEventListener('input', () => {
        clearTimeout(timer);
        const q = inputCari.value.trim();
        tujuanId.value = '';
        document.getElementById('tujuan_label').value = '';
        resetOngkir();
        select.disabled = true;
        select.innerHTML = '<option>Pilih tujuan dulu</option>';
        if (q.length < 3) { daftar.style.display = 'none'; return; }

        timer = setTimeout(async () => {
            const res = await fetch(`{{ route('ongkir.cari') }}?q=${encodeURIComponent(q)}`);
            const data = await res.json();
            daftar.innerHTML = '';
            data.forEach(d => {
                const li = document.createElement('li');
                li.style.cssText = 'padding:8px 12px; cursor:pointer';
                li.textContent = d.label ?? [d.subdistrict_name, d.district_name, d.city_name, d.province_name, d.zip_code].filter(Boolean).join(', ');
                li.onclick = () => pilihTujuan(d.id, li.textContent);
                daftar.appendChild(li);
            });
            daftar.style.display = data.length ? 'block' : 'none';
        }, 400);
    });

    async function pilihTujuan(id, label) {
        tujuanId.value = id;
        document.getElementById('tujuan_label').value = label;
        inputCari.value = label;
        daftar.style.display = 'none';
        select.disabled = true;
        select.innerHTML = '<option>Menghitung ongkir...</option>';

        const res = await fetch(`{{ route('ongkir.hitung') }}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ tujuan_id: String(id) }),
        });
        opsi = await res.json();

        select.innerHTML = '';
        if (!opsi.length) {
            select.innerHTML = '<option>Tidak ada layanan tersedia</option>';
            return;
        }
        select.add(new Option('-- Pilih layanan --', ''));
        opsi.forEach((o, i) =>
            select.add(new Option(`${o.name} ${o.service} - ${rp(o.cost)} (${o.etd})`, i)));
        select.disabled = false;
    }

    select.addEventListener('change', () => {
        const o = opsi[select.value];
        if (!o) return resetOngkir();
        document.getElementById('kurir').value = o.code;
        document.getElementById('layanan').value = o.service;
        document.getElementById('ongkir-teks').textContent = rp(o.cost);
        document.getElementById('total-teks').textContent = rp(subtotal + o.cost);
        btnBayar.disabled = false;
    });

    function resetOngkir() {
        document.getElementById('kurir').value = '';
        document.getElementById('layanan').value = '';
        document.getElementById('ongkir-teks').textContent = 'Pilih pengiriman';
        document.getElementById('total-teks').textContent = rp(subtotal);
        btnBayar.disabled = true;
    }
})();
</script>
@endsection