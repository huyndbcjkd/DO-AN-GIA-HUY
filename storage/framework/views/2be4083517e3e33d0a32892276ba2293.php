

<?php $__env->startSection('title', 'Thanh toán'); ?>

<?php $__env->startSection('content'); ?>

                    <!-- Bắt đầu form lớn -->
<form method="POST" action="<?php echo e(route('customer.checkout.post')); ?>">
    <?php echo csrf_field(); ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?php echo e(old('name', auth()->user()->name)); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone" value="<?php echo e(old('phone', auth()->user()->phone)); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="address" value="<?php echo e(old('address', auth()->user()->address)); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Thành phố/Tỉnh <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="city" value="<?php echo e(old('city', auth()->user()->city)); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Ghi chú thêm</label>
                            <textarea class="form-control" name="notes" rows="3"><?php echo e(old('notes')); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Hình thức thanh toán</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                        <label class="form-check-label" for="cod">
                            <strong>Thanh toán khi nhận hàng (COD)</strong>
                            <br>
                            <small class="text-muted">Bạn sẽ thanh toán khi nhận hàng</small>
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                        <label class="form-check-label" for="card">
                            <strong>Thẻ tín dụng/Debit</strong>
                            <br>
                            <small class="text-muted">Thanh toán trực tuyến bằng thẻ</small>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="transfer">
                        <label class="form-check-label" for="transfer">
                            <strong>Chuyển khoản ngân hàng</strong>
                            <br>
                            <small class="text-muted">Chuyển khoản trước khi giao hàng</small>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Đơn hàng của bạn</h5>
                </div>
                <div class="card-body">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo e($item->product->name); ?> x<?php echo e($item->quantity); ?></span>
                            <strong><?php echo e(number_format($item->getTotalPrice(), 0, ',', '.')); ?>₫</strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tạm tính:</span>
                        <strong><?php echo e(number_format($subtotal, 0, ',', '.')); ?>₫</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Phí vận chuyển:</span>
                        <strong><?php echo e(number_format($shippingCost, 0, ',', '.')); ?>₫</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Thuế (10%):</span>
                        <strong><?php echo e(number_format($tax, 0, ',', '.')); ?>₫</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Tổng cộng:</h5>
                        <h5 class="text-danger"><?php echo e(number_format($total, 0, ',', '.')); ?>₫</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-12">
            <button type="submit" class="btn btn-success btn-lg w-100">
                <i class="fas fa-check"></i> Hoàn tất đơn hàng
            </button>
        </div>
    </div>
</form>

<div id="bankTransferModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.2);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;max-width:400px;width:90vw;margin:auto;box-shadow:0 2px 16px rgba(0,0,0,0.15);position:relative;padding:24px 16px 16px 16px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <span style="font-weight:600;font-size:18px;color:#1976d2;">Thông tin chuyển khoản BIDV</span>
            <button onclick="closeBankModal()" style="background:none;border:none;font-size:20px;color:#1976d2;cursor:pointer;">×</button>
        </div>
        <div style="text-align:center;">
            <img src="https://img.vietqr.io/image/BIDV-1234567890-qr_only.png?amount=0&addInfo=Thanh%20toan%20don%20hang" alt="QR BIDV" style="max-width:220px;width:100%;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
            <div style="margin-top:10px;font-size:16px;">
                <b>STK:</b> 1234567890<br>
                <b>Tên:</b> NGUYEN VAN A
            </div>
            <div style="margin-top:16px;color:#e53935;font-size:15px;">Vui lòng chuyển khoản đúng nội dung để xác nhận đơn hàng!</div>
        </div>
        <button onclick="closeBankModal()" style="margin-top:18px;width:100%;background:#607d8b;color:#fff;border:none;padding:8px 0;border-radius:6px;font-size:16px;cursor:pointer;">ĐÓNG</button>
    </div>
</div>

<?php $__env->stopSection(); ?>

<script>
function showBankModal() {
    var modal = document.getElementById('bankTransferModal');
    if (modal.style.display !== 'flex') {
        modal.style.display = 'flex';
    }
}
function closeBankModal() {
    document.getElementById('bankTransferModal').style.display = 'none';
}
document.addEventListener('DOMContentLoaded', function() {
    var transferRadio = document.getElementById('transfer');
    var radios = document.querySelectorAll('input[name="payment_method"]');
    transferRadio.addEventListener('click', function() {
        if (transferRadio.checked) {
            showBankModal();
        }
    });
    document.getElementById('bankTransferModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeBankModal();
        }
    });
    radios.forEach(function(radio) {
        if (radio.id !== 'transfer') {
            radio.addEventListener('click', function() {
                closeBankModal();
            });
        }
    });
});
</script>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/checkout.blade.php ENDPATH**/ ?>