<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Item | NeuLife</title>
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
    <div class="row justify-content-center">
        <div class="col-lg-8">
        {{-- BACK BUTTON ADDED HERE --}}
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Shop
        </a>
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Add New Item</h4>
                </div>
                <div class="card-body p-4">

                    {{-- Display Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Item Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Item Name</label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Enter item name" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea id="description" name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="4" placeholder="Enter item description" required>{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            {{-- Price --}}
                            <div class="col-md-4 mb-3">
                                <label for="price" class="form-label fw-bold">Price (₱)</label>
                                <input type="number" id="price" name="price"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price') }}" step="0.01" min="0.01" placeholder="0.00" required>
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Condition --}}              
                            <div class="col-md-4 mb-3">
                                <label for="condition" class="form-label fw-bold">Condition</label>
                                <select id="condition" name="condition"
                                        class="form-select @error('condition') is-invalid @enderror" required>
                                    <option value="" disabled selected>Select condition</option>
                                    
                                    {{-- Dynamic Conditions Loop --}}
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition }}" {{ old('condition') == $condition ? 'selected' : '' }}>{{ $condition }}</option>
                                    @endforeach
                                    {{-- End Dynamic Conditions Loop --}}

                                </select>
                                @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Category --}}
                            <div class="col-md-4 mb-3">
                                <label for="category" class="form-label fw-bold">Category</label>
                                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="" disabled selected>Select a category</option>
                                    
                                    {{-- Dynamic Categories Loop --}}
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                                    @endforeach
                                    {{-- End Dynamic Categories Loop --}}

                                </select>

                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Stock --}}
                            <div class="col-md-3 mb-3">
                                <label for="stock" class="form-label fw-bold">Stock</label>
                                <input type="number" id="stock" name="stock"
                                    class="form-control @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', 1) }}" min="0" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                        {{-- Image Upload --}}
                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">Upload Image</label>
                            <input type="file" id="image" name="image"
                                   class="form-control @error('image') is-invalid @enderror" accept="image/*" required>
                            <div class="form-text">Select an image (JPEG, PNG, etc.).</div>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-upload me-2"></i> Submit Item
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
