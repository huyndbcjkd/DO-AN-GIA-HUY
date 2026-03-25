

<?php $__env->startSection('title', 'Đơn hàng của tôi'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <?php
                $favoriteIds = auth()->user()->favoriteProducts()->pluck('product_id')->toArray();
                $favoriteProducts = \App\Models\Product::whereIn('id', $favoriteIds)->get();
            ?>
            <div class="card shadow-sm" style="max-width: 100%; border-radius: 14px; overflow: hidden;">
                <button class="card-header bg-danger text-white d-flex align-items-center justify-content-between" style="border-top-left-radius: 14px; border-top-right-radius: 14px; padding: 12px 16px; width: 100%; border: none; background: #ef476f; cursor: pointer; font-size: 1rem;" type="button" data-bs-toggle="collapse" data-bs-target="#favoriteProductsCollapse" aria-expanded="false" aria-controls="favoriteProductsCollapse">
                    <span style="font-size: 1rem;"><i class="fas fa-heart me-2"></i> Sản phẩm yêu thích</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="collapse" id="favoriteProductsCollapse">
                    <div class="card-body p-3">
                        <?php if($favoriteProducts->count()): ?>
                            <ul class="list-group list-group-flush">
                                <?php $__currentLoopData = $favoriteProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $favProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="list-group-item d-flex align-items-center gap-2" style="border: none; padding: 8px 0;">
                                        <a href="<?php echo e(route('customer.product.detail', $favProduct->slug)); ?>" style="display: flex; align-items: center; text-decoration: none; color: inherit; gap: 8px;">
                                            <img src="<?php echo e(asset('storage/' . $favProduct->image)); ?>" alt="<?php echo e($favProduct->name); ?>" style="width: 36px; height: 36px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.07);">
                                            <div>
                                                <strong style="font-size: 0.95rem; color: #1a3a52;"><?php echo e($favProduct->name); ?></strong><br>
                                                <small class="text-muted"><?php echo e($favProduct->author); ?></small>
                                            </div>
                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-muted text-center" style="font-size: 0.95rem;">Bạn chưa có sản phẩm yêu thích nào.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fas fa-list"></i> Đơn hàng của tôi
            </h2>
            <?php if($orders->isEmpty()): ?>
                <div class="alert alert-info text-center">
                    <p>Bạn chưa có đơn hàng nào</p>
                    <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-primary">Mua sắm ngay</a>
                </div>
            <?php else: ?>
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
                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($order->order_number); ?></strong>
                                        </td>
                                        <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                                        <td>
                                            <?php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'shipping' => 'primary',
                                                    'completed' => 'success',
                                                    'failed' => 'danger',
                                                    'refunded' => 'secondary',
                                                ];
                                            ?>
                                            <span class="badge bg-<?php echo e($statusColors[$order->status] ?? 'secondary'); ?>">
                                                <?php echo e($order->getStatusLabel()); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <strong><?php echo e(number_format($order->total, 0, ',', '.')); ?>₫</strong>
                                        </td>
                                        <td>
                                            <a href="<?php echo e(route('customer.order.detail', $order->id)); ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Chi tiết
                                            </a>
                                            <?php if(!in_array($order->status, ['shipping', 'completed', 'failed', 'refunded'])): ?>
                                                <form method="POST" action="<?php echo e(route('customer.order.cancel', $order->id)); ?>" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-times"></i> Hủy
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <nav aria-label="Page navigation" class="mt-4">
                    <?php echo e($orders->links('pagination::bootstrap-4')); ?>

                </nav>
            <?php endif; ?>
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/my-orders.blade.php ENDPATH**/ ?>