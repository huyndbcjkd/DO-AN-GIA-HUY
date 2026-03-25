@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn
    </h2>

    @if($cartItems->isEmpty())
        <div class="alert alert-info text-center">
            <p>Giỏ hàng của bạn đang trống</p>
            <a href="{{ route('customer.products') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $item->product->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item->product->author }}</small>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price, 0, ',', '.') }}₫</td>
                                        <td>
                                            <form method="POST" action="{{ route('customer.cart.update', $item->id) }}" class="d-flex">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm" style="width: 70px;">
                                                <button type="submit" class="btn btn-sm btn-primary ms-2">Cập nhật</button>
                                            </form>
                                        </td>
                                        <td>{{ number_format($item->getTotalPrice(), 0, ',', '.') }}₫</td>
                                        <td>
                                            <form method="POST" action="{{ route('customer.cart.remove', $item->id) }}" onsubmit="return confirm('Xóa sản phẩm này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tóm tắt đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tạm tính:</span>
                            <strong>{{ number_format($subtotal, 0, ',', '.') }}₫</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Phí vận chuyển:</span>
                            <strong>30,000₫</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Thuế (10%):</span>
                            <strong>{{ number_format($subtotal * 0.1, 0, ',', '.') }}₫</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5>Tổng cộng:</h5>
                            <h5 class="text-danger">{{ number_format($subtotal + 30000 + ($subtotal * 0.1), 0, ',', '.') }}₫</h5>
                        </div>
                        <a href="{{ route('customer.checkout') }}" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-lock"></i> Thanh toán
                        </a>
                        <a href="{{ route('customer.products') }}" class="btn btn-outline-primary w-100 mt-2">
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
