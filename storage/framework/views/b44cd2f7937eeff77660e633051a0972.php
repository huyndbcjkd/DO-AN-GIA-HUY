<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Cửa hàng bán sách'); ?> - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<!-- Modal giới thiệu -->
<div class="modal fade" id="introModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
            <div class="modal-header border-0 pb-0" style="background: linear-gradient(135deg, #2c3e50, #3498db);">
                <h1 class="modal-title text-white w-100 text-center" style="font-weight: 800; letter-spacing: 1px;">
                    <i class="fas fa-book-open me-2"></i>Chào mừng đến BookStore
                </h1>
            </div>
            <div class="modal-body py-4 px-5">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center">
                        <div class="intro-illustration mb-4">
                            <i class="fas fa-book-reader" style="font-size: 8rem; color: #3498db; opacity: 0.9;"></i>
                        </div>
                        <h4 class="text-primary fw-bold mb-3">Thế giới sách trong tầm tay bạn</h4>
                    </div>
                    <div class="col-md-6">
                        <div class="intro-features">
                            <div class="d-flex mb-3">
                                <div class="intro-icon me-3">
                                    <i class="fas fa-shipping-fast fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Giao hàng miễn phí</h6>
                                    <p class="text-muted small mb-0">Cho đơn hàng từ 200.000đ</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="intro-icon me-3">
                                    <i class="fas fa-shield-alt fa-2x text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Thanh toán an toàn</h6>
                                    <p class="text-muted small mb-0">Bảo mật 100% thông tin</p>
                                </div>
                            </div>
                            <div class="d-flex mb-3">
                                <div class="intro-icon me-3">
                                    <i class="fas fa-headset fa-2x text-info"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Hỗ trợ 24/7</h6>
                                    <p class="text-muted small mb-0">Đội ngũ chăm sóc tận tình</p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="intro-icon me-3">
                                    <i class="fas fa-gift fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Ưu đãi đặc biệt</h6>
                                    <p class="text-muted small mb-0">Giảm giá lên đến 50%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <div class="w-100 text-center">
                    <button type="button" class="btn btn-primary btn-lg px-5 py-3" id="startShoppingBtn" data-bs-dismiss="modal" style="border-radius: 12px; font-weight: 600;">
                        <i class="fas fa-shopping-bag me-2"></i>Bắt đầu mua sắm
                    </button>
                    <p class="text-muted small mt-3">Đã có hơn 50.000 khách hàng tin tưởng</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Hiển thị modal giới thiệu khi trang tải xong
document.addEventListener('DOMContentLoaded', function() {
    // Kiểm tra nếu đã xem modal trước đó chưa (dùng localStorage)
    if (!localStorage.getItem('introShown') && window.location.pathname === '/') {
        setTimeout(function() {
            const introModal = new bootstrap.Modal(document.getElementById('introModal'));
            introModal.show();
        }, 1000);
        
        // Đánh dấu đã xem modal
        localStorage.setItem('introShown', 'true');
    }
    
    // Xử lý nút bắt đầu mua sắm
    document.getElementById('startShoppingBtn')?.addEventListener('click', function() {
        // Có thể thêm hiệu ứng scroll xuống section sản phẩm
        document.querySelector('.featured-products')?.scrollIntoView({ 
            behavior: 'smooth' 
        });
    });
});
</script>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-lg">
            <a class="navbar-brand" href="<?php echo e(route('customer.home')); ?>">
                <i class="fas fa-book-open"></i> BookStore
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('customer.home')); ?>">
                            <i class="fas fa-home me-1"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('customer.products')); ?>">
                            <i class="fas fa-layer-group me-1"></i> Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <form class="d-flex search-box" method="GET" action="<?php echo e(route('customer.search')); ?>">
                            <input class="form-control" type="search" name="query" placeholder="Tìm kiếm...">
                            <button class="search-btn" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
                                    <i class="fas fa-tachometer-alt me-1"></i> Admin
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link cart-icon" href="<?php echo e(route('customer.cart')); ?>">
                                <i class="fas fa-shopping-cart"></i>
                                <?php $cartCount = auth()->user()->cartItems()->count(); ?>
                                <?php if($cartCount > 0): ?>
                                    <span class="cart-badge"><?php echo e($cartCount); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> <?php echo e(auth()->user()->name); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo e(route('customer.profile')); ?>"><i class="fas fa-user me-2"></i>Thông tin cá nhân</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('customer.my-orders')); ?>"><i class="fas fa-history me-2"></i>Đơn hàng</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button class="dropdown-item" type="submit"><i class="fas fa-sign-out-alt me-2"></i>Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>"><i class="fas fa-sign-in-alt me-1"></i> Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>"><i class="fas fa-user-plus me-1"></i> Đăng ký</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alerts -->

    <!-- Toast Notifications -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 1080; min-width: 320px;">
        <?php if(session('success')): ?>
            <div class="toast align-items-center text-bg-success border-0 show" role="alert" id="toast-success" data-bs-delay="3500">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="toast align-items-center text-bg-danger border-0 show" role="alert" id="toast-error" data-bs-delay="3500">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo e(session('error')); ?>

                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="toast align-items-center text-bg-danger border-0 show" role="alert" id="toast-errors" data-bs-delay="4000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-exclamation-circle me-2"></i> Lỗi:<br>
                        <ul class="mb-0 ms-3 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        toastElList.forEach(function(toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: parseInt(toastEl.getAttribute('data-bs-delay')) || 3500 });
            toast.show();
        });
    });
    </script>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container-lg">
            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-book me-2"></i>Về BookStore</h5>
                    <p>Cửa hàng bán sách trực tuyến chuyên cung cấp các sách hay, sách mới từ nhiều tác giả nổi tiếng.</p>
                    <div class="social-links">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-link me-2"></i>Liên kết nhanh</h5>
                    <ul>
                        <li><a href="<?php echo e(route('customer.home')); ?>"><i class="fas fa-chevron-right me-1"></i>Trang chủ</a></li>
                        <li><a href="<?php echo e(route('customer.products')); ?>"><i class="fas fa-chevron-right me-1"></i>Sản phẩm</a></li>
                        <li><a href="<?php echo e(route('customer.about')); ?>"><i class="fas fa-chevron-right me-1"></i>Về chúng tôi</a></li>
                        <li><a href="<?php echo e(route('customer.contact')); ?>"><i class="fas fa-chevron-right me-1"></i>Liên hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-envelope me-2"></i>Liên hệ</h5>
                    <ul>
                        <li><a href="mailto:info@bookstore.vn"><i class="fas fa-envelope me-1"></i>info@bookstore.vn</a></li>
                        <li><a href="tel:0912345678"><i class="fas fa-phone me-1"></i>0912 345 678</a></li>
                        <li><a href="#"><i class="fas fa-map-marker-alt me-1"></i>Hà Nội, Việt Nam</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 <strong>BookStore</strong>. Tất cả quyền được bảo lưu. | <a href="#">Chính sách bảo mật</a> | <a href="#">Điều khoản sử dụng</a></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH D:\bookstore\resources\views/layouts/app.blade.php ENDPATH**/ ?>