@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.faqCategory.title_singular') }}:
                    {{ trans('cruds.faqCategory.fields.id') }}
                    {{ $faqCategory->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.faqCategory.fields.id') }}
                            </th>
                            <td>
                                {{ $faqCategory->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.faqCategory.fields.category') }}
                            </th>
                            <td>
                                {{ $faqCategory->category }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('faq_category_edit')
                    <a href="{{ route('faq-categories.edit', $faqCategory) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('faq-categories.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
