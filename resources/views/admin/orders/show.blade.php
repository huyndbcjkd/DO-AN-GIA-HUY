@extends('layouts.admin')

@section('page-title', 'Chi tiết đơn hàng')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Thông tin đơn hàng: {{ $order->order_number }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Ngày đặt:</strong><br>
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Khách hàng:</strong><br>
                        {{ $order->user->name }} ({{ $order->user->email }})
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Hình thức thanh toán:</strong><br>
                        @php
                            $paymentMethods = [
                                'cod' => 'Thanh toán khi nhận hàng',
                                'card' => 'Thẻ tín dụng',
                                'transfer' => 'Chuyển khoản',
                            ];
                        @endphp
                        {{ $paymentMethods[$order->payment_method] ?? $order->payment_method }}
                    </div>
                    <div class="col-md-6">
                        <strong>Địa chỉ giao hàng:</strong><br>
                        {{ $order->shipping_address }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Chi tiết sản phẩm</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orderItems as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->product->name }}</strong><br>
                                    <small class="text-muted">{{ $item->product->author }}</small>
                                </td>
                                <td>{{ number_format($item->price, 0, ',', '.') }}₫</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->total, 0, ',', '.') }}₫</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Cập nhật trạng thái</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                    @csrf
                    @method('PUT')

                    <label class="form-label">Trạng thái</label>
                    <select class="form-control mb-3" name="status" required>
                        <option value="pending" @if($order->status == 'pending') selected @endif>Chờ xác nhận</option>
                        <option value="confirmed" @if($order->status == 'confirmed') selected @endif>Đã xác nhận</option>
                        <option value="shipping" @if($order->status == 'shipping') selected @endif>Đang giao</option>
                        <option value="completed" @if($order->status == 'completed') selected @endif>Hoàn tất</option>
                        <option value="failed" @if($order->status == 'failed') selected @endif>Giao thất bại</option>
                        <option value="refunded" @if($order->status == 'refunded') selected @endif>Đã hoàn</option>
                    </select>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tóm tắt đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <strong>{{ number_format($order->subtotal, 0, ',', '.') }}₫</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí vận chuyển:</span>
                    <strong>{{ number_format($order->shipping_cost, 0, ',', '.') }}₫</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Thuế:</span>
                    <strong>{{ number_format($order->tax, 0, ',', '.') }}₫</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <h5>Tổng cộng:</h5>
                    <h5 class="text-danger">{{ number_format($order->total, 0, ',', '.') }}₫</h5>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>
@endsection
