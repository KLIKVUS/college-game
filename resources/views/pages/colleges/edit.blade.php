@extends('layouts.base')

@section('page.title', __('Изменение колледжа'))

@props(['college' => null])

@section('content')
    <div class="row">
        <x-college.form name="Изменение колледжа" method="PUT" :action="route('colleges.update', ['college' => $college->id])" btnText="Изменить" :college="$college" />
    </div>
@endsection
