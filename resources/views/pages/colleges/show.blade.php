@extends('layouts.base')

@props([
    'college' => null,
    'college_director_name' => null,
    'college_balance' => null,
    'college_improvements_list' => [],
    'college_improvements_id' => [],
    'store_products' => [],
    'college_purchase_id' => [],
    'team_points' => null,
    'college_balance_log' => [],
])

@section('page.title', $college ? $college['name'] : _('Страница колледжа'))

@section('content')
    @if ($college)
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Информациия о колледже</div>
                    <div class="card-body">
                        <h1>Название: {{ $college['name'] }}</h1>
                        <p>Директор: {{ $college_director_name }}</p>
                        <div class="row g-1">
                            <div class="col-12 col-md-auto">
                                <span class="badge text-bg-secondary fs-6 w-100">Студенты: {{ $team_points }}</span>
                            </div>
                            <div class="col-12 col-md-auto">
                                <span class="badge text-bg-secondary fs-6 w-100">Коэффициент:
                                    {{ $college->improvementsBonus }}</span>
                            </div>
                            <div class="col=12 col-md-auto">
                                <span class="badge text-bg-secondary fs-6 w-100">Ремонтные чипы:
                                    {{ $college_balance }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @auth
                @if (Auth::user()->role_id == 1 or Auth::user()->role_id == 2)
                    <div class="col-md">
                        <div class="card h-100">
                            <div class="card-header text-bg-danger">Управление ремонтными чипами</div>
                            <div class="card-body">
                                <x-error.list />
                                <x-form.index
                                    :action="route('colleges.balance.update', ['college' => $college['id']])"
                                    method="PUT"
                                    btnText="Отправить"
                                    btnType="danger"
                                >
                                    <div class="mb-3">
                                        <label
                                            for="sum"
                                            class="form-label"
                                        >Сумма</label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="sum"
                                            name="sum"
                                            min="1"
                                        >
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Тип операции</label>
                                        <select
                                            class="form-select"
                                            aria-label="Default select example"
                                            name="operation_type"
                                        >
                                            <option
                                                selected
                                                value="0"
                                            >Начислить</option>
                                            <option value="1">Списать</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for="reason"
                                            class="form-label"
                                        >Причина</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="reason"
                                            name="reason"
                                        >
                                        <div class="form-text">Пример: За успешно пройденное задание</div>
                                    </div>
                                </x-form.index>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
            {{-- <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">Магазин</div>
                    <ul class="list-group list-group-flush h-100 justify-content-between">
                        @foreach ($store_products as $product)
                            <li class="list-group-item align-items-center h-100">
                                <div class="row align-items-center h-100">
                                    <div class="col-auto col-md">
                                        <p class="mb-0">Название: {{ $product['name'] }}</p>
                                        <small>Описание: {{ $product['description'] }}</small>
                                    </div>
                                    @if (in_array($product['id'], $college_purchase_id))
                                        <div class="col-12 col-md-auto mt-3 mt-md-0">
                                            <div class="rounded px-3 py-2 text-bg-success w-100">Куплено</div>
                                        </div>
                                    @else
                                        @auth
                                            @if (Auth::user()->id == $college['director_id'] or Auth::user()->role_id == 1)
                                                <div class="col-12 col-md-auto mt-3 mt-md-0">
                                                    <x-form.index
                                                        :action="route('colleges.purchase.store', [
                                                            'college' => $college['id'],
                                                        ])"
                                                        method="PUT"
                                                        btnText="Купить за {{ $product['cost'] }}"
                                                        btnType="primary"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="product_id"
                                                            value="{{ $product['id'] }}"
                                                        >
                                                    </x-form.index>
                                                </div>
                                            @endif
                                            @if (Auth::user()->role_id == 1)
                                                <div class="col-auto">
                                                    <x-form.index
                                                        :action="route('colleges.improvements.store', [
                                                            'college' => $college['id'],
                                                        ])"
                                                        method="PUT"
                                                        btnText="Забрать"
                                                        btnType="danger"
                                                    >
                                                        <input
                                                            type="hidden"
                                                            name="improvement_id"
                                                            value="{{ 1 }}"
                                                        >
                                                    </x-form.index>
                                                </div>
                                            @endif
                                        @endauth
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div> --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">История начисления/списания чипов</div>
                    <ul
                        class="list-group list-group-flush justify-content-between overflow-y-auto"
                        style="height: 25rem"
                    >
                        @foreach ($college_balance_log as $log)
                            <li class="list-group-item align-items-center h-100">
                                <div class="row align-items-center h-100">
                                    <div class="col-auto col-md">
                                        <p class="mb-0">Тип операции:
                                            {{ $log['operation_type'] ? 'списание' : 'начисление' }}</p>
                                        <small>Кол-во чипов: {{ $log['sum'] }}</small>
                                        <br>
                                        <small>Причина: {{ $log['reason'] }}</small>
                                        <br>
                                        <small>Дата: {{ $log->created_at->format('d.m.y') }}</small>
                                    </div>
                                </div>
                            </li>
                        @endforeach

                        @if (empty($college_balance_log))
                            <li class="list-group-item align-items-center h-100">
                                <p>Сейчас тут пусто, но совсем скоро вы все увидите )</p>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="card h-100">
                    <div class="card-header">Здания колледжа</div>
                    <ul
                        class="list-group list-group-flush justify-content-between overflow-y-auto"
                        style="height: 25rem"
                    >
                        @foreach ($college_improvements_list as $improvement)
                            @php
                                $college_improvement_count =
                                    array_count_values($college_improvements_id)[$improvement['id']] ?? 0;
                                $improvement_transaction_limit = $improvement['transaction_limit'];
                            @endphp

                            <li class="list-group-item align-items-center h-100">
                                <div class="row align-items-center h-100">
                                    <div class="col-auto col-md">
                                        <p class="mb-0">Название: {{ $improvement['name'] }}</p>
                                        <p class="mb-1">
                                            {{ $college_improvement_count ? 'Построено: ' . $college_improvement_count . 'шт.' : '' }}
                                        </p>
                                        <small>Краткое описание: Даёт коэффициент x{{ $improvement['points_bonus'] }} к
                                            студентам, которые были привлечены колледжем.</small>
                                        <br>
                                        <small>Лимит: {{ $improvement_transaction_limit }}шт.</small>
                                        <br>
                                        <small>Описание: {{ $improvement['description'] }}</small>
                                    </div>
                                    <div class="col-12 col-lg-auto mt-3 mt-md-0 row flex-column g-2 text-center">
                                        @if ($improvement_transaction_limit <= $college_improvement_count)
                                            <div class="col">
                                                <div class="rounded px-3 py-2 text-bg-success w-100">Максимум</div>
                                            </div>
                                        @else
                                            @auth
                                                @if (Auth::user()->id == $college['director_id'] or Auth::user()->role_id == 1)
                                                    <div class="col-auto">
                                                        <x-form.index
                                                            :action="route('colleges.improvements.store', [
                                                                'college' => $college['id'],
                                                            ])"
                                                            method="PUT"
                                                            btnText="Построить за {{ $improvement['cost'] }}"
                                                            btnType="primary"
                                                        >
                                                            <input
                                                                type="hidden"
                                                                name="improvement_id"
                                                                value="{{ $improvement['id'] }}"
                                                            >
                                                        </x-form.index>
                                                    </div>
                                                @endif
                                            @endauth
                                        @endif

                                        @if (in_array($improvement['id'], $college_improvements_id))
                                            @auth
                                                @if (Auth::user()->role_id == 1)
                                                    <div class="col-auto">
                                                        <x-form.index
                                                            :action="route('colleges.improvements.disable', [
                                                                'college' => $college['id'],
                                                                'improvement' => array_search(
                                                                    $improvement['id'],
                                                                    $college_improvements_id,
                                                                ),
                                                            ])"
                                                            method="POST"
                                                            btnText="Забрать"
                                                            btnType="danger"
                                                        />
                                                    </div>
                                                @endif
                                            @endauth
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        @auth
            @if (Auth::user()->role_id == 1)
                <a
                    href="{{ route('colleges.edit', ['college' => $college->id]) }}"
                    class="btn btn-primary w-100 mb-3"
                >Изменить колледж</a>
                <x-form.index
                    :action="route('colleges.destroy', ['college' => $college['id']])"
                    method="DELETE"
                    btnText="Удалить колледж"
                    btnType="danger"
                />
            @endif
        @endauth
    @else
        <p>Такого колледжа не существует ;(</p>
        <a href="{{ route('colleges.destroy') }}">К списку колледжей</a>
    @endif
@endsection
