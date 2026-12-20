@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.create') }}
                    {{ trans('cruds.role.title_singular') }}
    </h2>

            @livewire('role.create')
        </x-ui.card>
@endsection