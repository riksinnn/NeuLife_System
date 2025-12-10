<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Styles for the main payment selection buttons */
        .payment-btn-group input[type="radio"] {
            position: absolute;
            opacity: 0;
        }
        .payment-btn-group label {
            display: inline-block;
            cursor: pointer;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            transition: all 0.2s;
        }
        .payment-btn-group input[type="radio"]:checked + label {
            background-color: #0d6efd; /* Primary blue */
            color: white;
            border-color: #0d6efd;
        }
        /* Styles for card type selection inside the details box */
        .card-type-icon {
            width: 84px; 
            height: 61px;
            object-fit: contain; 
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 5px;
            cursor: pointer;
            opacity: 0.6;
            transition: all 0.2s;
        }
        .card-type-icon.selected {
            border-color: #0d6efd;
            box-shadow: 0 0 0 2px #0d6efd;
            opacity: 1;
        }
    </style>
</head>
<body>
    <header class="bg-white shadow-sm mb-4"></header>

    <div class="container my-5">
        {{-- BACK BUTTON --}}
        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Cart
        </a>

        <h1 class="mb-4">Secure Checkout</h1>

        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Main Checkout Form --}}
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="row g-5">
                
                {{-- LEFT COLUMN: SHIPPING & PAYMENT DETAILS (col-md-7) --}}
                <div class="col-md-7 col-lg-8">

                    {{-- 1. Payment Method TABS/Selector --}}
                    <h4 class="mb-3">Select Payment Method</h4>
                    <div class="d-flex gap-3 mb-4 payment-btn-group">
                        {{-- CREDIT CARD --}}
                        <div class="form-check p-0">
                            <input id="card" name="payment_method" type="radio" value="card" required checked>
                            <label for="card" class="btn btn-outline-primary">
                                <i class="fas fa-credit-card me-1"></i> Credit/Debit Card
                            </label>
                        </div>
                        {{-- CASH ON DELIVERY (COD) --}}
                        <div class="form-check p-0">
                            <input id="cod" name="payment_method" type="radio" value="cod" required>
                            <label for="cod" class="btn btn-outline-primary">
                                <i class="fas fa-money-bill-wave me-1"></i> Cash on Delivery
                            </label>
                        </div>
                    </div>
                    
                    {{-- 2. BILLING ADDRESS --}}
                    <h4 class="d-flex align-items-center mb-3">
                        <span class="badge bg-secondary me-2">1</span> Billing Address
                    </h4>
                    <div class="card p-4 mb-5 shadow-sm">
                        <div class="row g-3">
                            {{-- Full Name --}}
                            <div class="col-12">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                    required value="{{ old('full_name', $user->name ?? '') }}">
                                @error('full_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email Address --}}
                            <div class="col-12">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="you@example.com" required value="{{ old('email', $user->email ?? '') }}">
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Address --}}
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address"
                                    placeholder="1234 Main St" required value="{{ old('address', $user->address ?? '') }}">
                                @error('address')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone Number --}}
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone"
                                    required value="{{ old('phone', $user->phone ?? '') }}">
                                @error('phone')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Postal Code (OPTIONAL) --}}
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Postal Code <span class="text-muted">(Optional)</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="postal_code" 
                                       name="postal_code"
                                       maxlength="4"        
                                       minlength="4"        
                                       inputmode="numeric"  
                                       pattern="\d{4}"       
                                       value="{{ old('postal_code', $user->postal_code ?? '') }}">
                                @error('postal_code')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- 3. Payment Details (This whole container toggles visibility) --}}
                    <div id="payment-details-container">
                        
                       {{-- CARD DETAILS BLOCK (Visible only when 'card' is selected) --}}
