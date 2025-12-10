<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem; 
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Display the checkout page
    public function index()
    {
        $user = auth()->user();
        $sessionCart = session()->get('cart', []);
        
        // Transform the session cart into the format expected by the view
        $items = [];
        $subtotal = 0;
        
        foreach ($sessionCart as $productId => $details) {
            $items[] = [
                'id' => $productId,
                'name' => $details['name'],
                'price' => $details['price'],
                'quantity' => $details['quantity'],
            ];
            $subtotal += $details['price'] * $details['quantity'];
        }
        
        $shippingOptions = [
            'standard' => 5.00,
            'express' => 15.00
        ];
        
        $shippingCost = $shippingOptions['standard']; // default
        $total = $subtotal + $shippingCost;
        
        $cart = [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
        ];

        return view('checkout.index', compact('user', 'cart', 'shippingOptions'));
    }

    // Handle checkout form submission
    public function store(Request $request)
{
    // Validate request
    $validated = $request->validate([
        // 1. --- ESSENTIAL BILLING & SHIPPING DETAILS (ALWAYS REQUIRED) ---
        'full_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'address' => 'required|string|max:255',
        'postal_code' => 'nullable|string|size:4',  // Made optional since it's not stored
        'shipping_method' => 'required|in:standard,express',
        
        // 2. --- PAYMENT METHOD ---
        'payment_method' => 'required|in:card,cod', 

        // 3. --- CARD FIELDS (EXCLUDE these entirely IF payment_method is 'cod') ---
        // If payment_method is 'card', these rules (required, etc.) will apply.
        'name_on_card' => 'exclude_if:payment_method,cod|required|string|max:255',
        'card_number' => 'exclude_if:payment_method,cod|required|string|max:19|min:16', 
        'cvc' => 'exclude_if:payment_method,cod|required|string|min:3|max:4',
        'expiry_month' => 'exclude_if:payment_method,cod|required|numeric|between:1,12',
        'expiry_year' => 'exclude_if:payment_method,cod|required|numeric|date_format:Y|after_or_equal:' . date('Y'),
    ]);


        $user = auth()->user();
        $cart = session()->get('cart', []); // your cart array
        $shippingMethod = $request->shipping_method;
        $paymentMethod = $request->payment_method;

        // Example shipping options
        $shippingOptions = [
            'standard' => 5.00,
            'express' => 10.00
        ];

        // Calculate subtotal
        $cart = session()->get('cart', []);

        // Calculate subtotal
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Example: Shipping cost calculation
        $shippingCost = $request->input('shipping_method') == 'standard' ? 5 : 15;

        // Total
        $total = $subtotal + $shippingCost;


        // Create Order
        $order = Order::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'shipping_method' => $shippingMethod,
            'payment_method' => $paymentMethod,
        ]);

        // Save each cart item to OrderItem
        foreach ($cart as $productId => $item) {
            $order->items()->create([
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Decrease stock for the product
            $product = Product::find($productId);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        // Clear cart
        session()->forget('cart');

        // Redirect to confirmation page with order_id as query parameter
       return redirect()->route('checkout.confirmation', $order->id); // Pass $order->id directly
}


    // Optional: confirmation page
    public function confirmation(Order $order)
{
    // The Order model is automatically loaded by Laravel (Route Model Binding)
    // We explicitly load the items relationship just in case the route didn't.
    $order->load('items'); 
    return view('checkout.confirmation', compact('order'));
}
}