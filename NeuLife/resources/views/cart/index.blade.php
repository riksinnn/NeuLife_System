<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart | NeuLife</title>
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
        /* Ensure footer stays at bottom */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .main-content {
            flex: 1;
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
                <a href="{{ route('home') }}" class="text-secondary text-decoration-none">Home</a>
                <a href="{{ route('products.index') }}" class="text-secondary text-decoration-none">Products</a>
                <a href="{{ route('help.index') }}" class="text-secondary text-decoration-none">Help Center</a>
                <a href="{{ route('about.index') }}" class="text-secondary text-decoration-none">About Us</a>
            </nav>
            
            <div class="d-flex gap-3 fs-5">
                <a href="{{ route('cart.index') }}" class="text-primary text-decoration-none">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <a href="{{ route('profile.index') }}" class="text-dark text-decoration-none">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </header>

    <div class="container my-5 main-content">
        <h1 class="mb-4">Your Cart</h1>

        
        {{-- Conditional Check: If cart is empty --}}
        @if (empty($cart))
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                <h4 class="alert-heading">Your cart is empty!</h4>
                <p>Time to find some pre-loved treasures.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Start Shopping</a>
            </div>
        @else
            <div class="row">
                {{-- Left Column: Item List --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-0">
                            
                            {{-- Item List Table --}}
                            <table class="table mb-0 table-borderless align-middle">
                                <thead>
                                    <tr class="text-uppercase small text-muted bg-light">
                                        <th scope="col" class="py-3 ps-4">Product</th>
                                        <th scope="col" class="py-3 text-center">Price</th>
                                        <th scope="col" class="py-3 text-center">Quantity</th>
                                        <th scope="col" class="py-3 text-center">Subtotal</th>
                                        <th scope="col" class="py-3 pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Blade Loop: Loop through Cart Items --}}
                                    @foreach ($cart as $productId => $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h6 class="mb-0">{{ $item['name'] }}</h6>
                                                    <p class="small text-muted mb-0">Product #{{ $productId }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">₱{{ number_format($item['price'], 2) }}</td>
                                        
                                        {{-- Quantity Editor Form --}}
                                        <td class="text-center">
                                            <form action="{{ route('cart.update', $productId) }}" method="POST" class="d-inline-flex align-items-center">
                                                @csrf
                                                <input type="number" 
                                                       name="quantity" 
                                                       value="{{ $item['quantity'] }}" 
                                                       min="1" 
                                                       class="form-control text-center mx-2" 
                                                       style="width: 70px;"
                                                       onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        
                                        <td class="text-center fw-bold">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                        
                                        {{-- Remove Item Form --}}
                                        <td class="text-center pe-4">
                                            <form action="{{ route('cart.remove', $productId) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Item">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-chevron-left me-2"></i>Continue Shopping
                    </a>
                </div>

                {{-- Right Column: Order Summary --}}
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Subtotal:</span>
                                    <span>₱{{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 2) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Shipping Estimate:</span>
                                    <span>₱0.00</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between fw-bold fs-5 bg-light mt-2">
                                    <span>Total:</span>
                                    <span>₱{{ number_format(collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']), 2) }}</span>
                                </li>
                            </ul>
                            
                            {{-- Proceed to Checkout Button --}}
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100 mt-4">
                                Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Placeholder for Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>