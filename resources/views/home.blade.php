@extends('layouts.app')

@section('title', 'Home - Delicious Food Delivered Fast')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f9;
        color: #343a40;
    }

    .hero-section {
        background: linear-gradient(rgba(62, 62, 100, 0.7), rgba(107, 107, 214, 0.986)), url('https://source.unsplash.com/1600x900/?food-delivery,restaurant') no-repeat center center;
        background-size: cover;
        color: #fff;
        padding: 140px 0;
        min-height: 620px;
        display: flex;
        align-items: center;
        text-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
    }

    .hero-section h1 {
        font-size: 4.5rem;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .hero-section p {
        font-size: 1.5rem;
        max-width: 750px;
        margin: 0 auto 40px;
        line-height: 1.7;
    }

    .btn-primary {
        background-color: #ff6b6b;
        border: none;
        padding: 14px 36px;
        font-weight: 600;
        border-radius: 50px;
        transition: 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
    }

    .btn-primary:hover {
        background-color: #e04949;
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(255, 107, 107, 0.4);
    }

    .btn-outline-light {
        color: #fff;
        border: 2px solid #fff;
        padding: 14px 36px;
        font-weight: 600;
        border-radius: 50px;
        transition: 0.3s ease;
    }

    .btn-outline-light:hover {
        background-color: #fff;
        color: #ff6b6b;
        transform: translateY(-3px);
    }

    h2 {
        font-size: 2.75rem;
        font-weight: 700;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 30px;
        color: #1e1e2f;
    }

    h2::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background-color: #ff6b6b;
        border-radius: 3px;
    }

    .card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.12);
    }

    .product-image {
        height: 230px;
        object-fit: cover;
    }

    .card-body {
        padding: 24px;
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e1e2f;
    }

    .card-text {
        color: #6c757d;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .card-price {
        font-size: 1.8rem;
        color: #ff6b6b;
        font-weight: bold;
    }

    .feature-card {
        background: #fff;
        border-radius: 16px;
        padding: 40px 30px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        transition: 0.4s ease;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 14px 32px rgba(0, 0, 0, 0.12);
    }

    .feature-card i {
        font-size: 3.5rem;
        color: #ff6b6b;
        margin-bottom: 20px;
    }

    .feature-card h5 {
        font-weight: 700;
        font-size: 1.6rem;
        color: #1e1e2f;
    }

    .feature-card p {
        font-size: 0.95rem;
        color: #6c757d;
        line-height: 1.6;
    }

    .animate__animated {
        visibility: hidden;
    }

    .animate__fadeInUp, .animate__fadeInDown, .animate__fadeIn {
        visibility: visible;
        animation-fill-mode: both;
    }
</style>

<div class="container-fluid hero-section text-center">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="animate__animated animate__fadeInDown">Your Culinary Journey Starts Here!</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Savor flavors from top local restaurants, delivered hot and fast to your doorstep.</p>
            <div class="animate__animated animate__fadeInUp animate__delay-2s">
                <a href="{{ route('menu') }}" class="btn btn-primary me-3">Explore Our Menu</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light">Get in Touch</a>
            </div>
        </div>
    </div>
</div>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center animate__animated animate__fadeIn">Featured Delicacies</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($featuredProducts as $product)
            <div class="col animate__animated animate__fadeInUp">
                <div class="card h-100">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="product-image">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="card-text">{{ $product['description'] }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top">
                            <span class="card-price">${{ number_format($product['price'], 2) }}</span>
                            <form method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-primary rounded-pill px-4 py-2">
                                    Add to Cart <i class="fas fa-cart-plus ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center animate__animated animate__fadeIn">
                <p class="lead text-muted">No featured products available. Check back soon!</p>
                <a href="{{ route('menu') }}" class="btn btn-outline-secondary mt-3 px-4 py-2">View All Dishes</a>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="animate__animated animate__fadeIn">Why Choose Us?</h2>
        <div class="row mt-4 justify-content-center g-4">
            <div class="col-md-4 animate__animated animate__fadeInUp animate__delay-1s">
                <div class="feature-card">
                    <i class="fas fa-motorcycle"></i>
                    <h5>Lightning-Fast Delivery</h5>
                    <p>Enjoy hot, delicious meals at your doorstep — fast, fresh, and reliable.</p>
                </div>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp animate__delay-1-5s">
                <div class="feature-card">
                    <i class="fas fa-utensils"></i>
                    <h5>Unmatched Quality</h5>
                    <p>Partnered with top restaurants for authentic, flavor-packed food experiences.</p>
                </div>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <h5>24/7 Support</h5>
                    <p>Our dedicated team ensures a smooth and satisfying ordering journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
