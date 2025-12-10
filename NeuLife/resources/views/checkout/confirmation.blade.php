<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation #{{ $order->id }} | NeuLife</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .confirmation-box {
            max-width: 800px;
            margin: 50px auto;
            border-top: 5px solid #198754; /* Success green */
            border-radius: 8px;
        }
        .receipt-list .list-group-item:last-child {
            border-bottom: 2px solid #000;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="confirmation-box p-4 p-md-5 shadow-lg bg-white">
            
            {{-- Header/Success Message --}}
            <div class="text-center mb-5">
                <i class="fas fa-check-circle text-success display-1 mb-3"></i>
                <h1 class="display-5 fw-bold text-success">Order Placed!</h1>
                <p class="lead text-muted">Your order has been confirmed and is being processed.</p>
                <h2 class="mt-3">Order #<span class="text-primary">{{ $order->id }}</span></h2>
                <p class="text-muted small mb-1">Order Date: {{ $order->created_at->format('F d, Y h:i A') }}</p>
                
                @php
                    // Calculate estimated delivery date based on shipping method
                    $estimatedDays = $order->shipping_method === 'express' ? 2 : 7;
                    $minDays = $order->shipping_method === 'express' ? 1 : 3;
                    $estimatedDelivery = $order->created_at->copy()->addDays($estimatedDays);
                    $minDelivery = $order->created_at->copy()->addDays($minDays);
                @endphp
                
                <p class="text-success fw-bold small">
                    <i class="fas fa-truck me-1"></i>
                    Estimated Delivery: {{ $minDelivery->format('F d, Y') }} - {{ $estimatedDelivery->format('F d, Y') }}
                    <span class="text-muted">({{ $order->shipping_method === 'express' ? '1-2 days' : '3-7 days' }})</span>
                </p>
            </div>
            
            <div class="row">
                
                {{-- LEFT COLUMN: Shipping & Payment Details --}}
                <div class="col-md-6 border-end-md">
                    
                    <h4 class="mb-3 text-primary"><i class="fas fa-map-marked-alt me-2"></i> Shipping Details</h4>
                    <p class="mb-1"><strong>Name:</strong> {{ $order->full_name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $order->phone }}</p>
                    <p class="mb-1"><strong>Address:</strong> {{ $order->address }}</p>
                    <hr>
                    <p class="mb-1"><strong>Shipping Method:</strong> <span class="fw-bold">{{ ucfirst($order->shipping_method) }}</span></p>
                    
                    {{-- NEW: Payment Method --}}
                    <h4 class="mt-4 mb-3 text-primary"><i class="fas fa-money-check-alt me-2"></i> Payment Method</h4>
                    <p class="mb-1">
                        <strong>Method:</strong> 
                        <span class="fw-bold text-success">{{ ucfirst($order->payment_method) }}</span>
                    </p>
                    <p class="text-muted small">
                        @if($order->payment_method == 'cod')
                            Please prepare the exact amount upon delivery.
                        @else
                            Payment was processed successfully.
                        @endif
                    </p>
                </div>
                
                {{-- RIGHT COLUMN: Order Summary/Receipt --}}
                <div class="col-md-6">
                    <h4 class="mb-3 text-primary"><i class="fas fa-box-open me-2"></i> Items Purchased</h4>

                    <div class="card p-3 bg-light">
                        
                        {{-- Cart Items --}}
                        <ul class="list-group list-group-flush bg-light receipt-list mb-3">
                            @foreach ($order->items as $item)
                                <li class="list-group-item bg-light d-flex justify-content-between lh-sm">
                                    <div>
                                        <h6 class="my-0">{{ $item['name'] }}</h6>
                                        <small class="text-muted">Qty: {{ $item['quantity'] }} @ ₱{{ number_format($item['price'], 2) }} each</small>
                                    </div>
                                    <span class="text-dark fw-bold">
                                        ₱{{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Totals --}}
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-light d-flex justify-content-between">
                                <span>Subtotal</span>
                                <strong>₱{{ number_format($order->subtotal, 2) }}</strong>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between">
                                <span>Shipping ({{ ucfirst($order->shipping_method) }})</span>
                                <strong>₱{{ number_format($order->shipping_cost, 2) }}</strong>
                            </li>
                            <li class="list-group-item bg-light d-flex justify-content-between fw-bold fs-5 text-success">
                                <span>ORDER TOTAL</span>
                                <span>₱{{ number_format($order->total, 2) }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr class="my-5">

            <div class="text-center">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg me-3">
                    <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                </a>
                {{-- You might need to confirm the route name for viewing all orders --}}
                <a href="{{ route('profile.orders') }}" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-clipboard-list me-2"></i> View Order History
                </a>
            </div>

        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>