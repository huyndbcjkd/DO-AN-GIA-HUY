<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showCheckout()
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Giỏ hàng trống');
        }
        // Kiểm tra số lượng kho
        foreach ($cartItems as $item) {
            $product = $item->product;
            if ($product->quantity < $item->quantity) {
                if ($product->quantity == 0) {
                    return redirect()->route('customer.cart')->with('error', 'Sản phẩm "' . $product->name . '" đã hết hàng!');
                } else {
                    return redirect()->route('customer.cart')->with('error', 'Sản phẩm "' . $product->name . '" chỉ còn ' . $product->quantity . ' sản phẩm trong kho!');
                }
            }
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->getTotalPrice();
        });
        
        $shippingCost = 30000;
        $tax = round($subtotal * 0.1);
        $total = $subtotal + $shippingCost + $tax;

        return view('customer.checkout', compact('cartItems', 'subtotal', 'shippingCost', 'tax', 'total'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'payment_method' => 'required|in:cod,card,transfer',
            'notes' => 'nullable|string',
        ]);

        $cartItems = auth()->user()->cartItems()->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Giỏ hàng trống');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->getTotalPrice();
        });
        
        $shippingCost = 30000;
        $tax = round($subtotal * 0.1);
        $total = $subtotal + $shippingCost + $tax;

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => Order::generateOrderNumber(),
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'shipping_address' => "{$validated['name']}, {$validated['phone']}, {$validated['address']}, {$validated['city']}",
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->getTotalPrice(),
            ]);
            // Trừ số lượng kho
            $item->product->decrement('quantity', $item->quantity);
        }

        // Clear cart
        CartItem::where('user_id', auth()->id())->delete();

        // Update user info
        auth()->user()->update([
            'address' => $validated['address'],
            'city' => $validated['city'],
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('customer.order.detail', $order->id)
            ->with('success', 'Đơn hàng đã được tạo thành công!');
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()->orderBy('created_at', 'desc')->paginate(10);
        return view('customer.my-orders', compact('orders'));
    }

    public function showDetail($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        $orderItems = $order->items()->with('product')->get();
        return view('customer.order-detail', compact('order', 'orderItems'));
    }

    public function cancel($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        if (in_array($order->status, ['shipping', 'completed', 'failed', 'refunded'])) {
            return redirect()->back()->with('error', 'Không thể hủy đơn hàng này');
        }

        $order->update(['status' => 'failed']);
        return redirect()->back()->with('success', 'Đã hủy đơn hàng');
    }
}
