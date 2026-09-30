@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.contentPage.title_singular') }}:
                    {{ trans('cruds.contentPage.fields.id') }}
                    {{ $contentPage->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.id') }}
                            </th>
                            <td>
                                {{ $contentPage->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.title') }}
                            </th>
                            <td>
                                {{ $contentPage->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.category') }}
                            </th>
                            <td>
                                @foreach($contentPage->category as $key => $entry)
                                    <span class="badge badge-ghost">{{ $entry->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.tag') }}
                            </th>
                            <td>
                                @foreach($contentPage->tag as $key => $entry)
                                    <span class="badge badge-ghost">{{ $entry->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.page_text') }}
                            </th>
                            <td>
                                {{ $contentPage->page_text }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.excerpt') }}
                            </th>
                            <td>
                                {{ $contentPage->excerpt }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.contentPage.fields.featured_image') }}
                            </th>
                            <td>
                                @foreach($contentPage->featured_image as $key => $entry)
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
                @can('content_page_edit')
                    <a href="{{ route('content-pages.edit', $contentPage) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('content-pages.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
