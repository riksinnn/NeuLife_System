<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
            .life-gradient {
                background: linear-gradient(90deg, #20B2AA 0%, #3CB371 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
    </style>

</head>
<body>
    <header class="bg-white shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-1 text-decoration-none">
                <img src="{{ asset('uploads/NeuLife Logo.png') }}"
                    alt="NeuLife Logo"
                    style="height: 55px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
                <h3 class="fw-bold mb-0">
                    <span class="text-primary">Neu</span><span class="life-gradient">Life</span>
                </h3>
            </a>
        </div>
    </header>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-lg">
                    {{-- CHANGED: Card Header color to bg-primary --}}
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Create Your NeuLife Account</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        {{-- 1. Display Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    {{-- Loop through and display all errors --}}
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- 2. The Registration Form --}}
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            
                            {{-- Name Input --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input id="name" 
                                       type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email Input --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input id="email" 
                                       type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password Input --}}
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" 
                                       type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       name="password" 
                                       required 
                                       autocomplete="new-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Confirm Password Input (Uses _confirmation convention for Laravel validation) --}}
                            <div class="mb-4">
                                <label for="password-confirm" class="form-label">Confirm Password</label>
                                <input id="password-confirm" 
                                       type="password" 
                                       class="form-control" 
                                       name="password_confirmation" 
                                       required 
                                       autocomplete="new-password">
                            </div>

                            {{-- Submit Button --}}
                            <div class="d-grid gap-2">
                                {{-- CHANGED: Button color to btn-primary --}}
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Register Account
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Footer Links --}}
                    <div class="card-footer text-center bg-light">
                        <p class="mt-2 mb-0">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Placeholder for Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>