

<?php $__env->startSection('title', 'Giỏ hàng'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn
    </h2>

    <?php if($cartItems->isEmpty()): ?>
        <div class="alert alert-info text-center">
            <p>Giỏ hàng của bạn đang trống</p>
            <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <strong><?php echo e($item->product->name); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo e($item->product->author); ?></small>
                                            </div>
                                        </td>
                                        <td><?php echo e(number_format($item->price, 0, ',', '.')); ?>₫</td>
                                        <td>
                                            <form method="POST" action="<?php echo e(route('customer.cart.update', $item->id)); ?>" class="d-flex">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" class="form-control form-control-sm" style="width: 70px;">
                                                <button type="submit" class="btn btn-sm btn-primary ms-2">Cập nhật</button>
                                            </form>
                                        </td>
                                        <td><?php echo e(number_format($item->getTotalPrice(), 0, ',', '.')); ?>₫</td>
                                        <td>
                                            <form method="POST" action="<?php echo e(route('customer.cart.remove', $item->id)); ?>" onsubmit="return confirm('Xóa sản phẩm này?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tóm tắt đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tạm tính:</span>
                            <strong><?php echo e(number_format($subtotal, 0, ',', '.')); ?>₫</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Phí vận chuyển:</span>
                            <strong>30,000₫</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Thuế (10%):</span>
                            <strong><?php echo e(number_format($subtotal * 0.1, 0, ',', '.')); ?>₫</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5>Tổng cộng:</h5>
                            <h5 class="text-danger"><?php echo e(number_format($subtotal + 30000 + ($subtotal * 0.1), 0, ',', '.')); ?>₫</h5>
                        </div>
                        <a href="<?php echo e(route('customer.checkout')); ?>" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-lock"></i> Thanh toán
                        </a>
                        <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-outline-primary w-100 mt-2">
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/cart.blade.php ENDPATH**/ ?>