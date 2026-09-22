@extends('layouts.admin')

@section('title', __('kasir.judul_halaman'))

@push('styles')
    @vite('resources/css/admin/kasir.css')
@endpush

@section('content')

    <p class="admin-breadcrumb">Admin / <span>{{ __('kasir.breadcrumb') }}</span></p>
    <h1 class="admin-title">{{ __('kasir.judul') }}</h1>
    <p class="admin-subtitle">{{ __('kasir.subjudul') }}</p>

    <div id="kasir-error" class="alert-error kasir-error-hidden"></div>

    <div class="kasir-grid">
        <section class="kartu kasir-kolom-produk">
            <div class="cari-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="input-cari-produk" class="cari-input" placeholder="{{ __('kasir.cari_placeholder') }}">
            </div>

            <div id="daftar-produk" class="daftar-produk"></div>
        </section>

        <section class="kartu kasir-kolom-keranjang">
            <h2 class="kartu-judul">{{ __('kasir.keranjang') }}</h2>

            <div id="daftar-keranjang" class="daftar-keranjang">
                <p id="keranjang-kosong" class="keranjang-kosong">{{ __('kasir.keranjang_kosong') }}</p>
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('kasir.nama_pembeli') }}</label>
                <input type="text" id="input-nama-pembeli" class="form-input" placeholder="{{ __('kasir.pelanggan_umum') }}">
            </div>

            <div class="form-group">
                <label class="form-label">{{ __('kasir.metode_bayar') }}</label>
                <div class="metode-bayar-pilihan">
                    <label class="metode-opsi">
                        <input type="radio" name="metode_bayar" value="tunai" checked>
                        <span>{{ __('kasir.tunai') }}</span>
                    </label>
                    <label class="metode-opsi">
                        <input type="radio" name="metode_bayar" value="qris">
                        <span>{{ __('kasir.qris') }}</span>
                    </label>
                </div>
            </div>

            <div id="blok-tunai" class="form-group">
                <label class="form-label">{{ __('kasir.uang_dibayar') }}</label>
                <input type="number" id="input-uang-dibayar" min="0" class="form-input">
                <p class="kasir-kembalian">{{ __('kasir.kembalian') }}: <span id="teks-kembalian">Rp 0</span></p>
            </div>

            <div class="kasir-total-box">
                <span>{{ __('kasir.total') }}</span>
                <span id="teks-total">Rp 0</span>
            </div>

            <button type="button" id="btn-bayar" class="btn-bayar" disabled>{{ __('kasir.bayar') }}</button>
        </section>
    </div>

    <form id="form-kasir" action="{{ route('admin.kasir.store') }}" method="POST" class="kasir-form-tersembunyi">
        @csrf
        <input type="hidden" name="nama_pembeli" id="hidden-nama-pembeli">
        <input type="hidden" name="metode_bayar" id="hidden-metode-bayar">
        <input type="hidden" name="uang_dibayar" id="hidden-uang-dibayar">
        <div id="hidden-item-container"></div>
    </form>

@endsection

