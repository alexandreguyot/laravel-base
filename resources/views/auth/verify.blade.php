@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-3">
            <x-icon name="mail" class="w-6 h-6" />
        </div>
        <h2 class="text-2xl font-bold">{{ __('Verify Your Email Address') }}</h2>
    </div>

    @if(session('resent'))
        <x-ui.alert variant="success">
            {{ __('A fresh verification link has been sent to your email address.') }}
        </x-ui.alert>
    @endif

    <p class="text-sm text-base-content/70 text-center">
        {{ __('Before proceeding, please check your email for a verification link.') }}
    </p>

    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <x-ui.button type="submit" variant="primary" class="w-full">
            {{ __('click here to request another') }}
        </x-ui.button>
    </form>

    <div class="text-center text-sm">
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="link link-hover text-base-content/70">
                {{ __('global.logout') }}
            </button>
        </form>
    </div>
</div>
@endsection
