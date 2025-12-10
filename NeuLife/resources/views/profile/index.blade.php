<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account Dashboard | NeuLife</title>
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
                <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <a href="{{ route('profile.index') }}" class="text-primary text-decoration-none">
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
        
        <h1 class="mb-4 text-dark">My Account Dashboard</h1>
        
        {{-- Success/Status Message --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">

            {{-- LEFT SIDEBAR --}}
            <div class="col-md-3">
                <div class="sticky-top" style="top: 20px;">
                    <div class="list-group shadow-sm mb-4">
                        <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action active">
                            <i class="fas fa-gauge-high me-2"></i> Dashboard
                        </a>
                        <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-user-edit me-2"></i> Edit Profile
                        </a>
                        <a href="{{ route('profile.orders') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-box-archive me-2"></i> Order History
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-location-dot me-2"></i> Saved Addresses
                        </a>
                    </div>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}" class="d-grid">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-sign-out-alt me-2"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
            {{-- RIGHT SIDE ACCOUNT INFO --}}
            <div class="col-md-9">
                {{-- PERSONAL INFORMATION --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i> Personal Information</h5>
                    </div>
                    
                    <div class="card-body">
                        <p class="fs-5">Welcome back, <strong>{{ $user->name }}</strong>!</p>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4 fw-bold text-muted">Full Name:</div>
                            <div class="col-sm-8">{{ $user->name }}</div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-sm-4 fw-bold text-muted">Email Address:</div>
                            <div class="col-sm-8">{{ $user->email }}</div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-sm-4 fw-bold text-muted">Account Since:</div>
                            <div class="col-sm-8">{{ $user->created_at->format('M d, Y') }}</div>
                        </div>
                        
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary mt-4">
                            <i class="fas fa-pencil-alt me-1"></i> Go to Edit Details
                        </a>
                    </div>
                </div>

                {{-- MY CURRENT LISTINGS --}}
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-box-open me-2"></i> My Current Listings</h5>

                        <a href="{{ route('products.create') }}" class="btn btn-light btn-sm fw-bold">
                            <i class="fas fa-plus me-1"></i> List New Item
                        </a>
                    </div>

                    <div class="card-body p-0">
                        @forelse ($products as $product)
                            <div class="list-group-item p-3 d-flex align-items-center border-bottom">

                                {{-- Thumbnail --}}
                                <img src="{{ asset($product->image ?? 'images/default-product.jpg') }}"
                                    alt="{{ $product->name }}"
                                    style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px;"
                                    class="me-3">

                                {{-- Text --}}
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold">{{ $product->name }}</h6>
                                    <p class="mb-1 small text-muted">
                                        Condition: <span class="badge bg-secondary">{{ $product->condition }}</span>
                                        | Price: <span class="fw-bold text-success">₱{{ number_format($product->price, 2) }}</span>
                                    </p>
                                </div>

                                {{-- Actions --}}
                                <div class="ms-auto d-flex gap-2">

                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </button>
                                    </form>

                                </div>

                            </div>
                        @empty
                            <div class="p-4 text-center">
                                <i class="fas fa-tag fa-2x text-muted mb-3"></i>
                                <p class="mb-0">You haven't listed any products yet.</p>
                                <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">List your first item</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
        </div>

    </div> {{-- End Container --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
