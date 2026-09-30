@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold">{{ __('global.reset_password') }}</h2>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-ui.input
            label="{{ __('global.login_email') }}"
            name="email"
            type="email"
            id="email"
            icon="mail"
            placeholder="{{ __('global.login_email') }}"
            value="{{ $email ?? old('email') }}"
            :error="$errors->first('email')"
            required
            autocomplete="email"
            autofocus
        />

        <x-ui.input
            label="{{ __('global.login_password') }}"
            name="password"
            type="password"
            id="password"
            icon="lock"
            placeholder="{{ __('global.login_password') }}"
            :error="$errors->first('password')"
            required
            autocomplete="new-password"
        />

        <x-ui.input
            label="{{ __('global.confirm_password') }}"
            name="password_confirmation"
            type="password"
            id="password_confirmation"
            icon="lock"
            placeholder="{{ __('global.confirm_password') }}"
            required
            autocomplete="new-password"
        />

        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('global.reset_password') }}
        </x-ui.button>
    </form>
</div>
@endsection
