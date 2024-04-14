@if ($alert = session()->pull('alert'))
    <div class="alert alert-{{ $alert['type'] }} m-0 rounded-0 text-center small" role="alert">
        <div class="container">
            {{ $alert['text'] }}
        </div>
    </div>
@endif
