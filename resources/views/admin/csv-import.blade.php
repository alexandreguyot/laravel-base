@extends('layouts.admin')
@section('content')

<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">CSV Import</h2>

    <form action="{{ $route }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="filename" value="{{ $filename }}">
        <input type="hidden" name="redirectTo" value="{{ $redirectTo }}">
        <input type="hidden" name="has_header" value="{{ $csvHasHeader }}">

        <div class="overflow-x-auto">
            <table class="table table-zebra w-full">
                @if($csvHasHeader)
                    <thead>
                        <tr>
                            @foreach($csvHeader as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                @endif
                <tbody>
                    @foreach($csvPreviewLines as $entries)
                        <tr>
                            @foreach($entries as $entry)
                                <td>{{ $entry }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        @foreach($csvHeader as $key => $entry)
                            <td>
                                <select name="fields[{{ $key }}]" id="{{ $key }}" class="select select-bordered select-sm w-full">
                                    <option value="">Please select</option>
                                    @foreach($fillables as $field)
                                        <option value="{{ $field }}" {{ strtolower($entry) === strtolower($field) ? 'selected' : '' }}>
                                            {{ $field }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap gap-2 mt-6">
            <button type="submit" class="btn btn-primary">
                Import
            </button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                {{ trans('global.cancel') }}
            </a>
        </div>
    </form>
</x-ui.card>

@endsection
