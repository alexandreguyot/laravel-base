@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.contactContact.title_singular') }}:
                    {{ trans('cruds.contactContact.fields.id') }}
                    {{ $contactContact->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.id') }}
                            </th>
                            <td>
                                {{ $contactContact->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.company') }}
                            </th>
                            <td>
                                @if($contactContact->company)
                                    <span class="badge badge-ghost">{{ $contactContact->company->company_name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_first_name') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_first_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_last_name') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_last_name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_phone_1') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_phone_1 }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_phone_2') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_phone_2 }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_email') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_email }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_skype') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_skype }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contactContact.fields.contact_address') }}
                            </th>
                            <td>
                                {{ $contactContact->contact_address }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('contact_contact_edit')
                    <a href="{{ route('contact-contacts.edit', $contactContact) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('contact-contacts.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
