@extends('layouts.admin')

@section('page-title', 'Quản lý đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách đơn hàng</h3>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.orders.search') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Tìm kiếm theo số đơn hàng hoặc email..." value="{{ $query ?? '' }}">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Số đơn hàng</th>
                    <th>Khách hàng</th>
                    <th>Tổng cộng</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                        </td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ number_format($order->total, 0, ',', '.') }}₫</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'confirmed' => 'info',
                                    'shipping' => 'primary',
                                    'completed' => 'success',
                                    'failed' => 'danger',
                                    'refunded' => 'secondary',
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                {{ $order->getStatusLabel() }}
                            </span>
                                <div class="mt-1">
                                    @php
                                        $nextStatuses = [
                                            'pending' => ['confirmed' => 'Đã xác nhận'],
                                            'confirmed' => ['shipping' => 'Đang giao'],
                                            'shipping' => ['completed' => 'Hoàn tất', 'failed' => 'Giao thất bại'],
                                            'completed' => ['refunded' => 'Đã hoàn'],
                                            'failed' => ['refunded' => 'Đã hoàn'],
                                            'refunded' => [],
                                        ];
                                    @endphp
                                    @foreach($nextStatuses[$order->status] ?? [] as $next => $label)
                                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" style="display:inline-block">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $next }}">
                                            <button type="submit" class="btn btn-sm btn-outline-{{ $statusColors[$next] ?? 'secondary' }} mx-1">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                        </td>
                        <td>{{ $order->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>
                            <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" style="display: inline;" onsubmit="return confirm('Xóa đơn hàng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Không có đơn hàng nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    {{ $orders->links('pagination::bootstrap-4') }}
</nav>
@endsection
