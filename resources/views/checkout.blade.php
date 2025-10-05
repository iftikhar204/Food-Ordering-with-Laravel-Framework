@extends('layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<style>
    /* Professional Styling for Checkout Page */

    /* Ensure consistent base fonts and colors from your main layout.app */
    :root {
        /* Example: Define your brand colors if not in layouts.app */
        --primary-color: #DC3545; /* A strong, appealing red for actions */
        --primary-hover-color: #C82333; /* Slightly darker on hover */
        --primary-rgb: 220, 53, 69; /* RGB for primary color, for rgba usage */
        --secondary-color: #343a40; /* Dark charcoal for main text/headings */
        --text-color: #495057; /* Medium grey for body text */
        --light-bg: #f8f9fa; /* Very light grey for subtle backgrounds */
        --border-light: #e9ecef; /* Light border color */
    }

    body {
        background-color: var(--light-bg); /* A very subtle background color */
        font-family: 'Inter', sans-serif, 'Montserrat'; /* Prioritize clean sans-serif for body */
        color: var(--text-color);
        line-height: 1.6;
    }

    .checkout-header {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 3.8rem; /* Slightly larger, more commanding */
        color: var(--secondary-color);
        position: relative;
        padding-bottom: 25px; /* More space for the underline */
        letter-spacing: -0.02em; /* Subtle letter spacing for professionalism */
    }
    .checkout-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 120px; /* Wider underline */
        height: 6px; /* Thicker underline */
        background-color: var(--primary-color);
        border-radius: 4px;
    }

    .card {
        border-radius: 18px; /* More pronounced rounded corners */
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08); /* Deeper, softer shadow for a premium feel */
        border: 1px solid var(--border-light); /* Subtle border for definition */
        background-color: #fff;
        overflow: hidden;
    }

    h4 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 1.8rem; /* More space below headings */
        position: relative;
        padding-bottom: 10px; /* Space for the underline */
        font-size: 1.7rem; /* Slightly larger for section titles */
    }
    h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px; /* Slightly wider underline for section titles */
        height: 4px; /* Thicker underline */
        background-color: var(--primary-color);
        border-radius: 2px;
    }

    .form-label {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: .6rem; /* Slightly more space */
        font-size: 0.95rem; /* Consistent font size */
    }

    .form-control {
        border-radius: 10px; /* Keeping rounded inputs */
        border: 1px solid var(--border-light);
        padding: 14px 18px; /* Increased padding */
        font-size: 1rem; /* Standard font size */
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-rgb), 0.15); /* Softer focus glow */
        background-color: #fff; /* Ensure background stays white on focus */
    }

    .form-check-input {
        width: 1.25em; /* Slightly larger radio/checkbox */
        height: 1.25em;
        border-color: #ced4da;
    }
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-rgb), 0.15);
    }
    .form-check-label {
        font-size: 1.05rem; /* Slightly larger for clarity */
        color: var(--text-color);
    }
    .form-check-label i {
        color: var(--primary-color); /* Icons in primary color */
    }

    /* Order Summary specific styles */
    .order-summary-section .d-flex {
        padding: 10px 0; /* More vertical spacing */
        font-size: 1.05rem; /* Slightly larger text */
    }

    .order-summary-section hr {
        border-top: 2px solid #e0e0e0; /* Clean divider */
        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    .order-summary-section .fw-bold.fs-5 {
        font-size: 1.8rem !important; /* Prominent total */
        color: var(--secondary-color);
    }

    .order-summary-section .text-primary {
        color: var(--primary-color) !important;
        font-weight: 700;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 600;
        padding: 15px 30px; /* Generous padding */
        font-size: 1.25rem; /* Larger, more impactful button text */
        border-radius: 50px; /* Very rounded pill shape */
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(var(--primary-rgb), 0.25); /* Professional, deeper shadow */
    }
    .btn-primary:hover {
        background-color: var(--primary-hover-color);
        border-color: var(--primary-hover-color);
        transform: translateY(-3px); /* More noticeable lift on hover */
        box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.35); /* Enhanced shadow on hover */
    }
    .btn-primary i {
        margin-right: 8px; /* Space between icon and text */
    }

    /* Empty Cart Message */
    .alert-warning {
        background-color: #fff9e6; /* Softer yellow background */
        border-color: #ffe0b2; /* Softer border */
        color: #7a4f00; /* Darker, more professional text color */
        border-radius: 15px; /* Rounded corners */
        padding: 2.5rem; /* More padding */
        box-shadow: 0 5px 15px rgba(0,0,0,0.05); /* Subtle shadow */
    }
    .alert-warning i {
        color: #ff9800; /* More vibrant icon color */
        margin-bottom: 1rem;
    }
    .alert-warning h4.alert-heading {
        color: #343a40; /* Darker heading */
        font-weight: 700;
        font-size: 2rem;
    }
    .alert-warning p.lead {
        font-size: 1.15rem;
        color: #555;
    }
    .alert-warning .btn-warning {
        background-color: #ff9800; /* Button matches icon */
        border-color: #ff9800;
        color: white;
        font-weight: 600;
        padding: 12px 25px;
        border-radius: 30px;
        transition: all 0.3s ease;
    }
    .alert-warning .btn-warning:hover {
        background-color: #e68900;
        border-color: #e68900;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255,152,0,0.3);
    }

    /* Animation */
    .animate__fadeInSlideUp {
        animation-duration: 0.9s; /* Slightly slower for a more graceful entrance */
        animation-fill-mode: both;
        animation-name: fadeInSlideUp;
    }
    @keyframes fadeInSlideUp {
        from {
            opacity: 0;
            transform: translateY(30px); /* Deeper slide */
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="container py-5">
    <h1 class="text-center mb-5 checkout-header animate__animated animate__fadeInDown">Secure Checkout</h1>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 animate__animated animate__fadeInSlideUp">
                @if(empty($cartItems))
                    <div class="alert alert-warning text-center" role="alert">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <h4 class="alert-heading mb-3">Your cart is empty!</h4>
                        <p class="lead mb-4">It seems you haven't added any items yet. Please add delicious food to your cart to proceed with the order.</p>
                        <a href="{{ route('menu') }}" class="btn btn-warning btn-lg">
                            <i class="fas fa-utensils me-2"></i> Browse Menu
                        </a>
                    </div>
                @else
                    <h4 class="mb-4">Delivery Information</h4>
                    <form action="{{ route('place.order') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control @error('fullName') is-invalid @enderror" id="fullName" name="fullName" placeholder="John Doe" value="{{ old('fullName', $user->name ?? '') }}" required>
                                @error('fullName')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="name@example.com" value="{{ old('email', $user->email ?? '') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="+1 (555) 123-4567" value="{{ old('phone', $user->phone ?? '') }}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Delivery Address</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" placeholder="123 Main St" value="{{ old('address', $user->address ?? '') }}" required>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" placeholder="New York" value="{{ old('city', $user->city ?? '') }}" required>
                                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="zip" class="form-label">Zip Code</label>
                                <input type="text" class="form-control @error('zip') is-invalid @enderror" id="zip" name="zip" placeholder="10001" value="{{ old('zip', $user->zip_code ?? '') }}" required>
                                @error('zip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <h4 class="mt-5 mb-4">Payment Method</h4>
                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="cashOnDelivery" value="cod" {{ old('paymentMethod', 'cod') == 'cod' ? 'checked' : '' }}>
                                <label class="form-check-label" for="cashOnDelivery">
                                    <i class="fas fa-hand-holding-usd me-2"></i> Cash on Delivery (COD)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" value="credit" {{ old('paymentMethod') == 'credit' ? 'checked' : '' }}>
                                <label class="form-check-label" for="creditCard">
                                    <i class="fas fa-credit-card me-2"></i> Credit Card (Mock Payment)
                                </label>
                            </div>
                            @error('paymentMethod')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div id="creditCardDetails" class="mt-4" style="display: {{ old('paymentMethod') == 'credit' ? 'block' : 'none' }};">
                            <div class="mb-3">
                                <label for="cardNumber" class="form-label">Card Number</label>
                                <input type="text" class="form-control @error('cardNumber') is-invalid @enderror" id="cardNumber" name="cardNumber" placeholder="**** **** **** ****" value="{{ old('cardNumber') }}">
                                @error('cardNumber')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="expiryDate" class="form-label">Expiry Date (MM/YY)</label>
                                    <input type="text" class="form-control @error('expiryDate') is-invalid @enderror" id="expiryDate" name="expiryDate" placeholder="12/25" value="{{ old('expiryDate') }}">
                                    @error('expiryDate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" class="form-control @error('cvv') is-invalid @enderror" id="cvv" name="cvv" placeholder="123" value="{{ old('cvv') }}">
                                    @error('cvv')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <h4 class="mt-5 mb-4">Order Summary</h4>
                        <div class="order-summary-section">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Items Subtotal:</span>
                                <span id="checkout-subtotal">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Delivery Fee:</span>
                                <span id="checkout-delivery-fee">${{ number_format($deliveryFee, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                                <span>Total:</span>
                                <span id="checkout-total" class="text-primary">${{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-lock me-2"></i> Complete Order
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cashOnDeliveryRadio = document.getElementById('cashOnDelivery');
    const creditCardRadio = document.getElementById('creditCard');
    const creditCardDetailsDiv = document.getElementById('creditCardDetails');

    const cardNumberInput = document.getElementById('cardNumber');
    const expiryDateInput = document.getElementById('expiryDate');
    const cvvInput = document.getElementById('cvv');

    // Function to set/remove required attribute for credit card fields
    const setCreditCardRequired = (isRequired) => {
        if (isRequired) {
            cardNumberInput.setAttribute('required', 'required');
            expiryDateInput.setAttribute('required', 'required');
            cvvInput.setAttribute('required', 'required');
        } else {
            cardNumberInput.removeAttribute('required');
            expiryDateInput.removeAttribute('required');
            cvvInput.removeAttribute('required');
        }
    };

    // Toggle credit card details visibility and required attributes
    const toggleCreditCardDetails = () => {
        if (creditCardRadio.checked) {
            creditCardDetailsDiv.style.display = 'block';
            setCreditCardRequired(true);
        } else {
            creditCardDetailsDiv.style.display = 'none';
            setCreditCardRequired(false);
        }
    };

    // Event listeners
    cashOnDeliveryRadio.addEventListener('change', toggleCreditCardDetails);
    creditCardRadio.addEventListener('change', toggleCreditCardDetails);

    // Initial check on page load to match old() value and set required attributes
    toggleCreditCardDetails();

    // Basic expiry date formatting (MM/YY)
    expiryDateInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
        if (value.length > 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // Basic card number spacing (every 4 digits)
    cardNumberInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
        value = value.replace(/(.{4})/g, '$1 ').trim(); // Add space every 4 digits
        e.target.value = value;
    });

    // Basic CVV length limit
    cvvInput.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4); // Max 4 digits
    });
});
</script>
@endsection
