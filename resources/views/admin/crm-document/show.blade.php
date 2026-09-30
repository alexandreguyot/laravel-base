@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.crmDocument.title_singular') }}:
                    {{ trans('cruds.crmDocument.fields.id') }}
                    {{ $crmDocument->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.crmDocument.fields.id') }}
                            </th>
                            <td>
                                {{ $crmDocument->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmDocument.fields.customer') }}
                            </th>
                            <td>
                                @if($crmDocument->customer)
                                    <span class="badge badge-ghost">{{ $crmDocument->customer->first_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmDocument.fields.document_file') }}
                            </th>
                            <td>
                                @foreach($crmDocument->document_file as $key => $entry)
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
                                {{ trans('cruds.crmDocument.fields.name') }}
                            </th>
                            <td>
                                {{ $crmDocument->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('crm_document_edit')
                    <a href="{{ route('crm-documents.edit', $crmDocument) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('crm-documents.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
