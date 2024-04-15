@extends('layouts.base')

@props([
    'colleges' => null,
    'teams_points' => null,
])

@section('page.title', __('Список колледжей'))

@section('content')
    @if ($colleges)
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            @foreach ($colleges as $college)
                <div class="col">
                    <div class="card h-100">
                        <div class="row g-0 h-100">
                            <div class="col-sm-4 overflow-hidden d-flex justify-content-center">
                                <img
                                    src="https://api.dicebear.com/8.x/icons/svg?seed=Kiki{{ $college['id'] }}&scale=50"
                                    class="object-fit-contain rounded-start h-100"
                                    alt="college avatar"
                                >
                            </div>
                            <div class="col-sm-8">
                                <div class="row h-100">
                                    <div class="col">
                                        <div class="card-body">
                                            <h5 class="card-title">Название: {{ $college['name'] }}</h5>
                                            <p class="card-text">Директор: {{ $college['director']['name'] }}</p>
                                            <div class="row g-1">
                                                <div class="col-12 col-md-auto">
                                                    <span class="badge text-bg-secondary fs-6">Студенты:
                                                        {{ array_key_exists($college['team_id'], $teams_points) ? intval($teams_points[$college['team_id']]) : 0 }}</span>
                                                </div>
                                                <div class="col-12 col-md-auto">
                                                    <span class="badge text-bg-secondary fs-6">Коэффициент:
                                                        {{ $college->improvementsBonus }}</span>
                                                </div>
                                                <div class="col-12 col-md-auto">
                                                    <span class="badge text-bg-secondary fs-6">Ремонтные чипы:
                                                        {{ $college['balance']['balance'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col mt-auto">
                                        <a
                                            href="{{ route('colleges.show', ['college' => $college['id']]) }}"
                                            class="card-body text-bg-primary nav-link text-center fw-bold rounded-bottom rounded-start-0"
                                        >Подробнее</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>Список пуст ;(</p>
    @endif

    @auth
        @if (Auth::user()->role_id == 1)
            <div class="text-bg-primary rounded text-center mt-4 p-1">
                <a
                    href="{{ route('colleges.create') }}"
                    class="nav-link"
                >Создать колледж</a>
            </div>
        @endif
    @endauth
@endsection
