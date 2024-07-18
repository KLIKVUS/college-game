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
            <table class="table table-responsive overflow-hidden rounded-2 align-middle caption-top">
                <caption class="text-bg-primary px-2">
                    <h3>Общий рейтинг</h3>
                </caption>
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
                                <img
                                    src="https://api.dicebear.com/8.x/icons/svg?seed=Kiki{{ $college['id'] }}&scale=80&radius=50"
                                    alt="college avatar"
                                    class="rounded-circle me-2"
                                    style="width: 2.5rem; height: 2.5rem;"
                                >
                                <a
                                    href="{{ route('colleges.show', ['college' => $college['id']]) }}"
                                    class="link-underline link-underline-opacity-0"
                                >
                                    {{ $college['name'] }}
                                </a>
                            </td>
                            <td>{{ $college['points'] }}</td>
                            <td>{{ $college['balance']['balance'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-group-divider">
                    <tr>
                        <td class="fw-bold">Итоги команд:</td>
                        <td>{{ $colleges_points_rating->sum('points') }}</td>
                        <td>{{ $colleges_points_rating->sum('balance.balance') }}</td>
                    </tr>
                    @if (!empty($college_boss))
                        <tr class="table-group-divider table-secondary">
                            <td>
                                <img
                                    src="https://api.dicebear.com/8.x/icons/svg?seed=Kiki{{ $college_boss->id }}&scale=80&radius=50"
                                    alt="college avatar"
                                    class="rounded-circle me-2"
                                    style="width: 2.5rem; height: 2.5rem;"
                                >
                                <a
                                    href="{{ route('colleges.show', ['college' => $college_boss->id]) }}"
                                    class="link-underline link-underline-opacity-0"
                                >
                                    Босс команд: {{ $college_boss->name }}
                                </a>
                            </td>
                            <td>{{ $college_boss->points }}</td>
                            <td>{{ $college_boss->balance->balance }}</td>
                        </tr>
                        <tr class="table-group-divider ">
                            <td class="fw-bold">Общие итоги:</td>
                            <td>{{ $colleges_points_rating->sum('points') + $college_boss->points }}</td>
                            <td>{{ $colleges_points_rating->sum('balance.balance') + $college_boss->balance->balance }}
                            </td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
        <div class="col col-md-6">
            <table class="table table-responsive overflow-hidden rounded-2 align-middle caption-top">
                <caption class="text-bg-primary px-2">
                    <h3>Рейтинг с коэффициентом</h3>
                </caption>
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
                                <img
                                    src="https://api.dicebear.com/8.x/icons/svg?seed=Kiki{{ $college['id'] }}&scale=80&radius=50"
                                    alt="college avatar"
                                    class="rounded-circle me-2"
                                    style="width: 2.5rem; height: 2.5rem;"
                                >
                                <a
                                    href="{{ route('colleges.show', ['college' => $college->id]) }}"
                                    class="link-underline link-underline-opacity-0"
                                >
                                    {{ $college['name'] }}
                                </a>
                            </td>
                            <td>{{ $college['points'] }}</td>
                            <td>{{ $college['balance']['balance'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-group-divider">
                    <tr>
                        <td class="fw-bold suka">Итоги команд:</td>
                        <td>{{ $colleges_points_with_bonus_rating->sum('points') }}</td>
                        <td>{{ $colleges_points_with_bonus_rating->sum('balance.balance') }}</td>
                    </tr>
                    @if (!empty($college_boss))
                        <tr class="table-group-divider table-secondary">
                            <td>
                                <img
                                    src="https://api.dicebear.com/8.x/icons/svg?seed=Kiki{{ $college_boss->id }}&scale=80&radius=50"
                                    alt="college avatar"
                                    class="rounded-circle me-2"
                                    style="width: 2.5rem; height: 2.5rem;"
                                >
                                <a
                                    href="{{ route('colleges.show', ['college' => $college_boss->id]) }}"
                                    class="link-underline link-underline-opacity-0"
                                >
                                    Босс команд: {{ $college_boss->name }}
                                </a>
                            </td>
                            <td>{{ $college_boss->points_with_bonus }}</td>
                            <td>{{ $college_boss->balance->balance }}</td>
                        </tr>
                        <tr class="table-group-divider ">
                            <td class="fw-bold">Общие итоги:</td>
                            <td>{{ $colleges_points_with_bonus_rating->sum('points') + $college_boss->points }}</td>
                            <td>{{ $colleges_points_with_bonus_rating->sum('balance.balance') + $college_boss->balance->balance }}
                            </td>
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
