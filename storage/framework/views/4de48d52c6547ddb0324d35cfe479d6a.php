

<?php $__env->startSection('title', 'Liên hệ'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h1 class="mb-4">Liên hệ với BookStore</h1>
    <div class="row">
        <div class="col-md-6 mb-4">
            <h4>Thông tin liên hệ</h4>
            <ul class="list-unstyled">
                <li><strong>Email:</strong> info@bookstore.vn</li>
                <li><strong>Điện thoại:</strong> 0912 345 678</li>
                <li><strong>Địa chỉ:</strong> Hà Nội, Việt Nam</li>
            </ul>
            <h5 class="mt-4">Mạng xã hội</h5>
            <a href="#" class="me-3"><i class="fab fa-facebook fa-lg"></i></a>
            <a href="#" class="me-3"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#"><i class="fab fa-twitter fa-lg"></i></a>
        </div>
        <div class="col-md-6">
            <h4>Gửi tin nhắn cho chúng tôi</h4>
            <form>
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="name" placeholder="Nhập họ tên">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Nhập email">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Nội dung</label>
                    <textarea class="form-control" id="message" rows="4" placeholder="Nhập nội dung"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi liên hệ</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/customer/contact.blade.php ENDPATH**/ ?>