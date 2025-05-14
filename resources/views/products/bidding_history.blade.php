@extends('layouts.app')

@section('content')
<h1>Bidding History</h1>

@if($histories->isEmpty())
    <p>No bidding history found.</p>
@else
    @foreach($histories as $history)
        <div>
            <h3>{{ $history->product->name }}</h3>
            <p>Winner: {{ $history->winner->name ?? 'No bids placed' }}</p>
            <p>Final Bid: ${{ $history->final_bid_amount ?? 'N/A' }}</p>
            <p>Ended: {{ $history->product->end_time }}</p>
        </div>
    @endforeach
@endif

@endsection
