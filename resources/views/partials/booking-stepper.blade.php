<div class="booking-steps">
    @foreach ($stepList as $index => $step)
        <div class="step-item">
            <div class="step-icon {{ $step['aktif'] ? 'step-icon-active' : ($step['selesai'] ? 'step-icon-done' : '') }}">
                {!! $step['icon'] !!}
            </div>
            <span class="step-label {{ $step['aktif'] ? 'step-label-active' : '' }}">{{ __('booking.' . $step['label_key']) }}</span>
        </div>
        @if (!$loop->last)
            <div class="step-connector"></div>
        @endif
    @endforeach
</div>