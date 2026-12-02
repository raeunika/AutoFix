@auth
@if (auth()->user()->role === 'pelanggan')
    @vite('resources/css/chat-widget.css')

    <div id="chat-widget"
         data-send-url="{{ route('chat.send') }}"
         data-fetch-url="{{ route('chat.fetch') }}"
         data-csrf="{{ csrf_token() }}">

        <div id="cw-panel" hidden>
            <div class="cw-header">
                <div>
                    <strong>{{ __('chat.judul') }}</strong>
                    <small>{{ __('chat.subjudul') }}</small>
                </div>
                <button type="button" id="cw-close" aria-label="Tutup">✕</button>
            </div>

            <div class="cw-body" id="cw-body">
                <p class="cw-kosong">{{ __('chat.kosong') }}</p>
            </div>

            <form class="cw-form" id="cw-form">
                <input type="text" id="cw-input" placeholder="{{ __('chat.placeholder') }}"
                       maxlength="1000" autocomplete="off" required>
                <button type="submit">{{ __('chat.kirim') }}</button>
            </form>
        </div>

        <button type="button" id="cw-toggle" aria-label="Chat">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span id="cw-badge" hidden></span>
        </button>
    </div>

    <script src="{{ asset('js/chat-widget.js') }}" defer></script>
@endif
@endauth