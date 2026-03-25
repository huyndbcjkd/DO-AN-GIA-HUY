<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::where('is_featured', true)->limit(8)->get();
        $bestsellers = Product::where('is_bestseller', true)->limit(8)->get();
        $categories = Category::withCount('products')->limit(6)->get();
        
        return view('customer.home', compact('featured', 'bestsellers', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        
        $products = Product::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->paginate(12);
        
        return view('customer.search', compact('products', 'query'));
    }
}
