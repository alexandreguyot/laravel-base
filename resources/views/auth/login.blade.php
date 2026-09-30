@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold">{{ __('global.login') }}</h2>
        <p class="text-sm text-base-content/60 mt-1">
            {{ trans('panel.site_title') }}
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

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
            autocomplete="current-password"
        />

        <label class="label cursor-pointer justify-start gap-2 py-0">
            <input id="remember" name="remember" type="checkbox" class="checkbox checkbox-sm checkbox-primary"
                {{ old('remember') ? 'checked' : '' }} />
            <span class="label-text">{{ __('global.remember_me') }}</span>
        </label>

        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('global.login') }}
        </x-ui.button>
    </form>

    <div class="flex items-center justify-between text-sm">
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="link link-hover text-base-content/70">
                {{ __('global.forgot_password') }}
            </a>
        @else
            <span></span>
        @endif

        @if(Route::has('register'))
            <a href="{{ route('register') }}" class="link link-hover text-base-content/70">
                {{ __('global.register') }}
            </a>
        @endif
    </div>
</div>
@endsection
