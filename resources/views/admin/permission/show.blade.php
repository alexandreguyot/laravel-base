@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.permission.title_singular') }}:
                    {{ trans('cruds.permission.fields.id') }}
                    {{ $permission->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.permission.fields.id') }}
                            </th>
                            <td>
                                {{ $permission->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.permission.fields.title') }}
                            </th>
                            <td>
                                {{ $permission->title }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('permission_edit')
                    <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
