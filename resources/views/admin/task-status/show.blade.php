@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.taskStatus.title_singular') }}:
                    {{ trans('cruds.taskStatus.fields.id') }}
                    {{ $taskStatus->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.taskStatus.fields.id') }}
                            </th>
                            <td>
                                {{ $taskStatus->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.taskStatus.fields.name') }}
                            </th>
                            <td>
                                {{ $taskStatus->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('task_status_edit')
                    <a href="{{ route('task-statuses.edit', $taskStatus) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('task-statuses.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
