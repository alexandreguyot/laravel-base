@extends('layouts.admin')
@section('content')
<div class="flex flex-wrap gap-4">
    <div class="w-full lg:w-64">
        @include('admin.message.nav-messages')
    </div>

    <div class="flex-1 min-w-0">
        <x-ui.card>
            <h2 class="text-xl font-semibold mb-4">{{ $title }}</h2>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>{{ __('global.subject') }}</th>
                            <th>{{ __('global.recipients') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($conversations as $conversation)
                            <tr x-data="{ 'isUnread': @json($conversation->is_unread) }">
                                <td>
                                    <a href="{{ route('messages.show', $conversation) }}" class="block" :class="{ 'font-bold': isUnread }">
                                        {{ $conversation->subject }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('messages.show', $conversation) }}" class="block text-xs text-base-content/70" :class="{ 'font-bold': isUnread }">
                                        @foreach($conversation->recipients->reject(fn ($user) => $user->id === auth()->id()) as $user)
                                            {{ $user->name }} &lt;{{ $user->email }}&gt;{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </a>
                                </td>
                                <td class="text-right">
                                    <form action="{{ route('messages.destroy', $conversation) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-error btn-outline">
                                            {{ __('global.delete') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-base-content/60">{{ __('global.you_have_no_messages') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>
@endsection
