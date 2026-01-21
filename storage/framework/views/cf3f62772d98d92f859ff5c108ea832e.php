

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Fines</h2>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Unpaid</h6>
                            <h3>$<?php echo e(number_format($stats['total_unpaid'], 2)); ?></h3>
                            <small><?php echo e($stats['count_unpaid']); ?> unpaid fines</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Paid</h6>
                            <h3>$<?php echo e(number_format($stats['total_paid'], 2)); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Fines</h6>
                            <h3>$<?php echo e(number_format($stats['total_unpaid'] + $stats['total_paid'], 2)); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('admin.fines.index')); ?>" method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search by member or transaction..." 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="payment_status" class="form-select">
                            <option value="">All Status</option>
                            <option value="unpaid" <?php echo e(request('payment_status') == 'unpaid' ? 'selected' : ''); ?>>Unpaid</option>
                            <option value="paid" <?php echo e(request('payment_status') == 'paid' ? 'selected' : ''); ?>>Paid</option>
                            <option value="partially_paid" <?php echo e(request('payment_status') == 'partially_paid' ? 'selected' : ''); ?>>Partially Paid</option>
                            <option value="waived" <?php echo e(request('payment_status') == 'waived' ? 'selected' : ''); ?>>Waived</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-select">
                            <option value="">Sort By</option>
                            <option value="amount_desc" <?php echo e(request('sort') == 'amount_desc' ? 'selected' : ''); ?>>Amount (High to Low)</option>
                            <option value="amount_asc" <?php echo e(request('sort') == 'amount_asc' ? 'selected' : ''); ?>>Amount (Low to High)</option>
                            <option value="date_desc" <?php echo e(request('sort') == 'date_desc' ? 'selected' : ''); ?>>Date (Newest)</option>
                            <option value="date_asc" <?php echo e(request('sort') == 'date_asc' ? 'selected' : ''); ?>>Date (Oldest)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Transaction</th>
                            <th>Fine Amount</th>
                            <th>Overdue Days</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $fines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong>#<?php echo e($fine->id); ?></strong></td>
                                <td>
                                    <div><?php echo e($fine->member->user->name); ?></div>
                                    <small class="text-muted"><?php echo e($fine->member->member_id); ?></small>
                                </td>
                                <td>
                                    <div><?php echo e($fine->transaction->book->title); ?></div>
                                    <small class="text-muted">Transaction #<?php echo e($fine->transaction->id); ?></small>
                                </td>
                                <td>$<?php echo e(number_format($fine->amount, 2)); ?></td>
                                <td><?php echo e($fine->overdue_days); ?> days</td>
                                <td>
                                    <?php if($fine->paid): ?>
                                        <span class="badge bg-success">Paid</span>
                                        <br><small><?php echo e($fine->paid_date ? $fine->paid_date->format('M d, Y') : ''); ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Unpaid</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?php echo e(route('admin.transactions.show', $fine->transaction_id)); ?>" 
                                           class="btn btn-outline-info" 
                                           title="View Transaction">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($fine->paid == false): ?>
                                            <form action="<?php echo e(route('admin.fines.pay', $fine)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" 
                                                        class="btn btn-outline-success" 
                                                        title="Mark as Paid"
                                                        onclick="return confirm('Mark this fine as paid?')">
                                                    <i class="bi bi-cash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <p class="text-muted mb-0">No fines found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($fines->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($fines->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/fines/index.blade.php ENDPATH**/ ?>