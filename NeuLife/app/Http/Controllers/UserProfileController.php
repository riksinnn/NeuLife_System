<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    /**
     * Only authenticated users can access these routes.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Dashboard / Profile main page.
     * Fetches user details and a summary of their products.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch the user's most recent 3 products for display on the dashboard summary card
        $products = Product::where('user_id', $user->id)
            ->latest() 
            ->take(3) // Limits the display to the top 3 items
            ->get(); 

        // Pass both the user object and the products collection to the view
        return view('profile.index', compact('user', 'products'));
    }

    /**
     * Edit profile form.
        */
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }




    /**
     * Update profile data.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }


    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with('items')->latest()->get();
        return view('profile.orders', compact('orders'));
    }

    /**
     * Show a seller's public profile.
     */
    public function show($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Get the seller's products
        $products = Product::where('user_id', $user->id)
            ->latest()
            ->paginate(12);
        
        return view('profile.show', compact('user', 'products'));
    }


}