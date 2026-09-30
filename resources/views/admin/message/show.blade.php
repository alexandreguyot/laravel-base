@extends('layouts.admin')
@section('content')
<div class="flex flex-wrap gap-4">
    <div class="w-full lg:w-64">
        @include('admin.message.nav-messages')
    </div>

    <div class="flex-1 min-w-0" x-data="{ replyHidden: true }">
        <x-ui.card>
            <div class="flex flex-col lg:flex-row lg:justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold">{{ $conversation->subject }}</h2>
                    <div class="text-sm text-base-content/60 mt-1">
                        {{ __('global.from') }}:
                        {{ $conversation->owner->name }} &lt;{{ $conversation->owner->email }}&gt;
                    </div>
                    <div class="text-sm text-base-content/60">
                        {{ __('global.to') }}:
                        @foreach($conversation->recipients->reject(fn ($u) => $u->id === $conversation->owner_id) as $user)
                            {{ $user->name }} &lt;{{ $user->email }}&gt;{{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </div>
                </div>

                <button @click="replyHidden = false" class="btn btn-primary self-start" type="button">
                    {{ __('global.reply') }}
                </button>
            </div>

            <div class="mt-6" :class="{ 'hidden': replyHidden }" x-cloak>
                <form action="{{ route('messages.update', $conversation) }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea class="textarea textarea-bordered w-full" name="body" id="body" rows="6" required placeholder="{{ __('global.body') }}"></textarea>
                    @error('body')
                        <p class="text-error text-sm">{{ $message }}</p>
                    @enderror
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            {{ __('global.send') }}
                        </button>
                        <button @click="replyHidden = true" type="button" class="btn btn-ghost">
                            {{ __('global.discard') }}
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 flex flex-col gap-3">
                @foreach($conversation->messages as $message)
                    @php $mine = (int) $message->user_id === (int) auth()->id(); @endphp
                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-2xl rounded-box border border-base-300 px-4 py-3 {{ $mine ? 'bg-primary/5' : 'bg-base-200' }}">
                            <div class="text-xs text-base-content/60 pb-2 border-b border-base-300/50 mb-2">
                                {{ $message->user->name }} &lt;{{ $message->user->email }}&gt;
                                · {{ $message->created_at->diffForHumans() }}
                            </div>
                            <pre class="font-sans whitespace-pre-wrap text-sm">{{ $message->body }}</pre>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</div>
@endsection
