

<?php $__env->startSection('page-title', 'Chi tiết đơn hàng'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Thông tin đơn hàng: <?php echo e($order->order_number); ?></h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Ngày đặt:</strong><br>
                        <?php echo e($order->created_at->format('d/m/Y H:i')); ?>

                    </div>
                    <div class="col-md-6">
                        <strong>Khách hàng:</strong><br>
                        <?php echo e($order->user->name); ?> (<?php echo e($order->user->email); ?>)
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Hình thức thanh toán:</strong><br>
                        <?php
                            $paymentMethods = [
                                'cod' => 'Thanh toán khi nhận hàng',
                                'card' => 'Thẻ tín dụng',
                                'transfer' => 'Chuyển khoản',
                            ];
                        ?>
                        <?php echo e($paymentMethods[$order->payment_method] ?? $order->payment_method); ?>

                    </div>
                    <div class="col-md-6">
                        <strong>Địa chỉ giao hàng:</strong><br>
                        <?php echo e($order->shipping_address); ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Chi tiết sản phẩm</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($item->product->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($item->product->author); ?></small>
                                </td>
                                <td><?php echo e(number_format($item->price, 0, ',', '.')); ?>₫</td>
                                <td><?php echo e($item->quantity); ?></td>
                                <td><?php echo e(number_format($item->total, 0, ',', '.')); ?>₫</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Cập nhật trạng thái</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.orders.update-status', $order->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <label class="form-label">Trạng thái</label>
                    <select class="form-control mb-3" name="status" required>
                        <option value="pending" <?php if($order->status == 'pending'): ?> selected <?php endif; ?>>Chờ xác nhận</option>
                        <option value="confirmed" <?php if($order->status == 'confirmed'): ?> selected <?php endif; ?>>Đã xác nhận</option>
                        <option value="shipping" <?php if($order->status == 'shipping'): ?> selected <?php endif; ?>>Đang giao</option>
                        <option value="completed" <?php if($order->status == 'completed'): ?> selected <?php endif; ?>>Hoàn tất</option>
                        <option value="failed" <?php if($order->status == 'failed'): ?> selected <?php endif; ?>>Giao thất bại</option>
                        <option value="refunded" <?php if($order->status == 'refunded'): ?> selected <?php endif; ?>>Đã hoàn</option>
                    </select>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tóm tắt đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <strong><?php echo e(number_format($order->subtotal, 0, ',', '.')); ?>₫</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí vận chuyển:</span>
                    <strong><?php echo e(number_format($order->shipping_cost, 0, ',', '.')); ?>₫</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Thuế:</span>
                    <strong><?php echo e(number_format($order->tax, 0, ',', '.')); ?>₫</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <h5>Tổng cộng:</h5>
                    <h5 class="text-danger"><?php echo e(number_format($order->total, 0, ',', '.')); ?>₫</h5>
                </div>
            </div>
        </div>

        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-primary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>