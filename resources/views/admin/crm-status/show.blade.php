@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.crmStatus.title_singular') }}:
                    {{ trans('cruds.crmStatus.fields.id') }}
                    {{ $crmStatus->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.crmStatus.fields.id') }}
                            </th>
                            <td>
                                {{ $crmStatus->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmStatus.fields.name') }}
                            </th>
                            <td>
                                {{ $crmStatus->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('crm_status_edit')
                    <a href="{{ route('crm-statuses.edit', $crmStatus) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('crm-statuses.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
