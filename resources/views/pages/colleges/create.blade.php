@extends('layouts.base')

@section('page.title', __('Создание колледжа'))

@section('content')
    <div class="row">
        <x-college.form name="Создание колледжа" method="POST" :action="route('colleges.store')" btnText="Сохранить" />
    </div>
@endsection
