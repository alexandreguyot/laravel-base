@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.userAlert.title_singular') }}:
                    {{ trans('cruds.userAlert.fields.id') }}
                    {{ $userAlert->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.userAlert.fields.id') }}
                            </th>
                            <td>
                                {{ $userAlert->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.userAlert.fields.message') }}
                            </th>
                            <td>
                                {{ $userAlert->message }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.userAlert.fields.link') }}
                            </th>
                            <td>
                                {{ $userAlert->link }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.userAlert.fields.users') }}
                            </th>
                            <td>
                                @foreach($userAlert->users as $key => $entry)
                                    <span class="badge badge-ghost">{{ $entry->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('user_alert_edit')
                    <a href="{{ route('user-alerts.edit', $userAlert) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('user-alerts.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
