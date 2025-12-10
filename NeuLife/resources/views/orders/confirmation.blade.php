<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .confirmation-icon {
            font-size: 5rem;
            color: #198754; /* Bootstrap success green */
            margin-bottom: 1rem;
        }
        .summary-box {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 2rem;
        }
        .address-box {
            border-left: 3px solid #0d6efd; /* Primary blue border */
            padding-left: 1rem;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 0.25rem;
        }
    </style>
</head>
<body>
    {{-- Simple Header --}}
    <header class="bg-white shadow-sm mb-4">
        <div class="container d-flex justify-content-center align-items-center py-3">
            <div class="h3 fw-bold text-primary">NeuLife</div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg text-center p-5">
                    
                    {{-- Confirmation Header --}}
                    <i class="fas fa-check-circle confirmation-icon mx-auto"></i>
                    <h1 class="text-success mb-2">Order Confirmed!</h1>
                    <p class="lead mb-4">Your order (ID: <span class="fw-bold text-dark">{{ $order->order_number ?? 'N/A' }}</span>) has been successfully placed.</p>
                    <p class="text-muted">You will receive an email confirmation shortly with tracking details.</p>

                    <hr class="my-4">

                    <div class="row text-start g-4">
                        
                        {{-- Shipping Address Details --}}
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3 text-primary">Shipping Address</h5>
                            <div class="address-box">
                                <p class="mb-1 fw-bold">{{ $order->shipping_name ?? 'Customer Name' }}</p>
                                <p class="mb-1">{{ $order->shipping_address_line_1 ?? '123 E-Commerce Lane' }}</p>
                                <p class="mb-1">{{ $order->shipping_city ?? 'Anytown' }}, {{ $order->shipping_state ?? 'CA' }} {{ $order->shipping_zip ?? '90210' }}</p>
                                <p class="mb-0 text-muted">{{ $order->shipping_email ?? 'email@example.com' }}</p>
                            </div>
                        </div>

                        {{-- Order & Payment Info --}}
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3 text-primary">Order Information</h5>
                            <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('M d, Y') ?? date('M d, Y') }}</p>
                            <p class="mb-1"><strong>Payment:</strong> {{ $order->payment_method ?? 'Credit Card' }}</p>
                            <p class="mb-1"><strong>Shipping:</strong> Standard ({{ $order->shipping_method ?? '3-5 Days' }})</p>
                            <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">{{ $order->status ?? 'Processing' }}</span></p>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Order Summary --}}
                    <h4 class="text-start fw-bold mb-3">Items Ordered</h4>
                    <ul class="list-group list-group-flush mb-4 border rounded">
                        {{-- Loop through order items. Assuming $order->items contains product details --}}
                        @if (isset($order->items) && count($order->items) > 0)
                            @foreach ($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        {{-- Image access needs to be customized based on your data structure --}}
                                        <img src="{{ asset($item->product->image ?? 'images/default-product.jpg') }}" alt="{{ $item->product->name ?? 'Item' }}" class="product-img me-3">
                                        <div>
                                            <p class="fw-bold mb-0">{{ $item->product->name ?? 'Product Name' }}</p>
                                            <small class="text-muted">Qty: {{ $item->quantity }} @ ₱{{ number_format($item->price, 2) }}</small>
                                        </div>
                                    </div>
                                    <span class="fw-bold">₱{{ number_format($item->quantity * $item->price, 2) }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="list-group-item text-center text-muted">No items found for this order.</li>
                        @endif
                    </ul>

                    {{-- Price Breakdown --}}
                    <div class="summary-box text-end">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span class="fw-bold">₱{{ number_format($order->subtotal ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span class="fw-bold">₱{{ number_format($order->shipping_cost ?? 0, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-top pt-2">
                            <span class="fs-4 text-primary">Total:</span>
                            <strong class="fs-4 text-primary">₱{{ number_format($order->total_amount ?? 0, 2) }}</strong>
                        </div>
                    </div>
                    
                    {{-- Final Actions --}}
                    <div class="mt-4 d-flex justify-content-center gap-3">
                        <a href="{{ route('profile.orders') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-list-alt me-1"></i> View Order History
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-shopping-bag me-1"></i> Continue Shopping
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    {{-- Bootstrap JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>