@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.faqQuestion.title_singular') }}:
                    {{ trans('cruds.faqQuestion.fields.id') }}
                    {{ $faqQuestion->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.faqQuestion.fields.id') }}
                            </th>
                            <td>
                                {{ $faqQuestion->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.faqQuestion.fields.category') }}
                            </th>
                            <td>
                                @if($faqQuestion->category)
                                    <span class="badge badge-ghost">{{ $faqQuestion->category->category ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.faqQuestion.fields.question') }}
                            </th>
                            <td>
                                {{ $faqQuestion->question }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.faqQuestion.fields.answer') }}
                            </th>
                            <td>
                                {{ $faqQuestion->answer }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('faq_question_edit')
                    <a href="{{ route('faq-questions.edit', $faqQuestion) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('faq-questions.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
