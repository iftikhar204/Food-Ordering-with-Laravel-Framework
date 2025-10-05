@extends('layouts.app')

@section('title', 'Your Shopping Cart')

@section('content')
<style>
    /* Specific styles for the cart page */
    .cart-header {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 3.5rem;
        color: var(--secondary-color);
        position: relative;
        padding-bottom: 20px;
    }
    .cart-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 100px;
        height: 5px;
        background-color: var(--primary-color);
        border-radius: 3px;
    }

    /* Cart Item Card Styling */
    .cart-item-card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08); /* More pronounced shadow */
        transition: transform 0.3s ease;
        border: none;
        overflow: hidden;
        background-color: white; /* Ensure background is white */
    }
    .cart-item-card:hover {
        transform: translateY(-5px); /* Subtle lift on hover */
    }
    .cart-item-image {
        width: 100%;
        height: 180px; /* Consistent image height */
        object-fit: cover;
        border-top-left-radius: 15px;
        border-bottom-left-radius: 15px;
    }
    .cart-item-card .card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cart-item-card .card-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 1.4rem;
        color: var(--secondary-color);
        line-height: 1.2;
    }
    .cart-item-card .text-muted {
        font-size: 0.95rem;
        color: #6c757d !important;
    }

    /* Quantity Control */
    .quantity-control {
        max-width: 120px;
        display: flex; /* Make it a flex container */
    }
    .quantity-control .btn {
        width: 38px; /* Fixed width for buttons */
        height: 38px; /* Fixed height for buttons */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        font-size: 1.2rem;
        border-color: #ced4da;
        color: #495057;
        transition: background-color 0.2s, border-color 0.2s;
    }
    .quantity-control .btn:hover {
        background-color: #e9ecef;
        border-color: #adb5bd;
    }
    .quantity-control input {
        border-left: none;
        border-right: none;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--secondary-color);
    }
    .quantity-control .form-control:focus {
        box-shadow: none;
        border-color: #ced4da;
    }
    /* IMPORTANT: The form around the button is crucial for submitting */
    .quantity-control form {
        display: contents; /* Allows buttons to stay inline with input */
    }

    /* Remove Button */
    .remove-item-form .btn-outline-danger {
        color: #dc3545; /* Red color for delete icon */
        font-size: 1.1rem;
        transition: color 0.2s;
    }
    .remove-item-form .btn-outline-danger:hover {
        color: #c82333;
        background-color: transparent; /* Prevent background change on hover */
    }

    /* Item Total */
    .item-total {
        color: var(--primary-color);
        font-size: 1.8rem;
    }

    /* Cart Summary Card */
    .cart-summary-card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        background-color: white;
    }
    .cart-summary-card h4 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 2rem;
    }
    .cart-summary-card .list-group-item {
        background-color: transparent;
        border-color: #f0f0f0;
        padding: 10px 0;
        font-size: 1.1rem;
        color: var(--text-color);
    }
    .cart-summary-card .list-group-item span {
        color: var(--secondary-color);
    }
    .cart-summary-card .total-line {
        border-top: 2px solid var(--primary-color); /* Stronger border for total */
        padding-top: 15px;
        margin-top: 10px;
        font-size: 1.4rem;
    }
    .cart-summary-card .total-line h5 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--primary-color);
    }

    /* Action Buttons (Checkout / Continue Shopping / View Orders) */
    .cart-summary-card .btn-primary {
        padding: 14px 30px;
        font-size: 1.1rem;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
    }
    .cart-summary-card .btn-outline-secondary {
        border-color: #6c757d;
        color: #6c757d;
        padding: 14px 30px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .cart-summary-card .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: white;
    }
    /* Specific style for the "View My Orders" button if you want it distinct */
    .cart-summary-card .btn-view-orders {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    .cart-summary-card .btn-view-orders:hover {
        background-color: var(--primary-color);
        color: white;
    }


    /* Empty Cart Message */
    .empty-cart-message {
        padding: 80px 0;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }
    .empty-cart-message i {
        color: #ced4da; /* Lighter grey for empty state icon */
        text-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .empty-cart-message h3 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
    }
    .empty-cart-message p {
        font-size: 1.2rem;
        color: #6c757d;
    }
</style>

<div class="container py-5">
    <h1 class="text-center mb-5 cart-header animate__animated animate__fadeInDown">Your Shopping Cart</h1>

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Cart Items List --}}
            <div class="cart-items-container">
                @forelse($cartItems as $item)
                    <div class="card mb-4 cart-item-card animate__animated animate__fadeInUp">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ $item['image'] ?? 'https://placehold.co/400x300/ff4757/ffffff?text=Food+Item' }}" class="img-fluid cart-item-image" alt="{{ $item['name'] }}">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title">{{ $item['name'] }}</h5>
                                        <form action="{{ route('cart.remove') }}" method="POST" class="remove-item-form">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" aria-label="Remove item">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <p class="card-text text-muted mb-3">${{ number_format($item['price'], 2) }} per item</p>

                                    <div class="d-flex align-items-center justify-content-between mt-auto"> {{-- Push to bottom --}}
                                        <div class="input-group quantity-control">
                                            {{-- DECREASE QUANTITY FORM --}}
                                            <form action="{{ route('cart.update') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                                <input type="hidden" name="action" value="decrease"> {{-- Indicate decrease action --}}
                                                <button type="submit" class="btn btn-outline-secondary rounded-start-pill" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                            </form>
                                            <input type="text" class="form-control text-center" value="{{ $item['quantity'] }}" readonly aria-label="Product quantity">
                                            {{-- INCREASE QUANTITY FORM --}}
                                            <form action="{{ route('cart.update') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                                <input type="hidden" name="action" value="increase"> {{-- Indicate increase action --}}
                                                <button type="submit" class="btn btn-outline-secondary rounded-end-pill">+</button>
                                            </form>
                                        </div>
                                        <div class="item-total fw-bold text-end">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 empty-cart-message animate__animated animate__fadeIn">
                        <i class="fas fa-shopping-basket fa-6x text-muted mb-4"></i>
                        <h3 class="mb-3">Your cart is feeling a bit light!</h3>
                        <p class="lead text-muted mb-4">Looks like you haven't added any delicious items yet.</p>
                        <a href="{{ route('menu') }}" class="btn btn-primary btn-lg rounded-pill px-5">Go to Menu <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                @endforelse
            </div>
        </div>

        @if(!empty($cartItems))
            <div class="col-lg-4 animate__animated animate__fadeInRight">
                {{-- Cart Summary --}}
                <div class="card p-4 shadow-sm cart-summary-card sticky-top" style="top: 100px;"> {{-- Added sticky-top for better UX on scroll --}}
                    <h4 class="fw-bold mb-4 text-center">Order Summary</h4>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Subtotal:
                            <span class="fw-bold">${{ number_format($subtotal, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Delivery Fee:
                            <span class="fw-bold">${{ number_format($deliveryFee, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 total-line">
                            <h5 class="mb-0">Total:</h5>
                            <h5 class="mb-0 text-primary fw-bold">${{ number_format($total, 2) }}</h5>
                        </li>
                    </ul>
                    <a href="{{ route('checkout') }}" class="btn btn-primary btn-lg w-100 mb-3 rounded-pill">Proceed to Checkout <i class="fas fa-chevron-right ms-2"></i></a>
                    <a href="{{ route('menu') }}" class="btn btn-outline-secondary btn-lg w-100 mb-3 rounded-pill">Continue Shopping</a>
                    {{-- NEW BUTTON ADDED HERE --}}
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-lg w-100 rounded-pill btn-view-orders">
                        <i class="fas fa-receipt me-2"></i> View My Orders
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
