@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-warning/10 text-warning mb-3">
            <x-icon name="clock" class="w-6 h-6" />
        </div>
        <h2 class="text-2xl font-bold">
            {{ __('Your account is awaiting administrator approval') }}
        </h2>
    </div>

    <p class="text-sm text-base-content/70 text-center">
        {{ __('If you have any questions you can reach us via email:') }}
        <a href="mailto:{{ config('mail.from.address') }}" class="link link-primary">
            {{ config('mail.from.address') }}
        </a>
    </p>

    @if(Route::has('logout'))
        <form action="{{ route('logout') }}" method="POST" class="text-center">
            @csrf
            <x-ui.button type="submit" variant="ghost" size="sm">
                {{ __('global.logout') }}
            </x-ui.button>
        </form>
    @endif
</div>
@endsection
