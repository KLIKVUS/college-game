@if ($errors->any())
    <div class="mb-3">
        <ul class="list-group small">
            @foreach ($errors->all() as $message)
                <li class="list-group-item list-group-item-danger">{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
