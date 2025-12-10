<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // Assuming your User model is here
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Display the registration view (GET /register).
     */
    public function create()
    {
        // This targets the resources/views/auth/register.blade.php view
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request (POST /register).
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Create the new User record
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            // SECURITY: Always hash the password before saving it to the database
            'password' => Hash::make($request->password), 
        ]);

        // 3. Log the user in immediately after registration
        Auth::login($user);

        // 4. Redirect the new user to the intended location (e.g., the shop or dashboard)
        return redirect()->intended('/shop')->with('success', 'Welcome to NeuLife! Your account has been created.');
    }
}