<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
    /**
     * Display the address management view.
     * This corresponds to the 'profile.address' route.
     */
    public function index()
    {
        // Get all addresses belonging to the authenticated user, sorted by recency.
        // We use latest() for general ordering, but the view logic handles the 'is_default' flag.
        $addresses = Auth::user()->addresses()->latest()->get();

        // The view path corresponds to resources/views/profile/address.blade.php
        return view('profile.address', compact('addresses'));
    }

    /**
     * Store a newly created address in storage.
     */
    public function store(Request $request)
    {
        try {
            // 1. Validate the incoming request data
            $validatedData = $request->validate([
                'name' => 'required|string|max:50',
                'recipient' => 'required|string|max:100',
                'line1' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'zip' => 'required|string|max:20',
                'phone' => 'required|string|max:15',
                'is_default' => 'nullable|boolean',
            ]);

            $user = Auth::user();
            $isDefaultRequested = $request->has('is_default');
            $hasExistingAddresses = $user->addresses()->exists();

            // 2. If the user requested this to be the default, or if it's their very first address,
            // we unset the default flag from all other existing addresses.
            if ($isDefaultRequested || !$hasExistingAddresses) {
                $user->addresses()->update(['is_default' => false]);
            }

            // 3. Create and save the new address
            $user->addresses()->create([
                'name' => $validatedData['name'],
                'recipient' => $validatedData['recipient'],
                'line1' => $validatedData['line1'],
                'city' => $validatedData['city'],
                'zip' => $validatedData['zip'],
                'phone' => $validatedData['phone'],
                // Set as default if requested OR if this is the first address being created.
                'is_default' => $isDefaultRequested || !$hasExistingAddresses,
            ]);

            return redirect()->route('profile.address')->with('success', 'Address added successfully!');

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->route('profile.address')->with('error', 'Failed to add address: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified address in storage.
     */
    public function update(Request $request, Address $address)
    {
        // Policy check: Ensure the authenticated user owns the address
        if ($address->user_id !== Auth::id()) {
            return redirect()->route('profile.address')->with('error', 'Unauthorized action.');
        }
        
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:50',
                'recipient' => 'required|string|max:100',
                'line1' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'zip' => 'required|string|max:20',
                'phone' => 'required|string|max:15',
                'is_default' => 'nullable|boolean',
            ]);

            $isDefaultRequested = $request->has('is_default');
            $user = Auth::user();

            // If the user set this address as default, unset the default flag on all others.
            if ($isDefaultRequested) {
                $user->addresses()
                     ->where('id', '!=', $address->id)
                     ->update(['is_default' => false]);
            }

            // Update the address details
            $address->update(array_merge($validatedData, [
                'is_default' => $isDefaultRequested,
            ]));

            return redirect()->route('profile.address')->with('success', 'Address updated successfully!');

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->route('profile.address')->with('error', 'Failed to update address: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified address from storage.
     */
    public function destroy(Address $address)
    {
        $user = Auth::user();
        
        // Policy check: Ensure the authenticated user owns the address
        if ($address->user_id !== $user->id) {
            return redirect()->route('profile.address')->with('error', 'Unauthorized action.');
        }
        
        // Prevent deletion if it's the only address left
        if ($user->addresses()->count() <= 1) {
             return redirect()->route('profile.address')->with('error', 'You must keep at least one address.');
        }

        // 1. Delete the address
        $wasDefault = $address->is_default;
        $address->delete();

        // 2. If the deleted address was the default, set a new address as default (e.g., the most recently updated one)
        if ($wasDefault) {
            $user->addresses()->latest('updated_at')->first()?->update(['is_default' => true]);
        }

        return redirect()->route('profile.address')->with('success', 'Address deleted successfully!');
    }

    /**
     * Set the specified address as the user's default. (Custom Route)
     */
    public function setDefault(Address $address)
    {
        $user = Auth::user();
        
        // Policy check: Ensure the authenticated user owns the address
        if ($address->user_id !== $user->id) {
            return redirect()->route('profile.address')->with('error', 'Unauthorized action.');
        }

        // 1. Unset the default flag from all other addresses for this user
        $user->addresses()->update(['is_default' => false]);

        // 2. Set the current address as default
        $address->update(['is_default' => true]);

        return redirect()->route('profile.address')->with('success', 'Default address set successfully!');
    }
}