

<?php $__env->startSection('title', 'Chi tiết đơn hàng'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="mb-4">
        <i class="fas fa-receipt"></i> Chi tiết đơn hàng <?php echo e($order->order_number); ?>

    </h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Số đơn hàng:</strong><br>
                            <?php echo e($order->order_number); ?>

                        </div>
                        <div class="col-md-6">
                            <strong>Ngày đặt:</strong><br>
                            <?php echo e($order->created_at->format('d/m/Y H:i')); ?>

                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Trạng thái:</strong><br>
                            <span class="badge bg-info"><?php echo e($order->getStatusLabel()); ?></span>
                        </div>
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
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Chi tiết sản phẩm</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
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

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Địa chỉ giao hàng</h5>
                </div>
                <div class="card-body">
                    <p><?php echo e($order->shipping_address); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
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
                    <div class="d-flex justify-content-between mb-4">
                        <h5>Tổng cộng:</h5>
                        <h5 class="text-danger"><?php echo e(number_format($order->total, 0, ',', '.')); ?>₫</h5>
                    </div>
                    <?php if(!in_array($order->status, ['shipping', 'completed', 'failed', 'refunded'])): ?>
                        <form method="POST" action="<?php echo e(route('customer.order.cancel', $order->id)); ?>" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-times"></i> Hủy đơn hàng
                            </button>
                        </form>
                    <?php endif; ?>
                    <a href="<?php echo e(route('customer.my-orders')); ?>" class="btn btn-outline-primary w-100 mt-2">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/order-detail.blade.php ENDPATH**/ ?>