@extends('layouts.app')

@section('content')
<div class="container py-4">

    <style>
        #card-element {
            background: white;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
    
    <!-- Page Title -->
    <h2 class="mb-4">💳 Make a Payment</h2>

    <!-- Bootstrap CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Receipt Download Button -->
    @if(session('success') && session('payment_id'))
        <div class="mb-3 text-end">
            <a href="{{ route('payment.download', session('payment_id')) }}"
               class="btn btn-outline-success btn-sm">
               ⬇️ Download Receipt
            </a>
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Payment Form -->
    <div class="shadow-sm card">
        <div class="card-body">
            <form id="payment-form" method="POST" action="{{ route('payment.process') }}">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <!-- Product ID -->
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product ID</label>
                    <input type="number" class="form-control" id="product_id"
                           name="product_id" placeholder="Enter Product ID" required>
                    <small class="text-muted">Enter the product ID you want to pay for</small>
                </div>

                <!-- Amount -->
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (USD)</label>
                    <input type="number" class="form-control" id="amount"
                           name="amount" min="0.50" step="0.01" placeholder="0.00" required>
                    <small class="text-muted">Minimum payment is $0.50</small>
                </div>

                <!-- Card Details -->
                <div class="mb-3">
                    <label for="card-element" class="form-label">Card Details</label>
                    <div id="card-element" class="p-2" style="height: 40px;"></div>
                    <div id="card-errors" class="mt-2 text-danger" role="alert"></div>
                </div>

                <!-- Hidden Stripe Token -->
                <input type="hidden" name="stripeToken" id="stripeToken">

                <!-- Submit Button -->
                <button type="submit" class="py-2 btn btn-primary w-100">
                    <span id="button-text">Pay Now</span>
                    <span id="button-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endsection

@section('scripts')
    <!-- Stripe.js -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const stripe = Stripe("{{ config('services.stripe.key') }}");
        const elements = stripe.elements();
        const form = document.getElementById('payment-form');
        const buttonText = document.getElementById('button-text');
        const buttonSpinner = document.getElementById('button-spinner');

        const card = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#495057',
                    fontFamily: '"Inter", sans-serif',
                    '::placeholder': { color: '#6c757d' },
                },
                invalid: {
                    color: '#dc3545',
                    iconColor: '#dc3545',
                },
            }
        });

        card.mount('#card-element');

        card.on('change', event => {
            document.getElementById('card-errors').textContent = event.error ? event.error.message : '';
        });

        form.addEventListener('submit', async e => {
            e.preventDefault();
            form.querySelector('button').disabled = true;
            buttonText.classList.add('d-none');
            buttonSpinner.classList.remove('d-none');

            const {token, error} = await stripe.createToken(card);

            if (error) {
                document.getElementById('card-errors').textContent = error.message;
                form.querySelector('button').disabled = false;
                buttonText.classList.remove('d-none');
                buttonSpinner.classList.add('d-none');
            } else {
                document.getElementById('stripeToken').value = token.id;
                form.submit();
            }
        });
    });
    </script>
@endsection