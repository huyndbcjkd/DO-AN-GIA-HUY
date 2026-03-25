<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\OrderItem;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999',
            'discount_price' => 'nullable|numeric|min:0|max:999999',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_date' => 'nullable|date',
            'pages' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:50',
            'is_bestseller' => 'boolean',
            'is_featured' => 'boolean',
        ], $this->messages());

        $validated['slug'] = Str::slug($validated['name']);
        
        Product::create($validated);
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được thêm');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // Nếu checkbox không được gửi lên, set về false
        $request->merge([
            'is_featured' => $request->has('is_featured'),
            'is_bestseller' => $request->has('is_bestseller'),
        ]);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999',
            'discount_price' => 'nullable|numeric|min:0|max:999999',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'publication_date' => 'nullable|date',
            'pages' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:50',
            'is_bestseller' => 'boolean',
            'is_featured' => 'boolean',
        ], self::messages());

        $validated['slug'] = Str::slug($validated['name']);
        $product->update($validated);
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được cập nhật');
        /**
         * Thông báo lỗi tiếng Việt cho validate
         */
        public static function messages()
        {
            return [
                'price.max' => 'Giá không được vượt quá 6 chữ số.',
                'discount_price.max' => 'Giá khuyến mãi không được vượt quá 6 chữ số.',
            ];
        }
    }

    public function destroy(Product $product)
    {
        // Xóa tất cả order_items liên quan đến sản phẩm này
        OrderItem::where('product_id', $product->id)->delete();
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Sản phẩm đã được xóa');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->with('category')
            ->paginate(15);
        
        return view('admin.products.index', compact('products', 'query'));
    }
}