@push('scripts')
<script>
    const teksMataUang = (angka) => 'Rp ' + angka.toLocaleString('id-ID');
    const urlCari = @js(route('admin.kasir.cari'));

    let keranjang = [];

    const elDaftarProduk = document.getElementById('daftar-produk');
    const elDaftarKeranjang = document.getElementById('daftar-keranjang');
    const elKeranjangKosong = document.getElementById('keranjang-kosong');
    const elTeksTotal = document.getElementById('teks-total');
    const elTeksKembalian = document.getElementById('teks-kembalian');
    const elBlokTunai = document.getElementById('blok-tunai');
    const elInputUangDibayar = document.getElementById('input-uang-dibayar');
    const elBtnBayar = document.getElementById('btn-bayar');
    const elErrorBox = document.getElementById('kasir-error');

    let timerCari = null;
    document.getElementById('input-cari-produk').addEventListener('input', function () {
        clearTimeout(timerCari);
        const kata = this.value;
        timerCari = setTimeout(() => cariProduk(kata), 300);
    });

    function cariProduk(kata) {
        if (kata.length < 2) {
            elDaftarProduk.innerHTML = '';
            return;
        }

        fetch(urlCari + '?q=' + encodeURIComponent(kata))
            .then((res) => res.json())
            .then((data) => tampilkanProduk(data));
    }

    function tampilkanProduk(daftar) {
        elDaftarProduk.innerHTML = '';

        daftar.forEach((produk) => {
            const kartu = document.createElement('button');
            kartu.type = 'button';
            kartu.className = 'produk-item';
            kartu.innerHTML = `
                <span class="produk-nama">${produk.nama}</span>
                <span class="produk-harga">${teksMataUang(produk.harga)}</span>
                <span class="produk-stok">{{ __('kasir.stok') }}: ${produk.stok}</span>
            `;
            kartu.addEventListener('click', () => tambahKeKeranjang(produk));
            elDaftarProduk.appendChild(kartu);
        });
    }

    function tambahKeKeranjang(produk) {
        const ada = keranjang.find((baris) => baris.id === produk.id);

        if (ada) {
            if (ada.qty < produk.stok) {
                ada.qty += 1;
            }
        } else {
            keranjang.push({ id: produk.id, nama: produk.nama, harga: produk.harga, stok: produk.stok, qty: 1 });
        }

        renderKeranjang();
    }

    function ubahQty(id, perubahan) {
        const baris = keranjang.find((item) => item.id === id);
        if (!baris) return;

        baris.qty += perubahan;

        if (baris.qty <= 0) {
            keranjang = keranjang.filter((item) => item.id !== id);
        } else if (baris.qty > baris.stok) {
            baris.qty = baris.stok;
        }

        renderKeranjang();
    }

    function renderKeranjang() {
        elDaftarKeranjang.querySelectorAll('.keranjang-item').forEach((el) => el.remove());
        elKeranjangKosong.style.display = keranjang.length ? 'none' : 'block';

        keranjang.forEach((baris) => {
            const subtotal = baris.harga * baris.qty;
            const item = document.createElement('div');
            item.className = 'keranjang-item';
            item.innerHTML = `
                <div class="keranjang-item-info">
                    <span class="keranjang-item-nama">${baris.nama}</span>
                    <span class="keranjang-item-harga">${teksMataUang(baris.harga)}</span>
                </div>
                <div class="keranjang-item-qty">
                    <button type="button" class="btn-qty" data-aksi="kurang">-</button>
                    <span>${baris.qty}</span>
                    <button type="button" class="btn-qty" data-aksi="tambah">+</button>
                </div>
                <span class="keranjang-item-subtotal">${teksMataUang(subtotal)}</span>
            `;
            item.querySelector('[data-aksi="kurang"]').addEventListener('click', () => ubahQty(baris.id, -1));
            item.querySelector('[data-aksi="tambah"]').addEventListener('click', () => ubahQty(baris.id, 1));
            elDaftarKeranjang.appendChild(item);
        });

        hitungTotal();
    }

    function hitungTotal() {
        const total = keranjang.reduce((jumlah, baris) => jumlah + baris.harga * baris.qty, 0);
        elTeksTotal.textContent = teksMataUang(total);
        hitungKembalian(total);
        elBtnBayar.disabled = keranjang.length === 0;
        return total;
    }

    function hitungKembalian(total) {
        const dibayar = parseInt(elInputUangDibayar.value) || 0;
        const kembalian = dibayar - total;
        elTeksKembalian.textContent = teksMataUang(kembalian > 0 ? kembalian : 0);
    }

    elInputUangDibayar.addEventListener('input', () => hitungKembalian(hitungTotal()));

    document.querySelectorAll('input[name="metode_bayar"]').forEach((radio) => {
        radio.addEventListener('change', function () {
            elBlokTunai.style.display = this.value === 'tunai' ? 'block' : 'none';
        });
    });

    elBtnBayar.addEventListener('click', function () {
        const total = hitungTotal();
        const metodeBayar = document.querySelector('input[name="metode_bayar"]:checked').value;
        const uangDibayar = parseInt(elInputUangDibayar.value) || 0;

        elErrorBox.classList.add('kasir-error-hidden');

        if (metodeBayar === 'tunai' && uangDibayar < total) {
            elErrorBox.textContent = @js(__('kasir.uang_kurang'));
            elErrorBox.classList.remove('kasir-error-hidden');
            return;
        }

        document.getElementById('hidden-nama-pembeli').value = document.getElementById('input-nama-pembeli').value;
        document.getElementById('hidden-metode-bayar').value = metodeBayar;
        document.getElementById('hidden-uang-dibayar').value = metodeBayar === 'tunai' ? uangDibayar : '';

        const container = document.getElementById('hidden-item-container');
        container.innerHTML = '';
        keranjang.forEach((baris, index) => {
            container.innerHTML += `
                <input type="hidden" name="item[${index}][id]" value="${baris.id}">
                <input type="hidden" name="item[${index}][qty]" value="${baris.qty}">
            `;
        });

        document.getElementById('form-kasir').submit();
    });
</script>
@endpush