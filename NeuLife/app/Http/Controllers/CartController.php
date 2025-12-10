<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        return view('cart.index', [
            'cart' => $cart,
        ]);
    }

    /**
     * Add a product to the cart and redirect back to the product page.
     */
    public function add(Product $product, Request $request)
    {
        // Prevent a user from adding their own product to the cart
        if (auth()->check() && auth()->id() === $product->user_id) {
            return redirect()->back()->with('error', 'You cannot add your own item to the cart.');
        }

        $cart = session()->get('cart', []);
        // Quantity defaults to 1 if not passed in the request
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            // Store product data fetched automatically by Route Model Binding
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        // ✅ IMPORTANT: Redirects back to the product page and sends the notification
        return redirect()->back()->with('success', 'Your item has been successfully added to the cart.');
    }

    /**
     * Update product quantity in the cart.
     */
    public function update(Product $product, Request $request)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    /**
     * Remove a product from the cart.
     */
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }
}