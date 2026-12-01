@extends('layouts.app')

@section('title', __('checkout.judul_bayar'))

@section('content')
    <div class="min-h-[70vh] flex flex-col items-center justify-center gap-4 px-6 text-center">
        <div class="w-10 h-10 rounded-full border-4 border-slate-200 border-t-[#576898] animate-spin"></div>
        <p class="text-slate-600">{{ __('checkout.menyiapkan_pembayaran') }}</p>
    </div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    const urlSelesai = @js(route('checkout.selesai', $pesanan));

    window.snap.pay(@js($snapToken), {
        onSuccess: function () {
            fetch(urlSelesai, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': @js(csrf_token()),
                    'Content-Type': 'application/json',
                },
            }).then(() => {
                window.location.href = @js(route('produk'));
            });
        },
        onPending: function () {
            window.location.href = @js(route('produk'));
        },
        onError: function () {
            alert(@js(__('checkout.pembayaran_gagal')));
            window.location.href = @js(route('checkout.index'));
        },
        onClose: function () {
            window.location.href = @js(route('checkout.index'));
        },
    });
</script>
@endpush