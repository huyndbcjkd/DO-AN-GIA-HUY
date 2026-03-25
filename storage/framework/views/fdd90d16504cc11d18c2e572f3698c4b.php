

<?php $__env->startSection('page-title', 'Quản lý người dùng'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Danh sách người dùng</h3>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('admin.users.search')); ?>" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Tìm kiếm theo tên hoặc email..." value="<?php echo e($query ?? ''); ?>">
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
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($user->name); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td><?php echo e($user->phone ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($user->isAdmin() ? 'danger' : 'info'); ?>">
                                <?php echo e($user->isAdmin() ? 'Admin' : 'Khách hàng'); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($user->is_active): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Khóa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.users.toggle-active', $user->id)); ?>" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm <?php echo e($user->is_active ? 'btn-danger' : 'btn-success'); ?>">
                                    <i class="fas <?php echo e($user->is_active ? 'fa-lock' : 'fa-unlock'); ?>"></i> <?php echo e($user->is_active ? 'Khóa' : 'Kích hoạt'); ?>

                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" style="display: inline;" onsubmit="return confirm('Xóa người dùng này?')">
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
                        <td colspan="6" class="text-center">Không có người dùng nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<nav class="mt-4">
    <?php echo e($users->links('pagination::bootstrap-4')); ?>

</nav>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bookstore\resources\views/admin/users/index.blade.php ENDPATH**/ ?>