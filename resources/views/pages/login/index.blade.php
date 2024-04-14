@extends('layouts.base')

@section('page.title', _('Авторизация'))

@section('content')
    <div class="row">
        <x-form.small name="Авторизация">
            <x-form.index method="POST" :action="route('login.store')" btnText="Войти">
                <div class="mb-3">
                    <label for="login" class="form-label">Логин:</label>
                    <input type="text" name="login" value="{{ request()->old('login') }}" class="form-control"
                        id="login" autofocus required />
                    <x-error.text name="login" />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Пароль:</label>
                    <input type="password" name="password" class="form-control" id="password" minlength="6"
                        required>
                    <x-error.text name="password" />
                </div>
            </x-form.index>
        </x-form.small>
    </div>
@endsection
