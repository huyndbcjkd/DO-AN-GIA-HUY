<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index($category_slug = null)
    {
        $query = Product::query();

        if ($category_slug) {
            $category = Category::where('slug', $category_slug)->firstOrFail();
            $query->where('category_id', $category->id);
        }

        $sortBy = request('sort', 'newest');
        
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'bestseller':
                $query->where('is_bestseller', true)->orderBy('updated_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

            $products = $query->paginate(6);
        $categories = Category::all();

        $favoriteProductIds = [];
        if (auth()->check()) {
            $favoriteProductIds = auth()->user()->favoriteProducts()->pluck('product_id')->toArray();
        }
        return view('customer.products', compact('products', 'categories', 'category_slug', 'favoriteProductIds'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active') // Thêm điều kiện nếu có
            ->limit(4)
            ->get();

        $isFavorite = false;
        if (auth()->check()) {
            $isFavorite = auth()->user()->favoriteProducts()->where('product_id', $product->id)->exists();
        }
        return view('customer.product-detail', compact('product', 'relatedProducts', 'isFavorite'));
    }
}
