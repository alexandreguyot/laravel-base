@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.productCategory.title_singular') }}:
                    {{ trans('cruds.productCategory.fields.id') }}
                    {{ $productCategory->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.productCategory.fields.id') }}
                            </th>
                            <td>
                                {{ $productCategory->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.productCategory.fields.name') }}
                            </th>
                            <td>
                                {{ $productCategory->name }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.productCategory.fields.description') }}
                            </th>
                            <td>
                                {{ $productCategory->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.productCategory.fields.photo') }}
                            </th>
                            <td>
                                @foreach($productCategory->photo as $key => $entry)
                                    <a class="link-photo" href="{{ $entry['url'] }}">
                                        <img src="{{ $entry['preview_thumbnail'] }}" alt="{{ $entry['name'] }}" title="{{ $entry['name'] }}">
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('product_category_edit')
                    <a href="{{ route('product-categories.edit', $productCategory) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('product-categories.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
