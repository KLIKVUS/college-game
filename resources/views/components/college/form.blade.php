@props(['college' => null])

<x-form.normal {{ $attributes }}>
    <x-form.index {{ $attributes }}>
        <div class="mb-3 col-12">
            <div class="row">
                <div class="mb-3 col-6">
                    <label for="login" class="form-label">Название колледжа:</label>
                    <input type="text" name="name" value="{{ old('name') ?: $college->name ?? '' }}" class="form-control"
                        id="login" required>
                </div>
                
                <div class="mb-3 col-3">
                    <label for="team_id" class="form-label">ID команды колледжа:</label>
                    <input type="number" name="team_id" value="{{ old('team_id') ?: $college->team_id ?? '' }}" class="form-control"
                        id="team_id" required>
                </div>

                <div class="mb-3 col-3">
                    <label for="director_name" class="form-label">ФИО директора:</label>
                    <input type="text" name="director_name"
                        value="{{ old('director_name') ?: $college->director->name ?? '' }}" class="form-control"
                        id="director_name" required>
                </div>
            </div>
        </div>
    </x-form.index>
</x-form.normal>
