@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary mb-3">
            <x-icon name="shield-lock" class="w-6 h-6" />
        </div>
        <h2 class="text-2xl font-bold">Vérification 2FA</h2>
        <p class="text-sm text-base-content/60 mt-1">
            Entrez le code de votre application d'authentification.
        </p>
    </div>

    <form action="{{ route('2fa.verify') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <input type="text" name="code" inputmode="numeric" maxlength="6"
                   class="input input-bordered w-full text-center text-2xl tracking-[0.5em] font-mono"
                   placeholder="000000" autofocus autocomplete="one-time-code" />
            @error('code')
                <p class="text-error text-sm mt-1 text-center">{{ $message }}</p>
            @enderror
        </div>

        <x-ui.button type="submit" variant="primary" class="w-full">
            Vérifier
        </x-ui.button>
    </form>

    <form action="{{ route('logout') }}" method="POST" class="text-center">
        @csrf
        <x-ui.button type="submit" variant="ghost" size="sm">
            Se déconnecter
        </x-ui.button>
    </form>
</div>
@endsection
