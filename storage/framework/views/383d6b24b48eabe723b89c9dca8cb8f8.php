

<?php $__env->startSection('title', 'Trang chủ'); ?>

<?php $__env->startSection('styles'); ?>
<style>
    :root {
        --primary-color: #1f1e1e95;
        --secondary-color: #2a2a29;
        --accent-color: #e74c3c;
        --light-color: #f8f9fa;
        --dark-color: #2c3e50;
        --gradient-primary: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        --gradient-secondary: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        --gradient-accent: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        --gradient-success: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        --shadow-sm: 0 4px 6px rgba(255, 0, 0, 0.07);
        --shadow-md: 0 10px 25px rgba(0,0,0,0.1);
        --shadow-lg: 0 20px 40px rgba(0,0,0,0.15);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Hero Section Redesign */
    .hero-section {
        background: var(--gradient-primary);
        color: white;
        padding: 100px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        /* Đã xóa đường trắng ở banner */
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-section h1 {
        color: white;
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 25px;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgb(0, 0, 0);
    }

    .hero-section p {
        font-size: 1.3rem;
        margin-bottom: 40px;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-cta {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 30px;
    }

    .btn-hero {
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .btn-hero:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    .btn-hero-primary {
        background: white;
        color: var(--primary-color);
        border: none;
    }

    .btn-hero-secondary {
        background: rgba(221, 218, 218, 0.55);
        color: black;
        border: 2px solid rgba(255, 0, 0, 0.3);
        backdrop-filter: blur(10px);
    }

    .stat-item {
        text-align: center;
        padding: 30px;
    }

    .stat-icon {
        width: 70px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
    }

    .stat-number {
        color: black;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #000000;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Categories Redesign */
    .section {
        padding: 100px 0;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 50px;
        text-align: center;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    .category-card {
        background: white;
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
        transition: var(--transition);
        border: 1px solid #f0f0f0;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        height: 100%;
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-primary);
        transition: var(--transition);
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
        border-color: transparent;
    }

    .category-card:hover::before {
        height: 100%;
        opacity: 0.05;
    }

    .category-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: var(--secondary-color);
        font-size: 2rem;
        transition: var(--transition);
    }

    .category-card:hover .category-icon {
        background: var(--gradient-primary);
        color: white;
    }

    .category-card h5 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .category-count {
        color: #7f8c8d;
        font-size: 0.9rem;
        background: #f8f9fa;
        padding: 5px 15px;
        border-radius: 50px;
        display: inline-block;
        margin-top: 10px;
    }

    /* Products Grid Redesign */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .product-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        position: relative;
        border: 1px solid #f0f0f0;
    }

    .product-card:hover {
        transform: translateY(-12px);
        box-shadow: var(--shadow-lg);
        border-color: transparent;
    }

    .product-image-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-badges {
        position: absolute;
        top: 15px;
        left: 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 2;
    }

    .badge {
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .badge-bestseller {
        background: var(--gradient-success);
        color: white;
    }

    .badge-discount {
        background: var(--gradient-accent);
        color: white;
    }

    .badge-new {
        background: var(--gradient-secondary);
        color: white;
    }

    .product-info {
        padding: 25px;
        position: relative;
    }

    .product-name {
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 10px;
        font-size: 1.1rem;
        line-height: 1.4;
        min-height: 55px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-author {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .product-author i {
        font-size: 0.8rem;
    }

    .product-price {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }

    .current-price {
        color: var(--accent-color);
        font-weight: 800;
        font-size: 1.4rem;
        margin-right: 10px;
    }

    .original-price {
        text-decoration: line-through;
        color: #95a5a6;
        font-size: 1rem;
    }

    .discount-percent {
        background: #ffeaa7;
        color: #e17055;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-left: 0;
    }

    .product-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-product {
        flex: 1;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-view {
        background: var(--gradient-primary);
        color: white;
        border: none;
    }

    .btn-cart {
        background: #f8f9fa;
        color: var(--primary-color);
        border: 2px solid #e9ecef;
    }

    .btn-cart:hover {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
    }

    /* Featured Section */
    .featured-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
        overflow: hidden;
    }

    .featured-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: white;
        transform: skewY(-2deg);
        transform-origin: top left;
    }

    /* Newsletter Section */
    .newsletter-section {
        background: var(--gradient-primary);
        color: white;
        padding: 80px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .newsletter-section::before {
        content: '';
        position: absolute;
        top: -50px;
        left: 0;
        right: 0;
        height: 100px;
        background: white;
        transform: skewY(-2deg);
        transform-origin: top left;
    }

    .newsletter-content {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .newsletter-form {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .newsletter-input {
        flex: 1;
        padding: 18px 25px;
        border-radius: 50px;
        border: none;
        font-size: 1rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .btn-newsletter {
        padding: 18px 35px;
        border-radius: 50px;
        background: white;
        color: var(--primary-color);
        border: none;
        font-weight: 700;
        transition: var(--transition);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .btn-newsletter:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2.5rem;
        }
        
        .hero-cta {
            flex-direction: column;
            align-items: center;
        }
        
        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .newsletter-form {
            flex-direction: column;
        }
        
        .btn-hero {
            width: 100%;
            max-width: 300px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Section -->
<section class="hero-section" style="background: url('<?php echo e(asset('storage/products/anhbanner.jpg')); ?>') center/cover no-repeat; height: 650px; position: relative;">
    <div class="container" style="height: 100%;">
        <div class="hero-content hero-content-banner">
            <h1 class="hero-title">Khám phá Thế giới Tri thức <br><span class="hero-title-highlight">BookStore</span></h1>
            <p class="hero-desc">Hơn 50.000 tựa sách đa dạng với chất lượng tốt nhất, giá cả cạnh tranh và dịch vụ giao hàng tận tâm</p>
            <div class="hero-cta" style="margin-bottom: 40px;">
                <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-hero btn-hero-primary">
                    <i class="fas fa-shopping-bag me-2"></i> Mua sắm ngay
                </a>
                <a href="#categories" class="btn btn-hero btn-hero-secondary">
                    <i class="fas fa-compass me-2"></i> Khám phá danh mục
                </a>
            </div>
            
        </div>
    </div>
</section>

<!-- Stats Section riêng dưới banner -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4" style="justify-content: center;">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Sản phẩm</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">30K+</div>
                    <div class="stat-label">Khách hàng</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-number">24h</div>
                    <div class="stat-label">Giao hàng</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-number">4.8</div>
                    <div class="stat-label">Đánh giá</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Secion -->
<section id="categories" class="section">
    <div class="container">
        <h2 class="section-title">Khám phá theo Danh mục</h2>
        <div class="row g-4">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4">
                    <div class="category-card" onclick="window.location='<?php echo e(route('customer.category', $category->slug)); ?>'">
                        <div class="category-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h5><?php echo e($category->name); ?></h5>
                        <p class="text-muted">Khám phá những cuốn sách hay nhất</p>
                        <span class="category-count"><?php echo e($category->products_count); ?> sản phẩm</span>
                        <a href="<?php echo e(route('customer.category', $category->slug)); ?>" class="stretched-link"></a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section featured-section featured-products">
    <div class="container">
        <h2 class="section-title">Sách Nổi Bật</h2>
        <div class="product-grid">
            <?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="product-image">
                        <?php else: ?>
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%;">
                                <i class="fas fa-book" style="font-size: 4rem; color: #bdc3c7;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="product-badges">
                            <?php if(isset($product->is_bestseller) && $product->is_bestseller): ?>
                                <span class="badge badge-bestseller">
                                    <i class="fas fa-fire me-1"></i> Bán chạy
                                </span>
                            <?php endif; ?>
                            <?php if($product->discount_price): ?>
                                <?php
                                    $discountPercent = intval((1 - $product->discount_price / $product->price) * 100);
                                ?>
                                <span class="badge badge-discount">-<?php echo e($discountPercent); ?>%</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo e($product->name); ?></div>
                        <?php if($product->discount_price): ?>
                            <span class="discount-percent" style="display: inline-block; margin-bottom: 4px;">Tiết kiệm <?php echo e(number_format($product->price - $product->discount_price, 0, ',', '.')); ?>₫</span>
                        <?php endif; ?>
                        <div class="product-author">
                            <i class="fas fa-user-edit"></i> <?php echo e($product->author); ?>

                        </div>
                        <div class="product-price">
                            <?php if($product->discount_price): ?>
                                <span class="current-price"><?php echo e(number_format($product->discount_price, 0, ',', '.')); ?>₫</span>
                                <span class="original-price"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                            <?php else: ?>
                                <span class="current-price"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <a href="<?php echo e(route('customer.product.detail', $product->slug)); ?>" class="btn btn-product btn-view">
                                <i class="fas fa-eye me-1"></i> Xem chi tiết
                            </a>
                            <?php if(auth()->guard()->check()): ?>
                                <form action="<?php echo e(route('customer.cart.add')); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-product btn-cart">
                                        <i class="fas fa-cart-plus me-1"></i> Thêm
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Chưa có sản phẩm nổi bật</h4>
                        <p class="text-muted">Các sản phẩm nổi bật sẽ được cập nhật sớm</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">
                Đăng ký nhận tin khuyến mãi
            </h2>
            <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 10px;">
                Nhận ưu đãi đặc biệt và cập nhật sách mới mỗi tuần
            </p>
            <?php if(session('success')): ?>
                <div class="alert alert-success text-center mt-3"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <form class="newsletter-form" method="POST" action="<?php echo e(route('newsletter.subscribe')); ?>">
                <?php echo csrf_field(); ?>
                <input type="email" name="email" class="newsletter-input" placeholder="Nhập email của bạn..." required>
                <button type="submit" class="btn btn-newsletter">
                    <i class="fas fa-paper-plane me-2"></i> Đăng ký ngay
                </button>
            </form>
            <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 20px;">
                Chúng tôi tôn trọng quyền riêng tư của bạn. Không spam!
            </p>
        </div>
    </div>
</section>

<!-- Bestseller Section -->
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <div class="product-grid">
            <?php $__empty_1 = true; $__currentLoopData = $bestsellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="product-image">
                        <?php else: ?>
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%;">
                                <i class="fas fa-book" style="font-size: 4rem; color: #bdc3c7;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="product-badges">
                            <?php if(isset($product->is_bestseller) && $product->is_bestseller): ?>
                                <span class="badge badge-bestseller">
                                    <i class="fas fa-fire me-1"></i> Bán chạy
                                </span>
                            <?php endif; ?>
                            <?php if($product->discount_price): ?>
                                <?php
                                    $discountPercent = intval((1 - $product->discount_price / $product->price) * 100);
                                ?>
                                <span class="badge badge-discount">-<?php echo e($discountPercent); ?>%</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo e($product->name); ?></div>
                        <div class="product-author">
                            <i class="fas fa-user-edit"></i> <?php echo e($product->author); ?>

                        </div>
                        <div class="product-price">
                            <?php if($product->discount_price): ?>
                                <span class="current-price"><?php echo e(number_format($product->discount_price, 0, ',', '.')); ?>₫</span>
                                <span class="original-price"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                                <span class="discount-percent">Tiết kiệm <?php echo e(number_format($product->price - $product->discount_price, 0, ',', '.')); ?>₫</span>
                            <?php else: ?>
                                <span class="current-price"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <a href="<?php echo e(route('customer.product.detail', $product->slug)); ?>" class="btn btn-product btn-view">
                                <i class="fas fa-eye me-1"></i> Xem chi tiết
                            </a>
                            <?php if(auth()->guard()->check()): ?>
                                <form action="<?php echo e(route('customer.cart.add')); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-product btn-cart">
                                        <i class="fas fa-cart-plus me-1"></i> Thêm
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Chưa có sản phẩm bán chạy</h4>
                        <p class="text-muted">Các sản phẩm bán chạy sẽ được cập nhật sớm</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Bestseller Section -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/home.blade.php ENDPATH**/ ?>