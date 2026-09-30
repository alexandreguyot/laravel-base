@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.testAnswer.title_singular') }}:
                    {{ trans('cruds.testAnswer.fields.id') }}
                    {{ $testAnswer->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.testAnswer.fields.id') }}
                            </th>
                            <td>
                                {{ $testAnswer->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testAnswer.fields.test_result') }}
                            </th>
                            <td>
                                @if($testAnswer->testResult)
                                    <span class="badge badge-ghost">{{ $testAnswer->testResult->score ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testAnswer.fields.question') }}
                            </th>
                            <td>
                                @if($testAnswer->question)
                                    <span class="badge badge-ghost">{{ $testAnswer->question->question_text ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testAnswer.fields.option') }}
                            </th>
                            <td>
                                @if($testAnswer->option)
                                    <span class="badge badge-ghost">{{ $testAnswer->option->option_text ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testAnswer.fields.is_correct') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $testAnswer->is_correct ? 'checked' : '' }}>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('test_answer_edit')
                    <a href="{{ route('test-answers.edit', $testAnswer) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('test-answers.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