<div id="card-details-fields">
    <h4 class="d-flex align-items-center mb-3">
        <span class="badge bg-secondary me-2">2</span> Card Details
    </h4>
    <div class="card p-4 shadow-sm">
        <h6 class="mb-3 text-muted">Select Card Type:</h6>
        {{-- Card Type Selection (Keep this block as is) --}}
        <div class="mb-4 d-flex gap-3">
            <input type="radio" name="card_type" id="visa_radio" value="visa" class="d-none" checked>
            <label for="visa_radio">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/1200px-Visa_Inc._logo.svg.png" 
                     alt="Visa" class="card-type-icon selected" id="visa_icon">
            </label>

            <input type="radio" name="card_type" id="mastercard_radio" value="mastercard" class="d-none">
            <label for="mastercard_radio">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/MasterCard_Logo.svg/1200px-MasterCard_Logo.svg.png" 
                     alt="Mastercard" class="card-type-icon" id="mastercard_icon">
            </label>
            
            <input type="radio" name="card_type" id="amex_radio" value="amex" class="d-none">
            <label for="amex_radio">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/American_Express_logo_%282018%29.svg/1200px-American_Express_logo_%282018%29.svg.png" 
                     alt="American Express" class="card-type-icon" id="amex_icon">
            </label>
        </div>
        
        <div class="row g-3">
            {{-- Name on Card --}}
            <div class="col-12">
                <label for="name_on_card" class="form-label">Name on Card</label>
                <input type="text" name="name_on_card" id="name_on_card" class="form-control" value="{{ old('name_on_card') }}">
                {{-- FIX: Add Error Display --}}
                @error('name_on_card')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Card Number --}}
            <div class="col-12">
                <label for="card_number" class="form-label">Card Number</label>
                <div class="input-group">
                    <input type="text" name="card_number" id="card_number" class="form-control" placeholder="0000-0000-0000-0000" value="{{ old('card_number') }}">
                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                </div>
                {{-- FIX: Add Error Display --}}
                @error('card_number')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            {{-- CVV --}}
            <div class="col-md-4">
                <label for="cvc" class="form-label">CVV Number</label>
                <div class="input-group">
                    <input type="text" 
                            name="cvc" 
                            id="cvc" 
                            class="form-control"
                            maxlength="4"        
                            inputmode="numeric"  
                            pattern="\d{3,4}"
                            value="{{ old('cvc') }}">
                    <span class="input-group-text" data-bs-toggle="tooltip" title="3- or 4-digit code on the back/front of the card">
                        <i class="fas fa-question-circle"></i>
                    </span>
                </div>
                {{-- FIX: Add Error Display --}}
                @error('cvc')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Exp. Month --}}
            <div class="col-md-4">
                <label for="expiry_month" class="form-label">Exp. Month</label>
                <select class="form-select" id="expiry_month" name="expiry_month">
                    <option value="">Month</option>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ sprintf('%02d', $m) }}" {{ old('expiry_month') == sprintf('%02d', $m) ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                        </option>
                    @endfor
                </select>
                {{-- FIX: Add Error Display --}}
                @error('expiry_month')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- Exp. Year --}}
            <div class="col-md-4">
                <label for="expiry_year" class="form-label">Exp. Year</label>
                <select class="form-select" id="expiry_year" name="expiry_year">
                    <option value="">Year</option>
                    @for ($y = date('Y'); $y <= date('Y') + 10; $y++)
                        <option value="{{ $y }}" {{ old('expiry_year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                {{-- FIX: Add Error Display --}}
                @error('expiry_year')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
                        {{-- COD DETAILS BLOCK (Visible only when 'cod' is selected) --}}
                        <div id="cod-details-fields" class="mt-4 d-none">
                            <h4 class="mb-3">Cash on Delivery</h4>
                            <div class="card p-4 shadow-sm">
                                <p>Please prepare the exact amount upon delivery. A representative will contact you to confirm the order.</p>
                            </div>
                        </div>
                        
                    </div>


                    {{-- 4. Shipping Method --}}
                    <h4 class="mb-3 mt-5">Shipping Method</h4>
                    <div class="my-3 card p-4 mb-4 shadow-sm">
                        <div class="form-check">
                            <input id="standard" name="shipping_method" type="radio"
                                    class="form-check-input" value="standard" required checked>
                            <label class="form-check-label" for="standard">
                                Standard Shipping (3-7 days) - ₱{{ number_format($shippingOptions['standard'], 2) }}
                            </label>
                        </div>

                        <div class="form-check">
                            <input id="express" name="shipping_method" type="radio"
                                    class="form-check-input" value="express">
                            <label class="form-check-label" for="express">
                                Express Shipping (1-2 days) - ₱{{ number_format($shippingOptions['express'], 2) }}
                            </label>
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN: ORDER SUMMARY (col-md-5) --}}
                <div class="col-md-5 col-lg-4 order-md-last">
                    <div class="card shadow-lg sticky-top" style="top: 20px;">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Order Summary</h4>
                        </div>
                        <div class="card-body">
                            {{-- Purchased Items Summary --}}
                            <ul class="list-group list-group-flush mb-3">
                                @foreach ($cart['items'] as $item)
                                    <li class="list-group-item d-flex justify-content-between lh-sm">
                                        <div>
                                            <h6 class="my-0">{{ $item['name'] }}</h6>
                                            <small class="text-muted">Qty: {{ $item['quantity'] }}</small>
                                        </div>
                                        <span class="text-muted">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    </li>
                                @endforeach
                                
                                <li class="list-group-item d-flex justify-content-between bg-light">
                                    <span>Subtotal (PHP)</span>
                                    <strong>₱{{ number_format($cart['subtotal'], 2) }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between bg-light">
                                    <span>Shipping Cost</span>
                                    <strong id="shipping-display">₱{{ number_format($cart['shipping_cost'], 2) }}</strong>
                                </li>
                            </ul>

                            <hr class="my-3">

                            {{-- Final Total --}}
                            <div class="d-flex justify-content-between fw-bold fs-4 text-primary">
                                <span>Order Total</span>
                                <span id="total-display">₱{{ number_format($cart['total'], 2) }}</span>
                            </div>

                            {{-- Submit Order Button --}}
                            <button class="w-100 btn btn-success btn-lg mt-4" type="submit" id="place-order-btn">
                                <i class=""></i> Place Order
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- FORM SUBMISSION DEBUGGING ---
    const checkoutForm = document.querySelector('form');
    const submitBtn = document.getElementById('place-order-btn');
    
    checkoutForm.addEventListener('submit', function(e) {
        console.log('Form is submitting...');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    });
    
    // --- 1. Shipping Total Update (Standard Logic) ---
    const shippingRadios = document.querySelectorAll('input[name="shipping_method"]');
    const subtotal = {{ $cart['subtotal'] }};
    const shippingOptions = {
        standard: {{ $shippingOptions['standard'] }},
        express: {{ $shippingOptions['express'] }}
    };
    function updateOrderTotal() {
        const selectedMethod = document.querySelector('input[name="shipping_method"]:checked').value;
        const shippingCost = shippingOptions[selectedMethod];
        const newTotal = subtotal + shippingCost;
        document.getElementById('shipping-display').textContent = '₱' + shippingCost.toFixed(2);
        document.getElementById('total-display').textContent = '₱' + newTotal.toFixed(2);
    }
    shippingRadios.forEach(radio => radio.addEventListener('change', updateOrderTotal));
    updateOrderTotal();

    // --- 2. Dynamic Payment Detail Toggle ---
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const cardDetails = document.getElementById('card-details-fields');
    const codDetails = document.getElementById('cod-details-fields');     
    
    // Function to show/hide the card details block
    function togglePaymentDetails() {
        const selected = document.querySelector('input[name="payment_method"]:checked').value;
        
        // When CARD is selected: Show Card Details, Hide COD details
        if (selected === 'card') {
            cardDetails.classList.remove('d-none');
            codDetails.classList.add('d-none');
        } 
        // When COD is selected: Show COD details, Hide Card Details
        else if (selected === 'cod') {
            cardDetails.classList.add('d-none');
            codDetails.classList.remove('d-none');
        }
    }

    // Initialize toggle and attach listeners
    paymentRadios.forEach(radio => radio.addEventListener('change', togglePaymentDetails));
    togglePaymentDetails(); // Runs on page load

    // --- 3. Card Type Selection Styling ---
    const cardTypeRadios = document.querySelectorAll('input[name="card_type"]');
    const cardTypeIcons = document.querySelectorAll('.card-type-icon');

    cardTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Remove 'selected' class from all icons
            cardTypeIcons.forEach(icon => icon.classList.remove('selected'));
            
            // Add 'selected' class to the icon associated with the checked radio
            document.getElementById(this.value + '_icon').classList.add('selected');
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 