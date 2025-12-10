<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'condition', 'category', 'image', 'stock', 'user_id'
    ];

    // Relationship to Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category'); // 'category' is the foreign key
    }

    // Relationship to User (owner)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    //Filtering and sorting method
    public function index(Request $request)
    {
        $query = Product::query();

        // Search Bar
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category filter
        if ($request->has('category')) {
            $query->whereIn('category', $request->category);
        }

        // Condition filter
        if ($request->has('condition')) {
            $query->whereIn('condition', $request->condition);
        }

        // Sorting
        if ($request->sort == 'price_low_high') {
            $query->orderBy('price', 'asc');
        }

        if ($request->sort == 'price_high_low') {
            $query->orderBy('price', 'desc');
        }

        if ($request->sort == 'newest') {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', compact('products'));
    }

}
