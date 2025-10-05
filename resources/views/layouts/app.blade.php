<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Ordering - @yield('title', 'Welcome to FoodieDelight')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-color: #ff4757; /* Vibrant red for accent */
            --secondary-color: #343a40; /* Dark for text, navbar */
            --light-bg: #f8f9fa; /* Light background */
            --dark-bg: #212529; /* Darker background for footer */
            --text-color: #495057; /* Default text color */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        /* Navbar */
        .navbar {
            background-color: var(--dark-bg) !important; /* Ensure it's truly dark */
            padding-top: 1rem;
            padding-bottom: 1rem;
        }
        .navbar-brand {
            font-family: 'Montserrat', sans-serif; /* A bolder font for the brand */
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
        }
        .navbar-brand img {
            height: 45px; /* Slightly larger logo */
            filter: drop-shadow(0 0 5px rgba(255, 71, 87, 0.5)); /* Subtle glow effect */
        }
        .nav-link {
            font-weight: 500;
            color: rgba(255, 255, 255, 0.75) !important;
            transition: color 0.3s ease;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.1);
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.5%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        .badge.bg-primary {
            background-color: var(--primary-color) !important;
            font-size: 0.75em;
            vertical-align: super;
            margin-left: 5px;
            padding: 0.3em 0.6em;
        }

        /* Hero Section (re-aligning with previous stylish version) */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://source.unsplash.com/1600x900/?food-delivery,restaurant') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 120px 0;
            min-height: 600px;
            display: flex;
            align-items: center;
            text-shadow: 0 4px 8px rgba(0,0,0,0.4);
        }

        /* Footer */
        .footer {
            background-color: var(--dark-bg);
            color: rgba(255, 255, 255, 0.8);
            padding: 40px 0;
            border-top: 5px solid var(--primary-color); /* A subtle accent line */
        }
        .footer a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer a:hover {
            color: white;
        }
        .footer .fab {
            font-size: 1.5rem;
            margin: 0 10px;
            transition: transform 0.2s ease;
        }
        .footer .fab:hover {
            transform: translateY(-3px);
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        /* Card and Button styling (to match previous stylish version) */
        .card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .product-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white; /* Changed button text color to white for better contrast */
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }
        .btn-primary:hover {
            background-color: #e63946;
            border-color: #e63946;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 71, 87, 0.4);
        }
        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }

        /* Specific badge styling for cart count */
        .nav-link .badge.bg-primary {
            background-color: #17a2b8 !important; /* Using a distinct color for the cart badge */
            color: white;
            padding: 0.4em 0.7em; /* Slightly larger padding for better visibility */
            font-size: 0.7em;
            vertical-align: middle;
            border-radius: 50rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top"> {{-- Added fixed-top for a sticky navbar --}}
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="https://placehold.co/45x45/ff4757/ffffff?text=FD" alt="FoodieDelight Logo" class="me-2 rounded-circle"> {{-- Updated logo placeholder --}}
                FoodieDelight
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('cart') ? 'active' : '' }}" href="{{ route('cart') }}">Cart <i class="fas fa-shopping-cart"></i> <span class="badge bg-primary rounded-pill">{{ session('cart_count', 0) }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link {{ Request::is('orders') ? 'active' : '' }}" href="{{ route('orders.index') }}">ViewOrders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Login</a> {{-- Add actual login route here --}}
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5 mt-5"> {{-- Added mt-5 to prevent content from hiding behind fixed navbar --}}
        @if (session('success'))
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="footer mt-auto">
        <div class="container text-center">
            <p class="mb-2">&copy; {{ date('Y') }} FoodieDelight. All rights reserved.</p>
            <div class="social-icons">
                <a href="#" class="mx-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="mx-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="mx-2"><i class="fab fa-instagram"></i></a> {{-- Corrected Font Awesome class --}}
            </div>
            <p class="text-muted small mt-2">Crafted with passion in Okara, Pakistan.</p> {{-- Local touch --}}
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
