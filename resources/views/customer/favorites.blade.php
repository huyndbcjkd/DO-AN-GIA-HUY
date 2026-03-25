@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích')

@section('content')
<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-heart text-danger"></i> Sản phẩm yêu thích</h2>
    <div class="row">
        @forelse($favorites as $favorite)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <a href="{{ route('customer.product.detail', $favorite->product->slug) }}">
                        <img src="{{ asset('storage/' . $favorite->product->image) }}" class="card-img-top" alt="{{ $favorite->product->name }}">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">{{ $favorite->product->name }}</h5>
                        <p class="card-text">{{ number_format($favorite->product->price, 0, ',', '.') }} đ</p>
                        <form method="POST" action="{{ route('customer.favorites.destroy') }}" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi yêu thích?');">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="product_id" value="{{ $favorite->product->id }}">
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-heart-broken"></i> Bỏ yêu thích</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>Bạn chưa có sản phẩm yêu thích nào.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
