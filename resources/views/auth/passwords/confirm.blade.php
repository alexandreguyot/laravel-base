@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold">{{ __('global.confirm_password') }}</h2>
        <p class="text-sm text-base-content/60 mt-1">
            {{ __('Please confirm your password before continuing.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <x-ui.input
            label="{{ __('global.login_password') }}"
            name="password"
            type="password"
            id="password"
            icon="lock"
            placeholder="{{ __('global.login_password') }}"
            :error="$errors->first('password')"
            required
            autocomplete="current-password"
        />

        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('global.confirm_password') }}
        </x-ui.button>
    </form>

    @if(Route::has('password.request'))
        <div class="text-center text-sm">
            <a href="{{ route('password.request') }}" class="link link-hover text-base-content/70">
                {{ __('global.forgot_password') }}
            </a>
        </div>
    @endif
</div>
@endsection
