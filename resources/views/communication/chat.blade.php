
@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<div class="max-w-2xl mx-auto mt-10">
    <h2 class="mb-5 text-3xl font-bold" style="color: #6B8E23;">💬 Chat with <span class="text-pink-600">{{ $receiver->name }}</span></h2>

    <div class="flex flex-col bg-white border border-gray-200 shadow-xl rounded-xl" style="height: 550px;">
        
        {{-- Chat Messages --}}
        <div class="flex-1 p-5 space-y-4 overflow-y-auto bg-gray-50">
            @foreach($messages as $msg)
                <div class="flex {{ $msg->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div style="background-color: {{ $msg->sender_id == auth()->id() ? '#6B8E23' : '#ffffff' }};"
                         class="px-4 py-3 rounded-2xl shadow-md max-w-xs {{ $msg->sender_id == auth()->id() ? 'text-white' : 'text-gray-800 border border-gray-200' }}">
                        <p class="mb-1 text-sm font-semibold">{{ $msg->sender->name }}</p>
                        <p class="text-sm">{{ $msg->message }}</p>
                        <p class="mt-1 text-xs {{ $msg->sender_id == auth()->id() ? 'text-gray-200' : 'text-gray-400' }}">{{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Chat Input --}}
        <form method="POST" action="{{ route('communication.store') }}" class="p-4 bg-white border-t border-gray-200 rounded-b-xl">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">
            <div class="flex items-center space-x-3">
                <textarea name="message" rows="2" class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg shadow-sm resize-none focus:outline-none focus:ring-2" placeholder="Write your message..." required></textarea>
                <button type="submit" class="px-5 py-2 text-sm font-bold text-white rounded-full shadow" style="background-color: #6B8E23; width: auto;">
                    Send
                </button>
                

            </div>
        </form>
    </div>
</div>
@endsection

