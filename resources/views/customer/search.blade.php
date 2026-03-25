@extends('layouts.app')

@section('title', 'Kết quả tìm kiếm')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">
        <i class="fas fa-search"></i> Kết quả tìm kiếm: "{{ $query }}"
    </h2>

    @if($products->count() == 0)
        <div class="alert alert-info text-center">
            <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn</p>
            <a href="{{ route('customer.products') }}" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    @else
        <p class="text-muted mb-4">Tìm thấy {{ $products->total() }} sản phẩm</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
            @foreach($products as $product)
                <div class="card" style="border: none; border-radius: 8px;">
                    <div style="width: 100%; height: 250px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 8px 8px 0 0; position: relative;">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        @else
                            <i class="fas fa-book" style="font-size: 3rem; color: #bdc3c7;"></i>
                        @endif
                        @if($product->is_bestseller)
                            <span style="position: absolute; top: 10px; left: 10px; background: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">Bán chạy</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title" style="min-height: 40px; font-size: 0.95rem;">{{ $product->name }}</h5>
                        <p class="text-muted mb-2" style="font-size: 0.85rem;">{{ $product->author }}</p>
                        <p style="color: #e74c3c; font-weight: bold; font-size: 1.1rem; margin-bottom: 10px;">
                            @if($product->discount_price)
                                <span style="text-decoration: line-through; color: #95a5a6; font-size: 0.9rem;">{{ number_format($product->price, 0, ',', '.') }}₫</span><br>
                                {{ number_format($product->discount_price, 0, ',', '.') }}₫
                            @else
                                {{ number_format($product->price, 0, ',', '.') }}₫
                            @endif
                        </p>
                        <a href="{{ route('customer.product.detail', $product->slug) }}" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <nav aria-label="Page navigation">
            {{ $products->links('pagination::bootstrap-4') }}
        </nav>
    @endif
</div>
@endsection
