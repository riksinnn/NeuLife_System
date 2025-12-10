<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | Pre-Loved Details</title> 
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

            {{-- Right side icons --}}
            <div class="d-flex align-items-center gap-3">
                {{-- Cart --}}
                <div class="position-relative">
                    <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none fs-5">
                        <i class="fas fa-shopping-cart"></i>
                        @if ($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-primary fs-6">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>

                {{-- Profile --}}
                <a href="{{ route('profile.index') }}" class="text-dark text-decoration-none fs-5">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </header>


    <div class="container my-5">

        {{-- BACK BUTTON --}}
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Shop
        </a>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Product Details Section --}}
        <div class="row">
            <!-- Left Column: Product Image -->
            <div class="col-md-6">
                <div class="image-container rounded shadow-sm overflow-hidden" style="height: 600px; cursor: pointer;">
                    <img src="{{ asset($product->image ?? 'uploads/products/placeholder.jpg') }}" 
                        class="w-100 h-100" 
                        style="object-fit: cover;" 
                        alt="{{ $product->name }}" 
                        data-bs-toggle="modal" 
                        data-bs-target="#productImageModal">
                </div>
            </div>
            
            {{-- Right Column: Details and Purchase --}}
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold p-2">PRE-LOVED ITEM</span>
                    <p class="text-muted mb-0">{{ $product->category->name ?? 'General' }}</p>
                </div>
                <h1>{{ $product->name }}</h1>                {{-- SELLER NAME ADDED HERE --}}
                <p class="text-muted mb-3">
                    Sold by: 
                    <strong>
                        {{ $product->user->name ?? 'N/A' }} 
                    </strong>
                    @if($product->user)
                        <a href="{{ route('profile.show', $product->user->id) }}" class="text-decoration-none small ms-2" data-bs-toggle="tooltip" title="View seller profile">
                            <i class="fas fa-store"></i> 
                        </a>
                    @endif
                </p>
                {{-- END SELLER NAME --}}

                <h2 class="text-success fw-bold">₱{{ number_format($product->price, 2) }}</h2>

                <hr>
                
                {{-- HIGHLIGHT: Prominently display condition --}}
                <div class="mb-3">
                    <p class="fw-bold mb-1">Item Condition:</p>
                    <span class="badge bg-dark fs-6 p-2">{{ $product->condition }}</span>
               {{-- Description and Sustainability Details --}}
                        <p>{!! nl2br(e($product->description)) !!}</p>
                </div>

                {{-- Stock Check --}}
                <p class="fw-bold @if($product->stock > 0) text-primary @else text-danger @endif">
                    Stock: 
                    @if($product->stock > 0)
                        In Stock ({{ $product->stock }} available)
                    @else
                        Out of Stock
                    @endif
                </p>

                <div class="mt-4">
                    {{-- Add to Cart Form --}}
                    @if(auth()->check() && auth()->id() == $product->user_id)
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-user"></i> Your Item
                        </button>
                    @else
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" name="quantity" id="quantity" class="form-control w-25" value="1" min="1" max="{{ $product->stock }}" @disabled($product->stock == 0)>
                            </div>

                            <button type="submit" class="btn btn-lg btn-success" @disabled($product->stock == 0)>
                                <i class="fas fa-shopping-cart"></i> {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

                        <!-- Modal for Main Product Image -->
            <div class="modal fade" id="productImageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0">
                    <img src="{{ asset($product->image ?? 'uploads/products/placeholder.jpg') }}" class="w-100 rounded" alt="{{ $product->name }}">
                </div>
                </div>
            </div>
            </div>
        </div>

        <hr class="my-5">
            
            {{-- HIGHLIGHT: Sustainability Impact --}}
            <div class="col-12 mt-4 p-4 bg-light rounded">
                <h4 class="text-success"><i class="fas fa-leaf me-2"></i> Your Sustainable Impact</h4>
                <p class="mb-1">By buying this pre-loved item, you are:</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-success me-2"></i> Diverting waste from a landfill.</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Saving an estimated **15 lbs of CO2** emissions.</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Supporting circular fashion/economy.</li>
                </ul>
            </div>
        </div>
        
        <hr class="my-5">

        {{-- Recommended Items Section --}}
        <h3>More Pre-Loved Finds</h3>
            <div class="row g-4">
                @forelse ($recommendedItems as $recommendedProduct)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <a href="{{ route('products.show', $recommendedProduct) }}">
                                <img src="{{ asset($recommendedProduct->image ?? 'uploads/products/placeholder.jpg') }}" 
                                    class="card-img-top recommended-img" 
                                    alt="{{ $recommendedProduct->name }}" style="height: 200px; object-fit: cover;">
                            </a>
                            <div class="card-body">
                                <h6 class="card-title">{{ $recommendedProduct->name }}</h6>
                                <p class="mb-0">₱{{ number_format($recommendedProduct->price, 2) }}</p>
                            </div>
                        </div>
                    </div>
            @empty
                <p>No recommended products found.</p>
            @endforelse
        </div>

        <style>
        .recommended-img {
            height: 300px;          /* Set a fixed height */
            object-fit: cover;      /* Fill container without stretching */
            width: 100%; 
        }
        </style>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>