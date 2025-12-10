<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | NeuLife Sustainable Shopping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Custom style to mimic the subtle blue gradient background */
        .hero-gradient-bg {
            background-image: linear-gradient(to bottom right, #E8F5FF, #FFFFFF); /* Custom gradient for the left panel */
        }
        /* Style for the image container to enforce size and rounding */
        .hero-image-container {
            border-radius: 1.5rem !important; /* Larger rounded corners */
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important; /* Stronger shadow */
        }
        .stat-divider {
            border-top: 1px solid #e0e0e0;
        }
        /* Life gradient text */
        .life-gradient {
            background: linear-gradient(90deg, #20B2AA 0%, #3CB371 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        /* Fixed navbar on scroll */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
        }
    </style>
</head>
<body>
    {{-- Blade: @extends('layouts.app') would normally be here --}}
    
    <header class="bg-white shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <div class="d-flex align-items-center gap-1">
                <img src="{{ asset('uploads/NeuLife Logo.png') }}" alt="NeuLife Logo" style="height: 55px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
                <h3 class="fw-bold mb-0">
                    <span class="text-primary">Neu</span><span class="life-gradient">Life</span>
                </h3>
            </div>
            <nav class="d-none d-md-flex gap-4">
                <a href="{{ route('home') }}" class="text-primary fw-bold text-decoration-none">Home</a>
                <a href="{{ route('products.index') }}" class="text-secondary text-decoration-none">Products</a>
                <a href="{{ route('help.index') }}" class="text-secondary text-decoration-none">Help Center</a>
                <a href="{{ route('about.index') }}" class="text-secondary text-decoration-none">About Us</a>
            </nav>
            <div class="d-flex gap-3 align-items-center">
                @auth
                    {{-- Show cart and user icons when logged in --}}
                    <div class="position-relative">
                        @php
                            $cartCount = 0;
                            foreach (session('cart', []) as $item) {
                                $cartCount += $item['quantity'];
                            }
                        @endphp
                        <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none fs-5">
                            <i class="fas fa-shopping-cart"></i>
                            @if($cartCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-primary" style="width: 16px; height: 16px; padding: 0; font-size: 0.65rem; display: flex; align-items: center; justify-content: center;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                    <a href="{{ route('profile.index') }}" class="text-decoration-none text-dark fs-5">
                        <i class="fas fa-user"></i>
                    </a>
                @else
                    {{-- Show Sign In and Get Started buttons when not logged in --}}
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container my-5">
        
        <div class="row g-0 hero-image-container mb-5">
            
            <div class="col-lg-6 p-5 d-flex flex-column justify-content-between hero-gradient-bg">
                
                <div>
                    <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill mb-4">
                        Sustainable Shopping
                    </span>

                    <h1 class="display-3 fw-bold text-dark mb-4" style="line-height: 1.1;">
                        Give Pre-Loved Items a New Life
                    </h1>

                    <p class="fs-5 text-secondary mb-5" style="max-width: 90%;">
                        Discover unique second-hand treasures while reducing waste. Every purchase makes a positive impact on the planet.
                    </p>

                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 shadow-sm">
                            Start Shopping
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-5">
                            Sell Your Items
                        </a>
                    </div>
                </div>

                <div class="mt-5 pt-4 d-flex gap-5 stat-divider">
                    <div>
                        <p class="display-6 fw-bold text-dark mb-0">50K+</p>
                        <p class="text-muted">Items Sold</p>
                    </div>
                    <div>
                        <p class="display-6 fw-bold text-dark mb-0">15K+</p>
                        <p class="text-muted">Happy Customers</p>
                    </div>
                    <div>
                        <p class="display-6 fw-bold text-dark mb-0">8K+</p>
                        <p class="text-muted">Sellers</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 position-relative">
                <img src="https://thriftcart.com/hubfs/Thrift%20Cart.webp/shutterstock_2281837413.webp" alt="" class="w-100 h-100 object-fit-cover">
                
                <div class="position-absolute bottom-0 start-0 m-4 p-3 bg-white rounded-3 shadow-lg d-flex align-items-center gap-3">
                    <div class="p-2 rounded-circle bg-success-subtle">
                        {{-- Recycle Icon --}}
                        <i class="fas fa-recycle text-success fs-5"></i>
                    </div>
                    <div>
                        <p class="fs-5 fw-bold text-dark mb-0">2.5 Tons</p>
                        <p class="text-muted small mb-0">CO₂ Saved</p>
                    </div>
                </div>
            </div>

        </div>

        <h1 class="text-center mb-4">Explore Our Sustainable Categories</h1>
        
        {{-- Category List/Grid --}}
        <div class="row g-4 mb-5">
            @forelse ($categories as $category)
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('products.category', $category->slug) }}" class="card shadow-sm text-decoration-none h-100">
                        <img src="{{ $category->image_url ?? asset('images/default-category.jpg') }}" 
                             class="card-img-top" alt="{{ $category->name }}" style="height: 180px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title text-dark">{{ $category->name }}</h5>
                            <p class="card-text text-muted">{{ $category->products_count ?? '0' }} Products</p>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-center">No categories found yet.</p>
            @endforelse
        </div>
        
        <hr>

        {{-- Featured Products Section --}}
        <h2 class="mt-5 mb-4">Latest Eco-Friendly Finds</h2>
        
        <div class="row g-4">
            @forelse ($featuredProducts as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm">
                        <a href="{{ route('products.show', $product) }}">
                            <img src="{{ asset($product->image ?? 'uploads/products/placeholder.jpg') }}" 
                                 class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                            </h5>
                            <p class="text-muted">{{ $product->category ?? 'Uncategorized' }}</p>
                            <p class="fw-bold fs-5 mt-auto">₱{{ number_format($product->price, 2) }}</p>
                            
                            <form action="/cart/add" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No featured products available at the moment.</p>
            @endforelse
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <img src="{{ asset('uploads/NeuLife Logo.png') }}" alt="NeuLife Logo" style="height: 45px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
                        <h3 class="fw-bold mb-0">
                            <span style="color: #0d6efd;">Neu</span><span class="life-gradient">Life</span>
                        </h3>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <nav class="d-flex justify-content-center gap-4 mb-4">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none text-uppercase">Home</a>
                        <a href="{{ route('products.index') }}" class="text-white text-decoration-none text-uppercase">Products</a>
                        <a href="{{ route('help.index') }}" class="text-white text-decoration-none text-uppercase">Help Center</a>
                        <a href="{{ route('about.index') }}" class="text-white text-decoration-none text-uppercase">About</a>
                        <a href="{{ route('home') }}#contact" class="text-white text-decoration-none text-uppercase">Contact</a>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-muted mb-2" style="font-size: 0.9rem;">
                        <a href="#" class="text-muted text-decoration-none me-3">Terms & Conditions</a>
                        <a href="#" class="text-muted text-decoration-none">Privacy Policy</a>
                    </p>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Copyright © {{ date('Y') }} NeuLife. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    {{-- Placeholder for Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>