@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.create') }}
                    {{ trans('cruds.permission.title_singular') }}
    </h2>

            @livewire('permission.create')
        </x-ui.card>
@endsection