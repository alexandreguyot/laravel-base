@extends('layouts.admin')
@section('content')
<div class="flex flex-wrap gap-4">
    <div class="w-full lg:w-64">
        @include('admin.message.nav-messages')
    </div>

    <div class="flex-1 min-w-0">
        <x-ui.card>
            <h2 class="text-xl font-semibold mb-4">{{ __('global.new_message') }}</h2>

            <form action="{{ route('messages.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="label" for="to">
                        <span class="label-text font-medium">{{ __('global.to') }}</span>
                    </label>
                    <select name="to[]" id="to" class="select2 select select-bordered w-full" required multiple>
                        <option></option>
                        <option value="null" disabled>{{ __('global.pleaseSelect') }}</option>
                        @foreach($users as $id => $email)
                            <option value="{{ $id }}">{{ $email }}</option>
                        @endforeach
                    </select>
                    @error('to')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label" for="subject">
                        <span class="label-text font-medium">{{ __('global.subject') }}</span>
                    </label>
                    <input class="input input-bordered w-full" type="text" name="subject" id="subject" required
                        placeholder="{{ __('global.subject') }}" value="{{ old('subject') }}">
                    @error('subject')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="label" for="body">
                        <span class="label-text font-medium">{{ __('global.body') }}</span>
                    </label>
                    <textarea class="textarea textarea-bordered w-full" name="body" id="body" required rows="8"
                        placeholder="{{ __('global.body') }}">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-error text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-2">
                    <button class="btn btn-primary" type="submit">
                        {{ trans('global.send') }}
                    </button>
                    <a href="{{ route('messages.index') }}" class="btn btn-ghost">
                        {{ trans('global.discard') }}
                    </a>
                </div>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('#to').select2({
                placeholder: '{{ __('global.pleaseSelect') }}',
                allowClear: false
            });
        });
    </script>
@endpush
