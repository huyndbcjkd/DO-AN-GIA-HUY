@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Chi tiết sản phẩm</h1>
    <div class="card">
        <div class="card-body row">
            <div class="col-md-4 text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-width: 100%; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                @else
                    <div style="width: 100%; height: 300px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                        <i class="fas fa-book" style="font-size: 4rem; color: #bdc3c7;"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <h3>{{ $product->name }}</h3>
                <p><strong>Tác giả:</strong> {{ $product->author }}</p>
                <p><strong>Giá:</strong> {{ number_format($product->price, 0, ',', '.') }}₫</p>
                @if($product->discount_price)
                    <p><strong>Giá khuyến mãi:</strong> {{ number_format($product->discount_price, 0, ',', '.') }}₫</p>
                @endif
                <p><strong>Mô tả:</strong> {{ $product->description }}</p>
                <p><strong>Nhà xuất bản:</strong> {{ $product->publisher }}</p>
                <p><strong>Ngày xuất bản:</strong> {{ $product->publication_date }}</p>
                <p><strong>Số trang:</strong> {{ $product->pages }}</p>
                <p><strong>Ngôn ngữ:</strong> {{ $product->language }}</p>
                <p><strong>Trạng thái:</strong> {{ $product->is_active ? 'Kích hoạt' : 'Khóa' }}</p>
            </div>
        </div>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
</div>
@endsection
