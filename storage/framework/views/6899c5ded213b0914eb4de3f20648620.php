

<?php $__env->startSection('title', $product->name . ' - Chi tiết sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-xl py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('customer.home')); ?>" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('customer.products')); ?>" class="text-decoration-none">Sản phẩm</a></li>
            <?php if($product->category): ?>
            <li class="breadcrumb-item"><a href="<?php echo e(route('customer.category', $product->category->slug)); ?>" class="text-decoration-none"><?php echo e($product->category->name); ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e(Str::limit($product->name, 30)); ?></li>
        </ol>
    </nav>

    <!-- Product Detail -->
    <div class="row g-4 g-lg-5">
        <!-- Product Image Gallery -->
        <div class="col-lg-5">
            <div class="product-gallery">
                <div class="main-image mb-3">
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" 
                             class="img-fluid rounded-3 shadow-sm" id="mainProductImage"
                             style="width: 100%; height: 400px; object-fit: contain; background: #f8f9fa;">
                    <?php else: ?>
                        <div class="placeholder-image rounded-3 shadow-sm d-flex align-items-center justify-content-center" 
                             style="width: 100%; height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-book-open fa-4x text-white opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Additional Images (if available) -->
                <?php if($product->book_img): ?>
                <div class="additional-images d-flex gap-2">
                    <div class="thumbnail active" onclick="changeImage('<?php echo e(asset('storage/' . $product->image)); ?>')">
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="Main" class="img-fluid rounded" 
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                    </div>
                    <div class="thumbnail" onclick="changeImage('<?php echo e(asset('storage/' . $product->book_img)); ?>')">
                        <img src="<?php echo e(asset('storage/' . $product->book_img)); ?>" alt="Additional" class="img-fluid rounded" 
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Information -->
        <div class="col-lg-7">
            <div class="product-info">
                <!-- Product Header -->
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <h1 class="h2 fw-bold mb-2 text-dark mb-0"><?php echo e($product->name); ?></h1>
                    </div>
                    <?php $__env->startSection('scripts'); ?>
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
                    <?php $__env->stopSection(); ?>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="d-flex align-items-center">
                            <span class="text-warning me-1">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= 4): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </span>
                            <span class="text-muted ms-1">(4.0/5.0)</span>
                        </div>
                        <span class="text-muted">|</span>
                        <?php if($product->status === 'out_of_stock' || $product->quantity == 0): ?>
                        <span class="badge bg-secondary ms-2">
                            <i class="fas fa-times-circle me-1"></i>Đã hết hàng
                        </span>
                        <?php else: ?>
                        <span class="text-success fw-semibold">
                            <i class="fas fa-check-circle me-1"></i>Còn hàng
                        </span>
                        <?php endif; ?>
                        <?php if($product->is_bestseller): ?>
                        <span class="badge bg-danger ms-2">
                            <i class="fas fa-fire me-1"></i>Bán chạy
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Meta -->
                <div class="card border-0 bg-light mb-4">
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-user-edit text-primary fa-lg"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Tác giả</small>
                                        <span class="fw-semibold"><?php echo e($product->author); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-building text-primary fa-lg"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Nhà xuất bản</small>
                                        <span class="fw-semibold"><?php echo e($product->publisher); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php if($product->publication_date): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-calendar-alt text-primary fa-lg"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Ngày xuất bản</small>
                                        <span class="fw-semibold"><?php echo e(\Carbon\Carbon::parse($product->publication_date)->format('d/m/Y')); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if($product->pages): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-file-alt text-primary fa-lg"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Số trang</small>
                                        <span class="fw-semibold"><?php echo e($product->pages); ?> trang</span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Pricing Section -->
                <div class="pricing-section mb-4">
                    <?php if($product->discount_price): ?>
                    <div class="d-flex align-items-center mb-2">
                        <span class="h3 fw-bold text-danger me-3"><?php echo e(number_format($product->discount_price, 0, ',', '.')); ?>₫</span>
                        <span class="text-decoration-line-through text-muted h5"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                        <span class="badge bg-danger ms-3">
                            -<?php echo e($product->getDiscountPercentage()); ?>%
                        </span>
                    </div>
                    <?php else: ?>
                    <div class="mb-2">
                        <span class="h3 fw-bold text-dark"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Add to Cart Section -->
                <div class="add-to-cart-section mb-5">
                    <?php if(auth()->guard()->check()): ?>
                    <div class="row g-3 align-items-center">
                        <form action="<?php echo e(route('customer.cart.add')); ?>" method="POST" class="col-auto p-0 m-0">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <label for="quantity" class="form-label fw-semibold mb-0 me-2">Số lượng:</label>
                            <div class="input-group d-inline-flex align-items-center" style="width: 175px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="decreaseQuantity()">-</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" 
                                    class="form-control text-center border-secondary" style="max-width: 100px; font-size: 1.2rem; padding: 15px 23px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="increaseQuantity()">+</button>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg px-4 ms-2">
                                <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                            </button>
                        </form>
                        <form method="POST" action="<?php echo e($isFavorite ? route('customer.favorites.destroy') : route('customer.favorites.store')); ?>" class="favorite-form col-auto p-0 m-0" data-product-id="<?php echo e($product->id); ?>">
                            <?php echo csrf_field(); ?>
                            <?php if($isFavorite): ?>
                                <?php echo method_field('DELETE'); ?>
                            <?php endif; ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <button type="submit" class="btn btn-outline-danger btn-lg px-4 favorite-btn ms-2" style="font-size: 1.2rem; color: <?php echo e($isFavorite ? '#ef476f' : '#bbb'); ?>;">
                                <i class="fa<?php echo e($isFavorite ? 's' : 'r'); ?> fa-heart me-2"></i>Yêu thích
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        Vui lòng <a href="<?php echo e(route('login')); ?>" class="alert-link">đăng nhập</a> để thêm sản phẩm vào giỏ hàng
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Product Tabs -->
                <div class="product-tabs mb-5">
                    <ul class="nav nav-tabs" id="productTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" 
                                    data-bs-target="#description" type="button" role="tab">
                                Mô tả sản phẩm
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="details-tab" data-bs-toggle="tab" 
                                    data-bs-target="#details" type="button" role="tab">
                                Thông tin chi tiết
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                                    data-bs-target="#reviews" type="button" role="tab">
                                Đánh giá (<?php echo e($product->reviews()->count()); ?>)
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content border border-top-0 rounded-bottom p-3" id="productTabContent">
                        <!-- Description Tab -->
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <?php if($product->description): ?>
                                <div class="product-description"><?php echo nl2br(e($product->description)); ?></div>
                            <?php else: ?>
                                <p class="text-muted">Chưa có mô tả cho sản phẩm này.</p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Details Tab -->
                        <div class="tab-pane fade" id="details" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th width="40%">Tác giả:</th>
                                                <td><?php echo e($product->author); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Nhà xuất bản:</th>
                                                <td><?php echo e($product->publisher); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Ngày xuất bản:</th>
                                                <td><?php echo e($product->publication_date ? \Carbon\Carbon::parse($product->publication_date)->format('d/m/Y') : 'N/A'); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <th width="40%">Số trang:</th>
                                                <td><?php echo e($product->pages ?? 'N/A'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Ngôn ngữ:</th>
                                                <td><?php echo e($product->language ?? 'Tiếng Việt'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Trạng thái:</th>
                                                <td>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Còn hàng
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reviews Tab -->
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <div class="py-4">
                                <?php if(auth()->guard()->check()): ?>
                                <form id="reviewForm" method="POST" action="<?php echo e(route('customer.products.reviews.store', $product->id)); ?>" class="mb-4">
                                    <?php echo csrf_field(); ?>
                                    <div class="mb-2">
                                        <label class="form-label fw-semibold">Đánh giá của bạn:</label>
                                        <select name="rating" class="form-select d-inline-block" style="width: 120px; min-width: 0; padding: 0.375rem 0.75rem; font-size: 1rem;" required>
                                            <option value="">Chọn sao</option>
                                            <?php for($i=5; $i>=1; $i--): ?>
                                                <option value="<?php echo e($i); ?>"><?php echo e($i); ?> sao</option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="content" class="form-control" rows="3" placeholder="Viết nhận xét của bạn..." required maxlength="1000"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Gửi đánh giá</button>
                                </form>
                                <?php else: ?>
                                <div class="alert alert-warning text-center mb-4">Vui lòng <a href="<?php echo e(route('login')); ?>" class="alert-link">đăng nhập</a> để viết đánh giá.</div>
                                <?php endif; ?>

                                <h5 class="fw-bold mb-3">Tất cả đánh giá</h5>
                                <div id="reviewsList">
                                    <?php $__empty_1 = true; $__currentLoopData = $product->reviews()->with('user')->latest()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <div class="border rounded p-3 mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <strong><?php echo e($review->user->name); ?></strong>
                                                <span class="ms-3 text-warning">
                                                    <?php for($i=1; $i<=5; $i++): ?>
                                                        <i class="fas fa-star<?php echo e($i <= $review->rating ? '' : '-o'); ?>"></i>
                                                    <?php endfor; ?>
                                                </span>
                                                <span class="ms-auto text-muted" style="font-size: 0.95em;"><?php echo e($review->created_at->diffForHumans()); ?></span>
                                            </div>
                                            <div><?php echo e($review->content); ?></div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <div class="text-muted text-center">Chưa có đánh giá nào cho sản phẩm này.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if(isset($relatedProducts) && $relatedProducts->count()): ?>
    <div class="related-products mt-5 pt-5 border-top">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="h4 fw-bold mb-0">Sản phẩm liên quan</h3>
            <a href="<?php echo e(route('customer.category', $product->category->slug ?? '')); ?>" class="text-decoration-none">
                Xem thêm <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card product-card h-100 border-0 shadow-sm hover-lift">
                    <a href="<?php echo e(route('customer.product.detail', $related->slug)); ?>" class="text-decoration-none">
                        <div class="card-img-top position-relative overflow-hidden" style="height: 200px;">
                            <?php if($related->image): ?>
                            <img src="<?php echo e(asset('storage/' . $related->image)); ?>" alt="<?php echo e($related->name); ?>" 
                                 class="img-fluid" style="width: 100%; height: 100%; object-fit: contain; padding: 15px; background: #f8f9fa;">
                            <?php else: ?>
                            <div class="placeholder-image d-flex align-items-center justify-content-center" 
                                 style="width: 100%; height: 100%; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                                <i class="fas fa-book fa-3x text-muted"></i>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($related->discount_price): ?>
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-danger">-<?php echo e($related->getDiscountPercentage()); ?>%</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body">
                            <h6 class="card-title text-dark mb-2" style="min-height: 40px;">
                                <?php echo e(Str::limit($related->name, 45)); ?>

                            </h6>
                            <p class="text-muted small mb-2"><?php echo e($related->author); ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if($related->discount_price): ?>
                                    <div class="text-danger fw-bold"><?php echo e(number_format($related->discount_price, 0, ',', '.')); ?>₫</div>
                                    <div class="text-decoration-line-through text-muted small"><?php echo e(number_format($related->price, 0, ',', '.')); ?>₫</div>
                                    <?php else: ?>
                                    <div class="text-primary fw-bold"><?php echo e(number_format($related->price, 0, ',', '.')); ?>₫</div>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-eye me-1"></i> Xem
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeImage(src) {
    document.getElementById('mainProductImage').src = src;
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
    });
    event.currentTarget.classList.add('active');
}

