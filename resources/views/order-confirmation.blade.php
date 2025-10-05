@extends('layouts.app')

@section('title', 'Order Confirmed!')

@section('content')
<style>
    /* Professional Styling for Order Confirmation Page */

    /* Ensure consistent base fonts and colors from your main layout.app */
    :root {
        /* Example: Define your brand colors if not in layouts.app */
        --primary-color: #DC3545; /* A strong, appealing red for actions */
        --primary-hover-color: #C82333; /* Slightly darker on hover */
        --primary-rgb: 220, 53, 69; /* RGB for primary color, for rgba usage */
        --secondary-color: #343a40; /* Dark charcoal for main text/headings */
        --text-color: #495057; /* Medium grey for body text */
        --success-color: #28a745; /* Standard success green */
        --success-rgb: 40, 167, 69; /* RGB for success color */
        --light-bg: #f8f9fa; /* Very light grey for subtle backgrounds */
        --border-light: #e9ecef; /* Light border color */
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Inter', sans-serif, 'Montserrat';
        color: var(--text-color);
        line-height: 1.6;
    }

    .confirmation-header {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 3.8rem;
        color: var(--secondary-color);
        position: relative;
        padding-bottom: 25px;
        letter-spacing: -0.02em;
    }
    .confirmation-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 120px;
        height: 6px;
        background-color: var(--primary-color);
        border-radius: 4px;
    }

    .card {
        border-radius: 18px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border-light);
        background-color: #fff;
        overflow: hidden;
        animation: fadeInScale 0.8s ease-out forwards; /* Animation for the card */
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .confirmation-icon {
        color: var(--success-color); /* Use success color for the checkmark */
        font-size: 6rem; /* Larger icon */
        margin-bottom: 1.5rem;
        animation: bounceIn 0.8s ease-out forwards; /* Animation for the icon */
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            transform: scale(1);
        }
    }

    .lead {
        font-size: 1.25rem; /* Larger lead text */
        color: var(--secondary-color); /* Stronger color for main message */
        margin-bottom: 1rem;
    }

    p {
        color: var(--text-color);
        margin-bottom: 0.75rem;
    }

    hr {
        border-top: 2px solid var(--border-light);
        margin: 2.5rem 0; /* More vertical space around the HR */
    }

    h4, h5 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 8px; /* Space for subtle underline */
    }
    h4::after, h5::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 60px; /* Short underline for section titles */
        height: 3px;
        background-color: var(--primary-color);
        border-radius: 2px;
    }

    .list-group-item {
        border: none; /* Remove default list item borders */
        padding: 12px 0; /* More padding */
        background-color: transparent;
        font-size: 1.05rem;
        color: var(--text-color);
    }
    .list-group-item:last-child {
        padding-bottom: 0;
    }
    .list-group-item.fw-bold {
        font-weight: 600 !important;
        color: var(--secondary-color);
    }
    .list-group-item .text-primary {
        color: var(--primary-color) !important;
        font-weight: 700 !important;
        font-size: 1.25rem; /* Larger total font size */
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 600;
        padding: 15px 30px;
        font-size: 1.25rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(var(--primary-rgb), 0.25);
    }
    .btn-primary:hover {
        background-color: var(--primary-hover-color);
        border-color: var(--primary-hover-color);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.35);
    }

    .btn-outline-secondary {
        border-color: var(--border-light);
        color: var(--text-color);
        font-weight: 600;
        padding: 15px 30px;
        font-size: 1.25rem;
        border-radius: 50px;
        transition: all 0.3s ease;
    }
    .btn-outline-secondary:hover {
        background-color: var(--light-bg);
        border-color: var(--text-color);
        color: var(--secondary-color);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>

<div class="container py-5">
    <h1 class="text-center mb-5 confirmation-header">Order Confirmed!</h1>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 text-center">
                <i class="fas fa-check-circle confirmation-icon"></i>
                <p class="lead">Thank you for your order! Your order #<strong>{{ $order->id }}</strong> has been placed successfully.</p>
                <p>We've sent a confirmation email to <strong>{{ $order->email }}</strong> with the full details of your order.</p>

                <hr>

                <h4 class="mb-3">Order Details</h4>
                <ul class="list-group list-group-flush mb-4">
                    @foreach($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $item->product_name }} (x{{ $item->quantity }})</span>
                            <span class="fw-bold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                        </li>
                    @endforeach
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                        <span>Delivery Fee</span>
                        <span>${{ number_format($order->delivery_fee, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold text-primary">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </li>
                </ul>

                <h5 class="mb-3">Delivery Information</h5>
                <p class="mb-1 fw-bold text-secondary">{{ $order->full_name }}</p>
                <p class="mb-1">{{ $order->delivery_address }}, {{ $order->city }} {{ $order->zip_code }}</p>
                <p class="mt-3">Payment Method: <strong class="text-secondary">{{ ucfirst($order->payment_method) }}</strong></p>

                <div class="mt-5 d-grid gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-home me-2"></i> Back to Home
                    </a>
                    {{-- THIS IS THE NEW / UNCOMMENTED BUTTON --}}
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-history me-2"></i> View My Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
