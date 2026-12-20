@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-bold">{{ __('global.reset_password') }}</h2>
    </div>

    @if(session('status'))
        <x-ui.alert variant="success">
            {{ session('status') }}
        </x-ui.alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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

        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('global.send_password') }}
        </x-ui.button>
    </form>

    <div class="text-center text-sm">
        <a href="{{ route('login') }}" class="link link-hover text-base-content/70">
            {{ __('global.login') }}
        </a>
    </div>
</div>
@endsection
