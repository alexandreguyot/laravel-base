@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.create') }}
                    {{ trans('cruds.product.title_singular') }}
    </h2>

            @livewire('product.create')
        </x-ui.card>
@endsection