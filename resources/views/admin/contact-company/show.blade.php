@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.contactCompany.title_singular') }}:
                    {{ trans('cruds.contactCompany.fields.id') }}
                    {{ $contactCompany->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contactCompany.fields.id') }}
                            </th>
                            <td>
                                {{ $contactCompany->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactCompany.fields.company_name') }}
                            </th>
                            <td>
                                {{ $contactCompany->company_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactCompany.fields.company_address') }}
                            </th>
                            <td>
                                {{ $contactCompany->company_address }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactCompany.fields.company_website') }}
                            </th>
                            <td>
                                {{ $contactCompany->company_website }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactCompany.fields.company_email') }}
                            </th>
                            <td>
                                {{ $contactCompany->company_email }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('contact_company_edit')
                    <a href="{{ route('contact-companies.edit', $contactCompany) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('contact-companies.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
