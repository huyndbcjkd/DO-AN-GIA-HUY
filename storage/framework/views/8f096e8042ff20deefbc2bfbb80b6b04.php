

<?php $__env->startSection('page-title', 'Quản lý sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách sản phẩm</h3>
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm mới
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.products.search')); ?>" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="<?php echo e($query ?? ''); ?>">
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
                    <th>Tên sản phẩm</th>
                    <!-- Xóa cột ảnh để bảng đều -->
                    <th>Danh mục</th>
                    <th>Tác giả</th>
                    <th>Giá</th>
                    <th>Kho</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($product->name); ?></td>
                        <!-- Ẩn cột ảnh theo yêu cầu -->
                        <td><?php echo e($product->category->name); ?></td>
                        <td><?php echo e($product->author); ?></td>
                        <td><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</td>
                        <td><?php echo e($product->quantity); ?></td>
                        <td>
                            <?php if($product->quantity > 0): ?>
                                <span class="badge bg-success">Còn hàng</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Hết hàng</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" style="display: inline;" onsubmit="return confirm('Xóa sản phẩm này?')">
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
                        <td colspan="7" class="text-center">Không có sản phẩm nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    <?php echo e($products->links('pagination::bootstrap-4')); ?>

</nav>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/admin/products/index.blade.php ENDPATH**/ ?>