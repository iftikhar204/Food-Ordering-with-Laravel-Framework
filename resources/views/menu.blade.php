@extends('layouts.app')

@section('title', 'Our Delicious Menu')

@section('content')
<style>
    /* Specific styles for the menu page */
    .menu-header {
        font-family: 'Montserrat', sans-serif; /* Use the heading font */
        font-weight: 700;
        font-size: 3.5rem; /* Larger heading */
        color: var(--secondary-color); /* Dark text color */
        position: relative;
        padding-bottom: 20px; /* Space for the accent line */
    }
    .menu-header::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 100px; /* Longer accent line */
        height: 5px;
        background-color: var(--primary-color); /* Accent color */
        border-radius: 3px;
    }

    .category-filter {
        display: flex;
        flex-wrap: wrap; /* Allow wrapping on smaller screens */
        justify-content: center;
        gap: 10px; /* Space between buttons */
        margin-bottom: 4rem; /* More space below filters */
    }
    .category-filter .btn {
        font-weight: 500;
        padding: 10px 25px; /* More padding for buttons */
        border-radius: 50px; /* Fully rounded pills */
        transition: all 0.3s ease;
        border: 2px solid var(--primary-color); /* Stronger border */
        color: var(--primary-color); /* Text color matches primary */
        background-color: transparent;
    }
    .category-filter .btn:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-2px); /* Subtle lift */
    }
    .category-filter .btn.active {
        background-color: var(--primary-color);
        color: white;
        box-shadow: 0 4px 10px rgba(255, 71, 87, 0.3); /* Shadow for active button */
    }

    /* Product Card Overrides/Enhancements (from layouts.app) */
    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 25px;
    }
    .card-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--secondary-color);
        margin-bottom: 0.5rem;
    }
    .card-text {
        font-size: 0.95rem; /* Slightly smaller for descriptions */
        color: var(--text-color);
        line-height: 1.5;
        flex-grow: 1; /* Allows description to take available space */
        margin-bottom: 1.5rem;
    }
    .card-price {
        font-size: 2.2rem; /* Larger price font */
        font-weight: 700;
        color: var(--primary-color);
    }
    .card-body .d-flex {
        border-top: 1px solid #eee;
        padding-top: 20px;
        margin-top: 15px; /* Ensures space above price/button */
    }
    .add-to-cart-btn {
        padding: 10px 25px; /* Refined padding */
        font-size: 0.95rem;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 8px; /* Space between text and icon */
    }
    .add-to-cart-btn i {
        font-size: 1rem;
    }

    /* Empty state */
    .empty-menu-message {
        padding: 60px 0;
        font-size: 1.5rem;
        color: var(--text-color);
    }
    .empty-menu-message .btn {
        margin-top: 20px;
    }
</style>

<div class="container py-5">
    <h1 class="text-center mb-5 menu-header animate__animated animate__fadeInDown">Our Delicious Menu</h1>

    <div class="row mb-5 justify-content-center">
        <div class="col-lg-10">
            <div class="category-filter animate__animated animate__fadeInUp animate__delay-1s" role="group" aria-label="Menu Categories">
                <a href="{{ route('menu', ['category' => 'all']) }}" class="btn {{ request('category', 'all') == 'all' ? 'active' : '' }}">All</a>
                <a href="{{ route('menu', ['category' => 'Burgers']) }}" class="btn {{ request('category') == 'Burgers' ? 'active' : '' }}">Burgers</a>
                <a href="{{ route('menu', ['category' => 'Pizzas']) }}" class="btn {{ request('category') == 'Pizzas' ? 'active' : '' }}">Pizzas</a>
                <a href="{{ route('menu', ['category' => 'Pastas']) }}" class="btn {{ request('category') == 'Pastas' ? 'active' : '' }}">Pastas</a>
                <a href="{{ route('menu', ['category' => 'Desserts']) }}" class="btn {{ request('category') == 'Desserts' ? 'active' : '' }}">Desserts</a>
                <a href="{{ route('menu', ['category' => 'Drinks']) }}" class="btn {{ request('category') == 'Drinks' ? 'active' : '' }}">Drinks</a>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($products as $index => $product)
        {{-- Added animate__animated and animate__fadeInUp with delay for staggered animation --}}
        <div class="col animate__animated animate__fadeInUp animate__delay-{{ $index * 0.1 }}s">
            <div class="card h-100">
                <img src="{{ $product['image'] }}" class="card-img-top product-image" alt="{{ $product['name'] }}">
                <div class="card-body">
                    <div>
                        <h5 class="card-title">{{ $product['name'] }}</h5>
                        <p class="card-text">{{ $product['description'] }}</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="card-price">${{ number_format($product['price'], 2) }}</span>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary add-to-cart-btn">
                                Add to Cart <i class="fas fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center empty-menu-message animate__animated animate__fadeIn animate__delay-1s">
                <p class="lead">Oops! It looks like we're fresh out of dishes in this category.</p>
                <p>Please check back later or explore our <a href="{{ route('menu', ['category' => 'all']) }}" class="btn btn-outline-primary rounded-pill">full menu</a> for more delicious options!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
