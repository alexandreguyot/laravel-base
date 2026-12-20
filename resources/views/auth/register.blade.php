@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold">{{ __('global.register') }}</h2>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <x-ui.input
            label="{{ __('global.user_name') }}"
            name="name"
            type="text"
            id="name"
            icon="user"
            placeholder="{{ __('global.user_name') }}"
            value="{{ old('name') }}"
            :error="$errors->first('name')"
            required
            autocomplete="name"
            autofocus
        />

        <x-ui.input
            label="{{ __('global.login_email') }}"
            name="email"
            type="email"
            id="email"
            icon="mail"
            placeholder="{{ __('global.login_email') }}"
            value="{{ old('email') }}"
            :error="$errors->first('email')"
            required
            autocomplete="email"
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
            {{ __('global.register') }}
        </x-ui.button>
    </form>

    <div class="text-center text-sm">
        <a href="{{ route('login') }}" class="link link-hover text-base-content/70">
            {{ __('global.login') }}
        </a>
    </div>
</div>
@endsection
