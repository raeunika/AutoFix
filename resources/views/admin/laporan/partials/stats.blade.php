{{-- Kartu ringkasan. Butuh: $stats = [['label', 'value', 'sub' (opsional), 'icon'], ...] --}}
<div class="lpr-stat-grid">
    @foreach ($stats as $stat)
        <div class="lpr-stat-card">
            <div class="lpr-stat-top">
                <span class="lpr-stat-label">{{ $stat['label'] }}</span>
                <span class="lpr-stat-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        @switch($stat['icon'])
                            @case('box')
                                <path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/>
                                @break
                            @case('calendar')
                                <rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/>
                                @break
                            @case('trend')
                                <path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>
                                @break
                            @case('user-plus')
                                <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/>
                                @break
                            @case('users')
                                <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                                @break
                            @case('check')
                                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path d="M22 4L12 14.01l-3-3"/>
                                @break
                            @case('alert')
                                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><path d="M12 9v4M12 17h.01"/>
                                @break
                            @case('wallet')
                                <rect x="2" y="6" width="20" height="14" rx="2"/><path d="M2 10h20M16 15h2"/>
                                @break
                            @case('briefcase')
                                <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                                @break
                        @endswitch
                    </svg>
                </span>
            </div>
            <div class="lpr-stat-value">{{ $stat['value'] }}</div>
            @if (!empty($stat['sub']))
                <div class="lpr-stat-sub">{{ $stat['sub'] }}</div>
            @endif
        </div>
    @endforeach
</div>