<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }}'s Profile | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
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
        <div class="h3 fw-bold text-primary">NeuLife</div>

        <nav class="d-none d-md-flex gap-4">
            <a href="{{ route('products.index') }}" class="text-primary fw-bold text-decoration-none">Shop</a>
            <a href="#" class="text-secondary text-decoration-none">Categories</a>
        </nav>

        <div class="d-flex gap-3 fs-5">
            <a href="{{ route('profile.index') }}" class="text-dark text-decoration-none">
                <i class="fas fa-user"></i>
            </a>

            <div class="position-relative">
                <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none">
                    <i class="fas fa-shopping-cart"></i>
                    @if ($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-primary fs-6">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</header>

<main class="container my-5">

    {{-- BACK BUTTON --}}
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="fas fa-arrow-left me-1"></i> Back to Shop
    </a>

    {{-- Seller Profile Header --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h2 class="mb-1">{{ $user->name }}</h2>
                    <p class="text-muted mb-0">
                        <i class="fas fa-calendar-alt me-1"></i> 
                        Member since {{ $user->created_at->format('M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Seller's Products --}}
    <h3 class="mb-4">{{ $user->name }}'s Listings</h3>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach ($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm">
                    <a href="{{ route('products.show', $product) }}">
                        <div class="position-relative">
                            <img src="{{ asset($product->image ?? 'uploads/products/placeholder.jpg') }}"
                                class="card-img-top product-card-image">
                            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">
                                Pre-Loved
                            </span>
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

                        <p class="fw-bold text-success mb-2">₱{{ number_format($product->price, 2) }}</p>

                        <p class="mb-3">Condition:
                            <span class="badge bg-secondary">{{ $product->condition }}</span>
                        </p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="quantity" value="1">

                            <button class="btn btn-success w-100"
                                @disabled($product->stock == 0)>
                                {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-box-open me-2"></i> This seller has no items listed yet.
        </div>
    @endif

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
