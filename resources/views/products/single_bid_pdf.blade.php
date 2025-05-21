<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bid Details</title>
    <style>
        body { font-family: sans-serif; }
    </style>
</head>
<body>
    <h1>Bid Details for: {{ $product->name }}</h1>
    <p><strong>Description:</strong> {{ $product->description }}</p>
    <p><strong>Farmer:</strong> {{ $product->farmer->name }}</p>
    <p><strong>Ended At:</strong> {{ $product->end_time }}</p>

    @if($product->highest_bid)
        <p><strong>Winning Bid:</strong> tk{{ $product->highest_bid->bid_amount }} by {{ $product->highest_bid->user->name }}</p>
    @else
        <p><em>No bids were placed.</em></p>
    @endif
</body>

</html>
