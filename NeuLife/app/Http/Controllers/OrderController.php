<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Only authenticated users can access orders.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show order history for the logged-in user.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('profile.orders', compact('orders'));
    }

    /**
     * Show single order details.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order); // Ensure user owns the order
        return view('profile.order-details', compact('order'));
    }
}
