<div class="card mb-3">
    <div class="card-body">
        <a href="{{ route('games.show', $game->id) }}">
            <h2 class="h6">
                {{ $game->name }}
            </h2>

            <div class="small text-muted">
                Дата публикации: {{ $game->published_at?->format('d-m-Y') }}
            </div>
        </a>
    </div>
</div>
