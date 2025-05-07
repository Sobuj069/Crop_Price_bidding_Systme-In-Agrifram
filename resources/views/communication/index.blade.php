@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>💬 Your Conversations</h2>

    <ul class="mt-3 list-group">
        @forelse($conversations as $message)
            @php
                $otherUser = $message->sender_id === auth()->id()
                    ? $message->receiver
                    : $message->sender;
            @endphp
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $otherUser->name }}</strong><br>
                    <small>Last message: {{ \Illuminate\Support\Str::limit($message->message, 50) }}</small>
                </div>
                <a href="{{ route('communication.with', $otherUser->id) }}" class="btn btn-primary btn-sm">Open</a>
            </li>
        @empty
            <li class="list-group-item">No conversations yet.</li>
        @endforelse
    </ul>
</div>
@endsection
