

<?php $__env->startSection('page-title', 'Quản lý đơn hàng'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách đơn hàng</h3>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.orders.search')); ?>" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Tìm kiếm theo số đơn hàng hoặc email..." value="<?php echo e($query ?? ''); ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Số đơn hàng</th>
                    <th>Khách hàng</th>
                    <th>Tổng cộng</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <strong><?php echo e($order->order_number); ?></strong>
                        </td>
                        <td><?php echo e($order->user->name); ?></td>
                        <td><?php echo e(number_format($order->total, 0, ',', '.')); ?>₫</td>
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
                                <div class="mt-1">
                                    <?php
                                        $nextStatuses = [
                                            'pending' => ['confirmed' => 'Đã xác nhận'],
                                            'confirmed' => ['shipping' => 'Đang giao'],
                                            'shipping' => ['completed' => 'Hoàn tất', 'failed' => 'Giao thất bại'],
                                            'completed' => ['refunded' => 'Đã hoàn'],
                                            'failed' => ['refunded' => 'Đã hoàn'],
                                            'refunded' => [],
                                        ];
                                    ?>
                                    <?php $__currentLoopData = $nextStatuses[$order->status] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $next => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <form method="POST" action="<?php echo e(route('admin.orders.updateStatus', $order->id)); ?>" style="display:inline-block">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="<?php echo e($next); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-<?php echo e($statusColors[$next] ?? 'secondary'); ?> mx-1"><?php echo e($label); ?></button>
                                        </form>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                        </td>
                        <td><?php echo e($order->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i')); ?></td>
                        <td>
                            <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.orders.destroy', $order->id)); ?>" style="display: inline;" onsubmit="return confirm('Xóa đơn hàng này?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">Không có đơn hàng nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    <?php echo e($orders->links('pagination::bootstrap-4')); ?>

</nav>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>