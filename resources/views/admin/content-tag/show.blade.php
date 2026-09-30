@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.contentTag.title_singular') }}:
                    {{ trans('cruds.contentTag.fields.id') }}
                    {{ $contentTag->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contentTag.fields.id') }}
                            </th>
                            <td>
                                {{ $contentTag->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentTag.fields.name') }}
                            </th>
                            <td>
                                {{ $contentTag->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentTag.fields.slug') }}
                            </th>
                            <td>
                                {{ $contentTag->slug }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('content_tag_edit')
                    <a href="{{ route('content-tags.edit', $contentTag) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('content-tags.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
