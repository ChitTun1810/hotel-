<?php $__env->startSection('title', 'Bookings'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1><i class="fas fa-calendar-alt mr-2" style="color:#c9a84c"></i> Bookings Management</h1>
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
        <h3 class="card-title">Filter Bookings</h3>
    </div>
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <label class="mr-2">Status:</label>
            <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <option value="">All</option>
                <?php $__currentLoopData = ['pending','confirmed','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e(request('status') == $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php if(request('status')): ?>
                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-sm btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">All Bookings (<?php echo e($bookings->total()); ?>)</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Nights</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($booking->id); ?></td>
                    <td>
                        <strong><?php echo e($booking->user->name); ?></strong><br>
                        <small class="text-muted"><?php echo e($booking->user->email); ?></small>
                    </td>
                    <td><?php echo e($booking->room->name); ?></td>
                    <td><?php echo e($booking->check_in->format('M d, Y')); ?></td>
                    <td><?php echo e($booking->check_out->format('M d, Y')); ?></td>
                    <td><?php echo e($booking->nights); ?></td>
                    <td><strong>$<?php echo e(number_format($booking->total_price, 2)); ?></strong></td>
                    <td>
                        <span class="badge badge-<?php echo e($booking->status_badge); ?>">
                            <?php echo e(ucfirst($booking->status)); ?>

                        </span>
                    </td>
                    <td>
                        <form method="POST" action="<?php echo e(route('admin.bookings.status', $booking)); ?>" style="display:inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-control form-control-sm d-inline-block" style="width:auto"
                                    onchange="this.form.submit()">
                                <?php $__currentLoopData = ['pending','confirmed','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($s); ?>" <?php echo e($booking->status == $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </form>
                        <form method="POST" action="<?php echo e(route('admin.bookings.destroy', $booking)); ?>" style="display:inline"
                              onsubmit="return confirm('Delete this booking?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-xs btn-danger ml-1"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($bookings->hasPages()): ?>
    <div class="card-footer">
        <?php echo e($bookings->appends(request()->query())->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/admin/bookings/index.blade.php ENDPATH**/ ?>