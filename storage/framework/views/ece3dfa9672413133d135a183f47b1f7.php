

<?php $__env->startSection('title', 'Sản phẩm yêu thích'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-heart text-danger"></i> Sản phẩm yêu thích</h2>
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $favorite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <a href="<?php echo e(route('customer.product.detail', $favorite->product->slug)); ?>">
                        <img src="<?php echo e(asset('storage/' . $favorite->product->image)); ?>" class="card-img-top" alt="<?php echo e($favorite->product->name); ?>">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($favorite->product->name); ?></h5>
                        <p class="card-text"><?php echo e(number_format($favorite->product->price, 0, ',', '.')); ?> đ</p>
                        <form method="POST" action="<?php echo e(route('customer.favorites.destroy')); ?>" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi yêu thích?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($favorite->product->id); ?>">
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-heart-broken"></i> Bỏ yêu thích</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <p>Bạn chưa có sản phẩm yêu thích nào.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/favorites.blade.php ENDPATH**/ ?>