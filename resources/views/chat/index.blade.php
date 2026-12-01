@extends('layouts.app')

@push('styles')
    @vite(['resources/css/chat.css'])
@endpush

@section('content')
<div class="chat-page"
     data-sender="customer"
     data-send-url="{{ route('chat.send') }}"
     data-fetch-url="{{ route('chat.fetch') }}"
     data-last-id="{{ $pesan->last()->id ?? 0 }}">

    <div class="chat-header">
        <h2>{{ __('chat.judul') }}</h2>
    </div>

    <div class="chat-body" id="chat-body">
        @foreach ($pesan as $p)
            <div class="chat-bubble {{ $p->sender === 'customer' ? 'bubble-kanan' : 'bubble-kiri' }}"
                 data-id="{{ $p->id }}">{{ $p->pesan }}</div>
        @endforeach
    </div>

    <form class="chat-form" id="chat-form" action="{{ route('chat.send') }}" method="POST">
        @csrf
        <input type="text" name="pesan" id="chat-input" placeholder="{{ __('chat.placeholder') }}" required autocomplete="off">
        <button type="submit">{{ __('chat.kirim') }}</button>
    </form>
</div>

<script src="{{ asset('js/chat.js') }}"></script>
@endsection