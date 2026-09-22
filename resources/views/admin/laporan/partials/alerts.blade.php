@if (session('sukses'))
    <div class="lpr-alert lpr-alert--ok" role="status">{{ session('sukses') }}</div>
@endif

@if ($errors->any())
    <div class="lpr-alert lpr-alert--err" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif