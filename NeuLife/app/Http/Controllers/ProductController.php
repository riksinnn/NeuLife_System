<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    // List all products
    public function index(Request $request)
    {
        $query = Product::query();

        // Only show products that are in stock
        $query->where('stock', '>', 0);

        // Filter by category
        if ($request->has('category') && !empty($request->input('category'))) {
            $categories = $request->input('category');
            $query->whereIn('category', $categories);
        }

        // Filter by condition
        if ($request->has('condition') && !empty($request->input('condition'))) {
            $conditions = $request->input('condition');
            $query->whereIn('condition', $conditions);
        }

        // Sort by
        $sort = $request->input('sort', '');
        if ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'price_low_high') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_high_low') {
            $query->orderBy('price', 'desc');
        }

        // Search by product name
        if ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');
            $query->where('name', 'like', '%' . $search . '%');
        }

        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();

        return view('products.index', compact('products', 'categories'));
    }


    // Show single product
    public function show(Product $product)
    {
        // Load the user (seller) associated with the product using the 'user' relationship
        $product->load('user');

        // Get recommended items (example: same category, exclude current product)
        $recommendedItems = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4) // show 4 recommended items
            ->get();

        return view('products.show', compact('product', 'recommendedItems'));
    }

    // Show form to create product
    public function create()
    {
        // Define the categories as an array of strings
        $categories = ['Clothes', 'Sports', 'Electronics', 'Stationery', 'Books']; 
    
        $conditions = ['New', 'Like New', 'Used']; // Your existing conditions
    
        return view('products.create', compact('categories', 'conditions'));
    }

    // Store new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'condition' => 'required|in:New,Like New,Used,Refurbished',
            'category' => 'required|string',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $validated['image'] = 'uploads/products/'.$filename;
        }
    
        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'condition' => $validated['condition'],
            'category' => $validated['category'], // TEXT column
            'image' => $validated['image'] ?? null,
            'stock' => $validated['stock'],
            'user_id' => auth()->id(),
        ]);
    
        return redirect()->route('products.index')->with('success', 'Item added successfully!');
    }
    
    public function edit(Product $product)
    {
        // Define the categories as an array of strings (same as create)
        $categories = ['Clothes', 'Sports', 'Electronics', 'Stationery', 'Books'];

        // If you have predefined conditions
        $conditions = ['New', 'Like New', 'Used', 'Refurbished'];

        return view('products.edit', compact('product', 'categories', 'conditions'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Optionally, delete the product image from storage
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('profile.index')
            ->with('success', 'Product deleted successfully.');
    }

    

}
