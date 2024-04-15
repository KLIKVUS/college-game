@extends('layouts.base')

@props([
    'college_boss' => [],
    'colleges_points_rating' => [],
    'colleges_points_with_bonus_rating' => [],
    'users' => null,
])

@section('page.title', 'Главная')

@section('content')
    <div class="row">
        <div class="col col-md-6">
            <h3>Общий рейтинг</h3>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th scope="col">Номер команды</th>
                        <th scope="col">Кол-во студентов</th>
                        <th scope="col">Кол-во чипов</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($colleges_points_rating as $key => $college)
                        <tr>
                            <td>
                                <a href="{{ route('colleges.show', ['college' => $college['id']]) }}">
                                    №{{ $college['name'] }}
                                </a>
                            </td>
                            <td>{{ $college['points'] }}</td>
                            <td>{{ $college['balance']['balance'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-group-divider">
                    <tr class="table-info">
                        <td class="fw-bold">Итоги команд:</td>
                        <td>{{ $colleges_points_rating->sum('points') }}</td>
                        <td>{{ $colleges_points_rating->sum('balance.balance') }}</td>
                    </tr>
                    @if (!empty($college_boss))
                        <tr class="table-group-divider table-warning">
                            <td>{{ $college_boss->name }}</td>
                            <td>{{ $college_boss->points }}</td>
                            <td>{{ $college_boss->balance->balance }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
        <div class="col col-md-6">
            <h3>Рейтинг с коэффициентом</h3>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th scope="col">Номер команды</th>
                        <th scope="col">Кол-во студентов</th>
                        <th scope="col">Кол-во чипов</th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($colleges_points_with_bonus_rating as $key => $college)
                        <tr>
                            <td>
                                <a href="{{ route('colleges.show', ['college' => $college->id]) }}">
                                    №{{ $college['name'] }}
                                </a>
                            </td>
                            <td>{{ $college['points'] }}</td>
                            <td>{{ $college['balance']['balance'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-group-divider">
                    <tr class="table-info">
                        <td class="fw-bold">Итоги команд:</td>
                        <td>{{ $colleges_points_with_bonus_rating->sum('points') }}</td>
                        <td>{{ $colleges_points_with_bonus_rating->sum('balance.balance') }}</td>
                    </tr>
                    @if (!empty($college_boss))
                        <tr class="table-group-divider table-warning">
                            <td>{{ $college_boss->name }}</td>
                            <td>{{ $college_boss->points_with_bonus }}</td>
                            <td>{{ $college_boss->balance->balance }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
        @auth
            @if (Auth::user()->role_id == 1)
                <div class="col-12 mt-5">
                    <h3>Таблица аккаунтов</h3>
                    <table class="table table-sm">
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
