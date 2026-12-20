@extends('layouts.admin')
@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('global.view') }}
                    {{ trans('cruds.testResult.title_singular') }}:
                    {{ trans('cruds.testResult.fields.id') }}
                    {{ $testResult->id }}
    </h2>

            <div class="pt-3">
                <table class="table">
                    <tbody>
                        <tr>
                            <th>
                                {{ trans('cruds.testResult.fields.id') }}
                            </th>
                            <td>
                                {{ $testResult->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testResult.fields.test') }}
                            </th>
                            <td>
                                @if($testResult->test)
                                    <span class="badge badge-ghost">{{ $testResult->test->title ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testResult.fields.student') }}
                            </th>
                            <td>
                                @if($testResult->student)
                                    <span class="badge badge-ghost">{{ $testResult->student->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.testResult.fields.score') }}
                            </th>
                            <td>
                                {{ $testResult->score }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap gap-2 mt-6">
                @can('test_result_edit')
                    <a href="{{ route('test-results.edit', $testResult) }}" class="btn btn-primary">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('test-results.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </x-ui.card>
@endsection
