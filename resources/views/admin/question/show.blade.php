@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.question.title_singular') }}:
                    {{ trans('cruds.question.fields.id') }}
                    {{ $question->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.question.fields.id') }}
                            </th>
                            <td>
                                {{ $question->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.question.fields.course') }}
                            </th>
                            <td>
                                @if($question->course)
                                    <span class="badge badge-ghost">{{ $question->course->title ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.question.fields.question_text') }}
                            </th>
                            <td>
                                {{ $question->question_text }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.question.fields.question_image') }}
                            </th>
                            <td>
                                @foreach($question->question_image as $key => $entry)
                                    <a class="link-photo" href="{{ $entry['url'] }}">
                                        <img src="{{ $entry['preview_thumbnail'] }}" alt="{{ $entry['name'] }}" title="{{ $entry['name'] }}">
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.question.fields.points') }}
                            </th>
                            <td>
                                {{ $question->points }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('question_edit')
                    <a href="{{ route('questions.edit', $question) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('questions.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
