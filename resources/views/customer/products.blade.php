@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
<div class="container-lg py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <!-- Categories -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header"  >
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Danh mục</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('customer.products') }}" class="list-group-item list-group-item-action @if(!$category_slug) active @endif">
                        <i class="fas fa-archive me-2"></i>Tất cả sản phẩm
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('customer.category', $cat->slug) }}" class="list-group-item list-group-item-action @if($category_slug == $cat->slug) active @endif">
                            <i class="fas fa-book me-2"></i>{{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Sorting -->
            <style>
                .sort-card .card-header {
                    color: white;
                    border-top-left-radius: 12px;
                    border-top-right-radius: 12px;
                }
                .sort-card .list-group-item {
                    display: flex;
                    align-items: center;
                    font-size: 1.08rem;
                    padding: 14px 18px;
                    border: none;
                    border-bottom: 1px solid #f0f0f0;
                    background: #fff;
                    transition: background 0.2s, color 0.2s;
                }
                .sort-card .list-group-item:last-child {
                    border-bottom-left-radius: 12px;
                    border-bottom-right-radius: 12px;
                    border-bottom: none;
                }
                .sort-card .list-group-item:hover, .sort-card .list-group-item.active {
                    background: #e3f2fd;
                    color: #1565c0;
                }
                .sort-card .list-group-item i {
                    min-width: 22px;
                    text-align: center;
                    font-size: 1.1rem;
                }
            </style>
            <div class="card shadow-sm sort-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-sort me-2"></i>Sắp xếp</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('customer.products', ['sort' => 'newest']) }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-calendar-alt me-2"></i>Mới nhất
                    </a>
                    <a href="{{ route('customer.products', ['sort' => 'price_low']) }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-arrow-up me-2"></i>Giá thấp đến cao
                    </a>
                    <a href="{{ route('customer.products', ['sort' => 'price_high']) }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-arrow-down me-2"></i>Giá cao đến thấp
                    </a>
                    <a href="{{ route('customer.products', ['sort' => 'bestseller']) }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-fire me-2"></i>Bán chạy
                    </a>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="col-lg-9">
            <div class="mb-4">
                <h2 style="border-bottom: 3px solid #06d6a0; padding-bottom: 15px;">
                    <i class="fas fa-store me-2"></i>Sản phẩm
                </h2>
            </div>

            @if($products->count() == 0)
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Không tìm thấy sản phẩm nào</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm hover-shadow-lg position-relative">
                                <!-- Product Image -->
                                <div style="height: 250px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover; position:absolute; left:0; top:0;">
                                    @else
                                        <i class="fas fa-book" style="font-size: 4rem; color: rgba(255,255,255,0.3);"></i>
                                    @endif
                                    @if($product->discount_price)
                                        <span style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #ef476f, #f09233); color: white; padding: 8px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: bold;">-{{ intval((1 - $product->discount_price / $product->price) * 100) }}%</span>
                                    @endif
                                    @if($product->is_bestseller)
                                        <span style="position: absolute; top: 10px; left: 10px; background: #06d6a0; color: white; padding: 8px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: bold;">
                                            <i class="fas fa-fire me-1"></i>Bán chạy
                                        </span>
                                    @endif

                                    @auth
                                    <form method="POST" action="{{ in_array($product->id, $favoriteProductIds ?? []) ? route('customer.favorites.destroy') : route('customer.favorites.store') }}" class="favorite-form" data-product-id="{{ $product->id }}" style="position: absolute; bottom: 10px; right: 10px; z-index: 2;">
                                        @csrf
                                        @if(in_array($product->id, $favoriteProductIds ?? []))
                                            @method('DELETE')
                                        @endif
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn btn-link p-0 border-0 favorite-btn" style="font-size: 1.7rem; color: {{ in_array($product->id, $favoriteProductIds ?? []) ? '#ef476f' : '#bbb' }};">
                                            <i class="fa{{ in_array($product->id, $favoriteProductIds ?? []) ? 's' : 'r' }} fa-heart"></i>
                                        </button>
                                    </form>
                                    @endauth
                                @section('scripts')
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.querySelectorAll('.favorite-form').forEach(function(form) {
                                        form.addEventListener('submit', function(e) {
                                            e.preventDefault();
                                            var btn = form.querySelector('.favorite-btn');
                                            var icon = btn.querySelector('i');
                                            var productId = form.getAttribute('data-product-id');
                                            var isFavorite = icon.classList.contains('fas');
                                            var url = form.action;
                                            var method = isFavorite ? 'DELETE' : 'POST';
                                            var token = form.querySelector('input[name="_token"]').value;
                                            var data = new FormData();
                                            data.append('product_id', productId);
                                            data.append('_token', token);
                                            if (isFavorite) data.append('_method', 'DELETE');

                                            fetch(url, {
                                                method: 'POST',
                                                headers: {
                                                    'X-Requested-With': 'XMLHttpRequest',
                                                },
                                                body: data
                                            })
                                            .then(response => response.json())
                                            .then(json => {
                                                // Toggle icon
                                                if (isFavorite) {
                                                    icon.classList.remove('fas');
                                                    icon.classList.add('far');
                                                    btn.style.color = '#bbb';
                                                } else {
                                                    icon.classList.remove('far');
                                                    icon.classList.add('fas');
                                                    btn.style.color = '#ef476f';
                                                }
                                                showToast(json.message, isFavorite ? 'danger' : 'success');
                                            })
                                            .catch(() => {
                                                showToast('Có lỗi xảy ra. Vui lòng thử lại.', 'danger');
                                            });
                                        });
                                    });

                                    // Toast helper
                                    window.showToast = function(message, type = 'success') {
                                        var toastId = 'toast-custom-' + Math.random().toString(36).substr(2, 6);
                                        var icon = type === 'success' ? '<i class="fas fa-check-circle me-2"></i>' : '<i class="fas fa-exclamation-circle me-2"></i>';
                                        var bg = type === 'success' ? 'text-bg-success' : 'text-bg-danger';
                                        var toastHtml = `
                                            <div class="toast align-items-center ${bg} border-0 show" role="alert" id="${toastId}" data-bs-delay="3500">
                                                <div class="d-flex">
                                                    <div class="toast-body">
                                                        ${icon} ${message}
                                                    </div>
                                                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                                                </div>
                                            </div>
                                        `;
                                        var container = document.querySelector('.position-fixed.top-0.end-0.p-3');
                                        if (!container) {
                                            container = document.createElement('div');
                                            container.className = 'position-fixed top-0 end-0 p-3';
                                            container.style.zIndex = 1080;
                                            container.style.minWidth = '320px';
                                            document.body.appendChild(container);
                                        }
                                        container.insertAdjacentHTML('beforeend', toastHtml);
                                        var toastEl = document.getElementById(toastId);
                                        var toast = new bootstrap.Toast(toastEl, { delay: 3500 });
                                        toast.show();
                                        toastEl.addEventListener('hidden.bs.toast', function() {
                                            toastEl.remove();
                                        });
                                    }
                                });
                                </script>
                                @endsection
                                </div>

                                <!-- Product Info -->
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title" style="min-height: 50px; font-size: 0.95rem; color: #1a3a52;">{{ $product->name }}</h5>
                                    <p class="text-muted mb-2" style="font-size: 0.85rem;">
                                        <i class="fas fa-user me-1"></i>{{ $product->author }}
                                    </p>
                                    <!-- Price -->
                                    <div class="mb-3">
                                        @if($product->discount_price)
                                            <p class="mb-1">
                                                <span style="text-decoration: line-through; color: #95a5a6; font-size: 0.9rem;">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                                            </p>
                                            <p style="color: #ef476f; font-weight: 700; font-size: 1.3rem;">
                                                {{ number_format($product->discount_price, 0, ',', '.') }}₫
                                            </p>
                                        @else
                                            <p style="color: #3282b8; font-weight: 700; font-size: 1.3rem;">
                                                {{ number_format($product->price, 0, ',', '.') }}₫
                                            </p>
                                        @endif
                                    </div>
                                    <!-- Button -->
                                    <a href="{{ route('customer.product.detail', $product->slug) }}" class="btn btn-primary w-100 mt-auto">
                                        <i class="fas fa-eye me-1"></i> Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mt-5">
                    {{ $products->links('pagination::bootstrap-5') }}
                </nav>
            @endif
        </div>
    </div>
