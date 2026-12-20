@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.crmNote.title_singular') }}:
                    {{ trans('cruds.crmNote.fields.id') }}
                    {{ $crmNote->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.crmNote.fields.id') }}
                            </th>
                            <td>
                                {{ $crmNote->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmNote.fields.customer') }}
                            </th>
                            <td>
                                @if($crmNote->customer)
                                    <span class="badge badge-ghost">{{ $crmNote->customer->first_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmNote.fields.note') }}
                            </th>
                            <td>
                                {{ $crmNote->note }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('crm_note_edit')
                    <a href="{{ route('crm-notes.edit', $crmNote) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('crm-notes.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
