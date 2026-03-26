<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Auth::user()->cartItems()->with('product')->get();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->getTotalPrice();
        });
        
        return view('customer.cart', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->getFinalPrice(),
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng');
    }

    public function update(Request $request, $cartItemId)
    {
        // Xác thực số lượng hợp lệ (ví dụ: tối đa 100)
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ], [
            'quantity.max' => 'Số lượng tối đa cho phép là 100.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
        ]);

        $cartItem = CartItem::findOrFail($cartItemId);

        if ($cartItem->user_id != Auth::id()) {
            abort(403);
        }

        $cartItem->quantity = $validated['quantity'];
        $cartItem->save();

        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
    }

    public function remove($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);
        
        if ($cartItem->user_id != Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Đã xóa khỏi giỏ hàng');
    }
}
