<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | NeuLife</title>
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
                {{-- BACK BUTTON --}}
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Shop
        </a>
        <h1 class="mb-4 text-dark">Order History</h1>

        <div class="row g-4">
            <!-- Left Sidebar Navigation -->
            <div class="col-md-3">
                <div class="list-group shadow-sm">
                    <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-gauge-high me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-edit me-2"></i> Edit Profile
                    </a>
                    <a href="{{ route('profile.orders') }}" class="list-group-item list-group-item-action active">
                        <i class="fas fa-box-archive me-2"></i> Order History
                    </a>
                    <a href="{{ route('profile.address') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-location-dot me-2"></i> Saved Addresses
                    </a>
                </div>
            </div>

            
                <!-- Orders Table -->
                    <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Order #</th>
                            <th>Items</th>
                            <th>Date Placed</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>

                                <td>
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->name }} x{{ $item->quantity }}</div>
                                    @endforeach
                                </td>

                                <td>{{ $order->created_at->format('M d, Y') }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($order->status ?? 'completed') }}
                                    </span>
                                </td>

                                <td>₱{{ number_format($order->total, 2) }}</td>

                                <td>
                                    <a href="{{ route('checkout.confirmation', $order->id) }}" class="btn btn-sm btn-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
