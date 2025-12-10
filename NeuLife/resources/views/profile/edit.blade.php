<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="bg-white shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <div class="h3 fw-bold text-primary">NeuLife</div>
        </div>
    </header>

    <div class="container my-5">

    {{-- BACK BUTTON ADDED HERE --}}
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Shop
        </a>
        <h1 class="mb-4 text-dark">Edit Account Details</h1>
        
        <div class="row g-4">
            {{-- Left Side: Profile Navigation (for context) --}}
            <div class="col-md-3">
                <div class="list-group shadow-sm">
                    <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-gauge-high me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('profile.edit', auth()->id()) }}" class="list-group-item list-group-item-action active" aria-current="true">
                        <i class="fas fa-user-edit me-2"></i> Edit Profile
                    </a>
                    <a href="{{ route('profile.orders') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-box-archive me-2"></i> Order History
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-location-dot me-2"></i> Saved Addresses
                    </a>
                </div>
            </div>

            {{-- Right Side: Profile Edit Forms --}}
            <div class="col-md-9">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Update Personal Information</h5>
                    </div>
                    <div class="card-body">
                        {{-- Form action targets the PUT/PATCH route for updating --}}
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT') {{-- Needed for Laravel's resource updates --}}

                            {{-- Validation Errors Display --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">Please correct the errors below.</div>
                            @endif
                            
                            {{-- Name Input --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input id="name" type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email Input --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input id="email" type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email', $user->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">
                                Save Changes
                            </button>
                        </form>
                    </div>
                </div>


                                {{-- Optional: Separate Card for Password Change --}}

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.updatePassword') }}">
                            @csrf
                            @method('PUT')

                            {{-- Current Password --}}
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input id="current_password" type="password" 
                                    class="form-control @error('current_password') is-invalid @enderror" 
                                    name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input id="password" type="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                <input id="password_confirmation" type="password" 
                                    class="form-control @error('password_confirmation') is-invalid @enderror" 
                                    name="password_confirmation" required>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-danger mt-2">
                                Update Password
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>