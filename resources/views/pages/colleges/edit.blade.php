@extends('layouts.base')

@section('page.title', __('Изменение колледжа'))

@section('content')
    <div class="row">
        <x-college.form name="Изменение колледжа" method="PUT" :action="route('colleges.edit')" btnText="Изменить" />
    </div>
@endsection
