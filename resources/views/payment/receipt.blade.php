<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: DejaVu Sans, sans-serif; padding: 30px; }
        .receipt-header { font-size: 28px; font-weight: bold; text-align: center; margin-bottom: 20px; }
        .brand-name { font-size: 36px; font-weight: bold; color: #198754; text-align: center; margin-bottom: 30px; }
        .line { border-top: 2px solid #dee2e6; margin: 20px 0; }
    </style>
</head>
<body>

    <div class="container">
        <div class="receipt-header">Payment Receipt</div>
        <div class="brand-name">AGRIFARM</div>
        
        <div class="line"></div>

        <div class="mb-3 row">
            <div class="col-6"><strong>Transaction ID:</strong></div>
            <div class="col-6">{{ $payment->transaction_id }}</div>
        </div>

        <div class="mb-3 row">
            <div class="col-6"><strong>User ID:</strong></div>
            <div class="col-6">{{ $payment->user_id }}</div>
        </div>

        <div class="mb-3 row">
            <div class="col-6"><strong>Product ID:</strong></div>
            <div class="col-6">{{ $payment->product_id }}</div>
        </div>

        <div class="mb-3 row">
            <div class="col-6"><strong>Amount:</strong></div>
            <div class="col-6">${{ number_format($payment->amount, 2) }}</div>
        </div>

        <div class="mb-3 row">
            <div class="col-6"><strong>Status:</strong></div>
            <div class="col-6">{{ ucfirst($payment->status) }}</div>
        </div>

        <div class="mb-3 row">
            <div class="col-6"><strong>Date:</strong></div>
            <div class="col-6">{{ $payment->created_at->format('d M Y, h:i A') }}</div>
        </div>

        <div class="line"></div>

        <div class="mt-4 text-center">
            <p class="text-muted small">Thank you for your payment!</p>
        </div>
    </div>

</body>
</html>