</div>

<style>
    .hover-shadow-lg:hover {
        box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
        transform: translateY(-8px);
    }
    /* Fix overflow and spacing for product cards */
    .row.g-4 {
        margin-right: 0;
        margin-left: 0;
    }
    .row.g-4 > [class^="col-"] {
        padding-left: 8px;
        padding-right: 8px;
        box-sizing: border-box;
    }
    .card.h-100 {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    @media (max-width: 991.98px) {
        .col-lg-4 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
    @media (max-width: 767.98px) {
        .col-md-6, .col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>
@endsection


<!-- Sản phẩm liên quan (Related Products) -->
@if(isset($relatedProducts) && $relatedProducts->count())
<div class="container-lg py-5">
    <div class="mb-4">
        <h3 style="border-bottom: 3px solid #06d6a0; padding-bottom: 10px;">
            <i class="fas fa-link me-2"></i>Sản phẩm liên quan
        </h3>
    </div>
    <div class="row g-4">
        @foreach($relatedProducts as $related)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm hover-shadow-lg">
                    <div style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                        <i class="fas fa-book" style="font-size: 2.5rem; color: rgba(255,255,255,0.3);"></i>
                        @if($related->discount_price)
                            <span style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #ef476f, #f09233); color: white; padding: 6px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: bold;">-{{ intval((1 - $related->discount_price / $related->price) * 100) }}%</span>
                        @endif
                        @if($related->is_bestseller)
                            <span style="position: absolute; top: 10px; left: 10px; background: #06d6a0; color: white; padding: 6px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: bold;">
                                <i class="fas fa-fire me-1"></i>Bán chạy
                            </span>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title" style="min-height: 40px; font-size: 0.9rem; color: #1a3a52;">{{ $related->name }}</h6>
                        <p class="text-muted mb-2" style="font-size: 0.8rem;">
                            <i class="fas fa-user me-1"></i>{{ $related->author }}
                        </p>
                        <div class="mb-2">
                            @if($related->discount_price)
                                <span style="text-decoration: line-through; color: #95a5a6; font-size: 0.85rem;">{{ number_format($related->price, 0, ',', '.') }}₫</span>
                                <span style="color: #ef476f; font-weight: 700; font-size: 1.1rem;">{{ number_format($related->discount_price, 0, ',', '.') }}₫</span>
                            @else
                                <span style="color: #3282b8; font-weight: 700; font-size: 1.1rem;">{{ number_format($related->price, 0, ',', '.') }}₫</span>
                            @endif
                        </div>
                        <a href="{{ route('customer.product.detail', $related->slug) }}" class="btn btn-outline-primary w-100 mt-auto">
                            <i class="fas fa-eye me-1"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif