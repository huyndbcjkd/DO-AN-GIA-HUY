<?php

namespace App\Http\Controllers;

use App\Models\FavoriteProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteProductController extends Controller
{
    // Thêm sản phẩm vào danh sách yêu thích
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $favorite = FavoriteProduct::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return response()->json(['message' => 'Đã thêm vào danh sách yêu thích', 'favorite' => $favorite]);
    }

    // Xóa sản phẩm khỏi danh sách yêu thích
    public function destroy(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        FavoriteProduct::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->delete();

        return response()->json(['message' => 'Đã xóa khỏi danh sách yêu thích']);
    }

    // Lấy danh sách sản phẩm yêu thích của user
    public function index()
    {
        $favorites = FavoriteProduct::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('customer.favorites', compact('favorites'));
    }
}
