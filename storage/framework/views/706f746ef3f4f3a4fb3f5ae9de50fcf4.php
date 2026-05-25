<?php $__env->startSection('title', 'Manage Rooms'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1><i class="fas fa-door-open mr-2" style="color:#c9a84c"></i> Rooms Management</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle mr-1"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">All Rooms (<?php echo e($rooms->total()); ?>)</h3>
        <div class="card-tools">
            <a href="<?php echo e(route('admin.rooms.create')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Room
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Price/Night</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($room->id); ?></td>
                    <td><strong><?php echo e($room->name); ?></strong></td>
                    <td><span class="badge badge-info"><?php echo e(ucfirst($room->type)); ?></span></td>
                    <td>$<?php echo e(number_format($room->price_per_night, 2)); ?></td>
                    <td><i class="fas fa-users text-muted mr-1"></i><?php echo e($room->capacity); ?></td>
                    <td>
                        <?php if($room->is_available): ?>
                            <span class="badge badge-success">Available</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Unavailable</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.rooms.edit', $room)); ?>" class="btn btn-xs btn-warning mr-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="<?php echo e(route('admin.rooms.destroy', $room)); ?>" style="display:inline"
                              onsubmit="return confirm('Delete this room?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-xs btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No rooms found. <a href="<?php echo e(route('admin.rooms.create')); ?>">Add one</a>.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($rooms->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($rooms->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/rooms/index.blade.php ENDPATH**/ ?>