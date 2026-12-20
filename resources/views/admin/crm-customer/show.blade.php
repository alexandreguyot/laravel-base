@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.crmCustomer.title_singular') }}:
                    {{ trans('cruds.crmCustomer.fields.id') }}
                    {{ $crmCustomer->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.id') }}
                            </th>
                            <td>
                                {{ $crmCustomer->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.first_name') }}
                            </th>
                            <td>
                                {{ $crmCustomer->first_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.last_name') }}
                            </th>
                            <td>
                                {{ $crmCustomer->last_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.status') }}
                            </th>
                            <td>
                                @if($crmCustomer->status)
                                    <span class="badge badge-ghost">{{ $crmCustomer->status->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.email') }}
                            </th>
                            <td>
                                <a class="link link-primary" href="mailto:{{ $crmCustomer->email }}">
                                    <i class="far fa-envelope fa-fw">
                                    </i>
                                    {{ $crmCustomer->email }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.phone') }}
                            </th>
                            <td>
                                {{ $crmCustomer->phone }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.address') }}
                            </th>
                            <td>
                                {{ $crmCustomer->address }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.skype') }}
                            </th>
                            <td>
                                {{ $crmCustomer->skype }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.website') }}
                            </th>
                            <td>
                                {{ $crmCustomer->website }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.crmCustomer.fields.description') }}
                            </th>
                            <td>
                                {{ $crmCustomer->description }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('crm_customer_edit')
                    <a href="{{ route('crm-customers.edit', $crmCustomer) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('crm-customers.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
