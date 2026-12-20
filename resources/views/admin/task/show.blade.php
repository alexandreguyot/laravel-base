@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.task.title_singular') }}:
                    {{ trans('cruds.task.fields.id') }}
                    {{ $task->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.id') }}
                            </th>
                            <td>
                                {{ $task->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.name') }}
                            </th>
                            <td>
                                {{ $task->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.description') }}
                            </th>
                            <td>
                                {{ $task->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.status') }}
                            </th>
                            <td>
                                @if($task->status)
                                    <span class="badge badge-ghost">{{ $task->status->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.tag') }}
                            </th>
                            <td>
                                @foreach($task->tag as $key => $entry)
                                    <span class="badge badge-ghost">{{ $entry->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.attachment') }}
                            </th>
                            <td>
                                @foreach($task->attachment as $key => $entry)
                                    <a class="link link-primary" href="{{ $entry['url'] }}">
                                        <i class="far fa-file">
                                        </i>
                                        {{ $entry['file_name'] }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.due_date') }}
                            </th>
                            <td>
                                {{ $task->due_date }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.task.fields.assigned_to') }}
                            </th>
                            <td>
                                @if($task->assignedTo)
                                    <span class="badge badge-ghost">{{ $task->assignedTo->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('task_edit')
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
