<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop All Pre-Loved Products | NeuLife</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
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
        /* Sticky sidebar that respects navbar */
        .sticky-sidebar {
            position: sticky;
            top: 90px; /* Height of navbar + some spacing */
            align-self: flex-start;
        }
        .product-card-image {
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>

<body>

@php
    // cart count
    $cartCount = 0;
    foreach (session('cart', []) as $item) {
        $cartCount += $item['quantity'];
    }
@endphp

<header class="bg-white shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center gap-1">
            <img src="{{ asset('uploads/NeuLife Logo.png') }}" alt="NeuLife Logo" style="height: 55px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
            <h3 class="fw-bold mb-0">
                <span class="text-primary">Neu</span><span class="life-gradient">Life</span>
            </h3>
        </div>

        <nav class="d-none d-md-flex gap-4">
            <a href="{{ route('home') }}" class="text-secondary text-decoration-none">Home</a>
            <a href="{{ route('products.index') }}" class="text-primary fw-bold text-decoration-none">Products</a>
            <a href="{{ route('help.index') }}" class="text-secondary text-decoration-none">Help Center</a>
            <a href="{{ route('about.index') }}" class="text-secondary text-decoration-none">About Us</a>
        </nav>

        <div class="d-flex gap-3 fs-5">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Search products..." value="{{ request('search') }}"
                    style="width: 200px;">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <div class="position-relative">
                <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none">
                    <i class="fas fa-shopping-cart"></i>
                    @if ($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-primary" style="width: 16px; height: 16px; padding: 0; font-size: 0.65rem; display: flex; align-items: center; justify-content: center;">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>
            </div>

            <a href="{{ route('profile.index') }}" class="text-dark text-decoration-none">
                <i class="fas fa-user"></i>
            </a>
        </div>
    </div>
</header>

<main class="container my-5">

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">All Pre-Loved Items</h1>
        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="fas fa-tag me-1"></i> List an Item
        </a>
    </div>


    <div class="row g-4">

        <!-- ============ LEFT SIDEBAR FILTER ============ -->
        <div class="col-lg-3">
            <div class="card shadow-sm p-3 mb-4 sticky-sidebar">

                <form action="{{ route('products.index') }}" method="GET">

                    <h5 class="card-title mb-3">Filter & Sort</h5>

                    <!-- CATEGORY FILTER -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Categories</label>

                        @foreach (['Clothes','Sports','Electronics','Stationery','Books'] as $cat)
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input"
                                name="category[]" value="{{ $cat }}"
                                {{ in_array($cat, request('category', [])) ? 'checked' : '' }}>

                            <label class="form-check-label">{{ $cat }}</label>
                        </div>
                        @endforeach
                    </div>

                    <hr>

                    <!-- CONDITION FILTER -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Condition</label>

                        @foreach (['New','Like New','Used'] as $cond)
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input"
                                name="condition[]" value="{{ $cond }}"
                                {{ in_array($cond, request('condition', [])) ? 'checked' : '' }}>

                            <label class="form-check-label">{{ $cond }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- SORT FILTER -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sort By</label>
                        <select name="sort" class="form-select">
                            <option value="">Default</option>
                            <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_low_high" {{ request('sort')=='price_low_high' ? 'selected' : '' }}>
                                Price: Low → High
                            </option>
                            <option value="price_high_low" {{ request('sort')=='price_high_low' ? 'selected' : '' }}>
                                Price: High → Low
                            </option>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100 mt-2">Apply Filters</button>

                </form>

            </div>
        </div>

        <!-- ============ PRODUCTS GRID ============ -->
        <div class="col-lg-9">
            <div class="row g-4">

                @forelse ($products as $product)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="card h-100 shadow-sm">

                        <a href="{{ route('products.show', $product) }}">
                            <div class="position-relative">
                                <img src="{{ asset($product->image ?? 'uploads/products/placeholder.jpg') }}"
                                    class="card-img-top product-card-image">
                                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">
                                    Pre-Loved
                                </span>

                                @if(auth()->check() && auth()->id() == $product->user_id)
                                    <span class="badge bg-info text-dark position-absolute top-0 end-0 m-2">
                                        Your Item
                                    </span>
                                @endif
                            </div>
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1">
                                <a href="{{ route('products.show', $product) }}"
                                    class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h5>

                            <p class="small text-muted mb-2">{{ $product->category ?? 'Uncategorized' }}</p>

                            <p class="fw-bold mb-3">Condition:
                                <span class="badge bg-secondary">{{ $product->condition }}</span>
                            </p>
                            <p class="fw-bold fs-5 mt-auto">₱{{ number_format($product->price, 2) }}</p>
                            
                            @if(auth()->check() && auth()->id() == $product->user_id)
                                <button class="btn btn-secondary w-100" disabled>
                                    Your Item
                                </button>
                            @else
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">

                                    <button class="btn btn-success w-100"
                                        @disabled($product->stock == 0)>
                                        {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
                @empty


                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-box-open me-2"></i> No items found.
                    </div>
                </div>

                @endforelse
            </div>
            <div class="mt-5 d-flex justify-content-center w-100">
                {{ $products->appends(request()->query())->links() }}
            </div>

        </div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
