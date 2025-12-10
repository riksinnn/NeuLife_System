<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        $categories = Category::all();
        $featuredProducts = Product::latest()->take(4)->get();

        return view('home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
        ]);
    }
}