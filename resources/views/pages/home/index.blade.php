@extends('layouts.base')

@props([
    'colleges_points_rating' => [],
    'colleges_points_with_bonus_rating' => [],
    'users' => null,
])

@section('page.title', 'Главная')

@section('content')
    <div class="row">
        <div class="col col-md-6">
            <h3>Рейтинг по очкам без умножения на бонус</h3>
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Название колледжа</th>
                        <th scope="col">Очки</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($colleges_points_rating as $key => $college)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ $college['name'] }}</td>
                            <td>{{ $college['points'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="col col-md-6">
            <h3>Рейтинг по очкам c умножением на бонус</h3>
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Название колледжа</th>
                        <th scope="col">Очки</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($colleges_points_with_bonus_rating as $key => $college)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ $college['name'] }}</td>
                            <td>{{ $college['points'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @auth
            @if (Auth::user()->role_id == 1)
                <div class="col-12 mt-5">
                    <h3>Таблица аккаунтов</h3>
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Имя</th>
                                <th scope="col">Логин</th>
                                <th scope="col">Пароль</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @foreach ($users as $user)
                                <tr>
                                    <th scope="row">{{ $user['id'] }}</th>
                                    <td>{{ $user['name'] }}</td>
                                    <td>{{ $user['login'] }}</td>
                                    <td>{{ $user['open_password'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endauth
    </div>
@endsection
