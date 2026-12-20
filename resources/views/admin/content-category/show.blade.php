@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.contentCategory.title_singular') }}:
                    {{ trans('cruds.contentCategory.fields.id') }}
                    {{ $contentCategory->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contentCategory.fields.id') }}
                            </th>
                            <td>
                                {{ $contentCategory->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentCategory.fields.name') }}
                            </th>
                            <td>
                                {{ $contentCategory->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentCategory.fields.slug') }}
                            </th>
                            <td>
                                {{ $contentCategory->slug }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('content_category_edit')
                    <a href="{{ route('content-categories.edit', $contentCategory) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('content-categories.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
