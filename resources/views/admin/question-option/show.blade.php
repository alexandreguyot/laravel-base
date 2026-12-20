@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.questionOption.title_singular') }}:
                    {{ trans('cruds.questionOption.fields.id') }}
                    {{ $questionOption->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.questionOption.fields.id') }}
                            </th>
                            <td>
                                {{ $questionOption->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.questionOption.fields.question') }}
                            </th>
                            <td>
                                @if($questionOption->question)
                                    <span class="badge badge-ghost">{{ $questionOption->question->question_text ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.questionOption.fields.option_text') }}
                            </th>
                            <td>
                                {{ $questionOption->option_text }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.questionOption.fields.is_correct') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $questionOption->is_correct ? 'checked' : '' }}>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('question_option_edit')
                    <a href="{{ route('question-options.edit', $questionOption) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('question-options.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
