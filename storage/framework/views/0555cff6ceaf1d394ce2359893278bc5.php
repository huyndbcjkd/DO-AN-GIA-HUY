

<?php $__env->startSection('title', 'Kết quả tìm kiếm'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="mb-4">
        <i class="fas fa-search"></i> Kết quả tìm kiếm: "<?php echo e($query); ?>"
    </h2>

    <?php if($products->count() == 0): ?>
        <div class="alert alert-info text-center">
            <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa của bạn</p>
            <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <p class="text-muted mb-4">Tìm thấy <?php echo e($products->total()); ?> sản phẩm</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card" style="border: none; border-radius: 8px;">
                    <div style="width: 100%; height: 250px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 8px 8px 0 0; position: relative;">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        <?php else: ?>
                            <i class="fas fa-book" style="font-size: 3rem; color: #bdc3c7;"></i>
                        <?php endif; ?>
                        <?php if($product->is_bestseller): ?>
                            <span style="position: absolute; top: 10px; left: 10px; background: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">Bán chạy</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title" style="min-height: 40px; font-size: 0.95rem;"><?php echo e($product->name); ?></h5>
                        <p class="text-muted mb-2" style="font-size: 0.85rem;"><?php echo e($product->author); ?></p>
                        <p style="color: #e74c3c; font-weight: bold; font-size: 1.1rem; margin-bottom: 10px;">
                            <?php if($product->discount_price): ?>
                                <span style="text-decoration: line-through; color: #95a5a6; font-size: 0.9rem;"><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span><br>
                                <?php echo e(number_format($product->discount_price, 0, ',', '.')); ?>₫
                            <?php else: ?>
                                <?php echo e(number_format($product->price, 0, ',', '.')); ?>₫
                            <?php endif; ?>
                        </p>
                        <a href="<?php echo e(route('customer.product.detail', $product->slug)); ?>" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <nav aria-label="Page navigation">
            <?php echo e($products->links('pagination::bootstrap-4')); ?>

        </nav>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/search.blade.php ENDPATH**/ ?>