function increaseQuantity() {
    const input = document.getElementById('quantity');
    input.value = parseInt(input.value) + 1;
}

function decreaseQuantity() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
.product-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
}

.hover-lift:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}

.thumbnail.active {
    border: 2px solid var(--bs-primary);
    border-radius: 8px;
    padding: 2px;
}

.thumbnail img {
    transition: opacity 0.3s ease;
}

.thumbnail:hover img {
    opacity: 0.8;
}

.nav-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
    border: none;
    padding: 12px 24px;
}

.nav-tabs .nav-link.active {
    color: var(--bs-primary);
    border-bottom: 3px solid var(--bs-primary);
    background: none;
}

.product-description {
    line-height: 1.8;
    color: #444;
}

.breadcrumb {
    background-color: #f8f9fa;
    border-radius: 10px;
    padding: 12px 20px;
}

.breadcrumb-item a {
    color: var(--bs-primary);
    transition: color 0.2s ease;
}

.badge {
    padding: 6px 10px;
    font-weight: 500;
}

.input-group .btn {
    width: 40px;
}

.placeholder-image {
    border-radius: 10px;
}

@media (max-width: 768px) {
    .product-info {
        margin-top: 20px;
    }
    
    .add-to-cart-section .row {
        justify-content: center;
    }
    
    .add-to-cart-section .col-auto {
        margin-bottom: 10px;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-lg py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('customer.home')); ?>">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('customer.products')); ?>">Sản phẩm</a></li>
            <li class="breadcrumb-item active"><?php echo e($product->name); ?></li>
        </ol>
    </nav>

    <!-- Product Detail -->
    <div class="row g-5 mb-5">
        <!-- Product Image -->
        <div class="col-lg-4">
            <div class="product-image">
                <?php if($product->image): ?>
                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width:100%; max-height:450px; object-fit:cover; border-radius:12px; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
                <?php else: ?>
                    <div style="width: 100%; height: 450px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.1);">
                        <i class="fas fa-book" style="font-size: 6rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-8">
            <!-- Title & Author -->
            <h1 class="mb-3" style="font-size: 2rem; font-weight: 700; color: #1a3a52;"><?php echo e($product->name); ?></h1>
            
            <div class="d-flex flex-wrap gap-4 mb-4 pb-4" style="border-bottom: 1px solid #e0e0e0;">
                <div>
                    <small class="text-muted d-block mb-1">Tác giả</small>
                    <p class="mb-0" style="font-weight: 600; font-size: 1.05rem;"><?php echo e($product->author); ?></p>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Nhà xuất bản</small>
                    <p class="mb-0" style="font-weight: 600; font-size: 1.05rem;"><?php echo e($product->publisher); ?></p>
                </div>
            </div>

            <!-- Giá và trạng thái -->
            <div class="mb-3">
                <span class="fw-bold">Giá: </span>
                <?php if($product->discount_price): ?>
                    <span class="text-danger fw-bold"><?php echo e(number_format($product->discount_price, 0, ',', '.')); ?>₫</span>
                    <del class="text-muted ms-2"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</del>
                <?php else: ?>
                    <span class="text-primary fw-bold"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <span class="fw-bold">Trạng thái: </span>
                <?php if($product->status === 'out_of_stock' || $product->quantity == 0): ?>
                <span class="badge bg-secondary ms-2">
                    <i class="fas fa-times-circle me-1"></i>Đã hết hàng
                </span>
                <?php else: ?>
                <span class="text-success fw-semibold">
                    <i class="fas fa-check-circle me-1"></i>Còn hàng
                </span>
                <?php endif; ?>
            </div>

            <!-- Thêm vào giỏ hàng -->
            <div class="mb-4">
                <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('customer.cart.add')); ?>" method="POST" class="d-flex align-items-center gap-2">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            <label for="quantity" class="mb-0">Số lượng:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control" style="width:90px;">
                        <button type="submit" class="btn btn-success">Thêm vào giỏ hàng</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary">Đăng nhập để mua hàng</a>
                <?php endif; ?>
            </div>

            <!-- Mô tả sản phẩm -->
            <?php if($product->description): ?>
                <div class="mt-4">
                    <h4 class="mb-2">Mô tả sản phẩm</h4>
                    <div><?php echo nl2br(e($product->description)); ?></div>
                </div>
            <?php endif; ?>

            <!-- Sản phẩm liên quan -->
            <?php if(isset($relatedProducts) && $relatedProducts->count()): ?>
                <div class="mt-5">
                    <h4 class="mb-3">Sản phẩm liên quan</h4>
                    <div class="row">
                        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-3 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6><?php echo e($rel->name); ?></h6>
                                        <div class="text-muted small mb-1"><?php echo e($rel->author); ?></div>
                                        <div class="fw-bold text-primary mb-2"><?php echo e(number_format($rel->discount_price ?? $rel->price, 0, ',', '.')); ?>₫</div>
                                        <a href="<?php echo e(route('customer.product.detail', $rel->slug)); ?>" class="btn btn-outline-primary btn-sm mt-2">Xem chi tiết</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
            </div>


            <!-- NỘI DUNG CHI TIẾT SẢN PHẨM Ở ĐÂY (giữ nguyên các phần sau) -->


<style>
    .product-card {
        transition: all 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
    }
    .fw-600 {
        font-weight: 600;
    }
    .breadcrumb {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 12px 15px;
    }
    .breadcrumb-item a {
        color: var(--accent-color);
        text-decoration: none;
    }
    .breadcrumb-item a:hover {
        text-decoration: underline;
    }
    /* Fix overflow for all product detail sections */
    .container-lg, .row, .col-lg-4, .col-lg-8, .col-lg-12, .col-md-6, .col-sm-6, .col-lg-3 {
        box-sizing: border-box;
    }
    .row.g-5, .row.g-4 {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .row.g-5 > [class^="col-"], .row.g-4 > [class^="col-"] {
        padding-left: 8px;
        padding-right: 8px;
        box-sizing: border-box;
    }
    .card.shadow-sm, .card.h-100 {
        max-width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }
    .card-body, .card-header {
        box-sizing: border-box;
    }
    @media (max-width: 991.98px) {
        .col-lg-8, .col-lg-4, .col-lg-3 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    @media (max-width: 767.98px) {
        .col-md-6, .col-sm-6, .col-lg-8, .col-lg-4, .col-lg-3 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/product-detail.blade.php ENDPATH**/ ?>