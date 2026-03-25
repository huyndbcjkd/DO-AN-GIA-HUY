@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            @php
                $favoriteIds = auth()->user()->favoriteProducts()->pluck('product_id')->toArray();
                $favoriteProducts = \App\Models\Product::whereIn('id', $favoriteIds)->get();
            @endphp
            <div class="card shadow-sm" style="max-width: 100%; border-radius: 14px; overflow: hidden;">
                <button class="card-header bg-danger text-white d-flex align-items-center justify-content-between" style="border-top-left-radius: 14px; border-top-right-radius: 14px; padding: 12px 16px; width: 100%; border: none; background: #ef476f; cursor: pointer; font-size: 1rem;" type="button" data-bs-toggle="collapse" data-bs-target="#favoriteProductsCollapse" aria-expanded="false" aria-controls="favoriteProductsCollapse">
                    <span style="font-size: 1rem;"><i class="fas fa-heart me-2"></i> Sản phẩm yêu thích</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="collapse" id="favoriteProductsCollapse">
                    <div class="card-body p-3">
                        @if($favoriteProducts->count())
                            <ul class="list-group list-group-flush">
                                @foreach($favoriteProducts as $favProduct)
                                    <li class="list-group-item d-flex align-items-center gap-2" style="border: none; padding: 8px 0;">
                                        <a href="{{ route('customer.product.detail', $favProduct->slug) }}" style="display: flex; align-items: center; text-decoration: none; color: inherit; gap: 8px;">
                                            <img src="{{ asset('storage/' . $favProduct->image) }}" alt="{{ $favProduct->name }}" style="width: 36px; height: 36px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.07);">
                                            <div>
                                                <strong style="font-size: 0.95rem; color: #1a3a52;">{{ $favProduct->name }}</strong><br>
                                                <small class="text-muted">{{ $favProduct->author }}</small>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-muted text-center" style="font-size: 0.95rem;">Bạn chưa có sản phẩm yêu thích nào.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fas fa-list"></i> Đơn hàng của tôi
            </h2>
            @if($orders->isEmpty())
                <div class="alert alert-info text-center">
                    <p>Bạn chưa có đơn hàng nào</p>
                    <a href="{{ route('customer.products') }}" class="btn btn-primary">Mua sắm ngay</a>
                </div>
            @else
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Số đơn hàng</th>
                                    <th>Ngày đặt</th>
                                    <th>Trạng thái</th>
                                    <th>Tổng cộng</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                        </td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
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
                                        </td>
                                        <td>
                                            <strong>{{ number_format($order->total, 0, ',', '.') }}₫</strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('customer.order.detail', $order->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Chi tiết
                                            </a>
                                            @if(!in_array($order->status, ['shipping', 'completed', 'failed', 'refunded']))
                                                <form method="POST" action="{{ route('customer.order.cancel', $order->id) }}" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-times"></i> Hủy
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <nav aria-label="Page navigation" class="mt-4">
                    {{ $orders->links('pagination::bootstrap-4') }}
                </nav>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.querySelector('[data-bs-target="#favoriteProductsCollapse"]');
    var icon = btn.querySelector('i.fas.fa-chevron-down');
    var collapse = document.getElementById('favoriteProductsCollapse');
    collapse.addEventListener('show.bs.collapse', function() {
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    });
    collapse.addEventListener('hide.bs.collapse', function() {
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    });
});
</script>
@endsection

