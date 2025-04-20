

@extends('layouts.app')

@section('content')
<h4 class="mt-6 text-lg font-semibold text-gray-800">📝 Bid List</h4>

@if($product->bids->count())
    <div class="mt-4 overflow-x-auto rounded-lg shadow">
        <table class="min-w-full bg-white border border-gray-200">
            
                <thead class="bg-green-600">
                    <tr>
                        <th class="text-center">SL NO:</th>
                        <th class="text-center">Bidder Info</th>
                        <th class="text-center">Bid Amount (৳)</th>
                        <th class="text-center">Bid Time</th>
                    </tr>
                    
                </thead>
                
            <tbody>
                @foreach($product->bids as $index => $bid)
                    <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">
                            ID: {{ $bid->user->id ?? 'N/A' }}<br>
                            Name: {{ $bid->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-2 font-semibold text-green-700">
                            ৳{{ number_format($bid->bid_amount, 2) }}
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-700">
                            {{ $bid->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="mt-3 text-gray-600">No bids have been placed on this product yet.</p>
@endif

@endsection