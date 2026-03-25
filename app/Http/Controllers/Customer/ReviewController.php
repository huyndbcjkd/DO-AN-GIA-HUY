<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $product = Product::findOrFail($productId);

        $review = Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $request->rating,
            'content' => $request->content,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'review' => $review->load('user')]);
        }

        return back()->with('success', 'Đánh giá của bạn đã được gửi!');
    }
}
