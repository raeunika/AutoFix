@extends('layouts.admin')

@push('styles')
    @vite(['resources/css/chat.css'])
@endpush

@section('content')
<div class="admin-chat">
    <aside class="admin-chat-list">
        <h3>{{ __('admin-chat.daftar_pelanggan') }}</h3>

        @forelse ($daftarPelanggan as $u)
            <a href="{{ route('admin.chat.index', $u->id) }}"
               class="admin-chat-item {{ optional($customer)->id === $u->id ? 'aktif' : '' }}">
                <span>{{ $u->name }}</span>
                @if ($u->unread_count > 0)
                    <span class="badge-unread">{{ $u->unread_count }}</span>
                @endif
            </a>
        @empty
            <p class="kosong">{{ __('admin-chat.belum_ada_pelanggan') }}</p>
        @endforelse
    </aside>

    <section class="admin-chat-panel">
        @if ($customer)
            <div class="chat-page"
                 data-sender="admin"
                 data-send-url="{{ route('admin.chat.send', $customer->id) }}"
                 data-fetch-url="{{ route('admin.chat.fetch', $customer->id) }}"
                 data-last-id="{{ $pesan->last()->id ?? 0 }}">

                <div class="chat-header">
                    <h2>{{ $customer->name }}</h2>
                </div>

                <div class="chat-body" id="chat-body">
                    @foreach ($pesan as $p)
                        <div class="chat-bubble {{ $p->sender === 'admin' ? 'bubble-kanan' : 'bubble-kiri' }}"
                             data-id="{{ $p->id }}">{{ $p->pesan }}</div>
                    @endforeach
                </div>

                <form class="chat-form" id="chat-form" action="{{ route('admin.chat.send', $customer->id) }}" method="POST">
                    @csrf
                    <input type="text" name="pesan" id="chat-input" placeholder="{{ __('chat.placeholder') }}" required autocomplete="off">
                    <button type="submit">{{ __('chat.kirim') }}</button>
                </form>
            </div>
        @else
            <p class="kosong">{{ __('admin-chat.pilih_pelanggan') }}</p>
        @endif
    </section>
</div>

<script src="{{ asset('js/chat.js') }}"></script>
@endsection