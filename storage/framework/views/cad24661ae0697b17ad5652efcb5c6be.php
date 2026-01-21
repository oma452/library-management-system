

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Transactions</h2>
        <a href="<?php echo e(route('admin.transactions.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Issue Book
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('admin.transactions.index')); ?>" method="GET" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Search by book or member..." 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="issued" <?php echo e(request('status') == 'issued' ? 'selected' : ''); ?>>Issued</option>
                            <option value="returned" <?php echo e(request('status') == 'returned' ? 'selected' : ''); ?>>Returned</option>
                            <option value="overdue" <?php echo e(request('status') == 'overdue' ? 'selected' : ''); ?>>Overdue</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" 
                               name="from_date" 
                               class="form-control" 
                               placeholder="From Date" 
                               value="<?php echo e(request('from_date')); ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" 
                               name="to_date" 
                               class="form-control" 
                               placeholder="To Date" 
                               value="<?php echo e(request('to_date')); ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <a href="<?php echo e(route('admin.transactions.index')); ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><strong>#<?php echo e($transaction->id); ?></strong></td>
                                <td>
                                    <div><?php echo e($transaction->book->title); ?></div>
                                    <small class="text-muted"><?php echo e($transaction->book->author); ?></small>
                                </td>
                                <td>
                                    <div><?php echo e($transaction->member->user->name); ?></div>
                                    <small class="text-muted"><?php echo e($transaction->member->member_id); ?></small>
                                </td>
                                <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                <td>
                                    <?php if($transaction->return_date): ?>
                                        <?php echo e($transaction->return_date->format('M d, Y')); ?>

                                    <?php else: ?>
                                        <span class="text-muted">Not returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($transaction->status == 'issued'): ?>
                                        <?php if($transaction->due_date < now() && !$transaction->return_date): ?>
                                            <span class="badge bg-danger">Overdue</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Issued</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-success">Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?php echo e(route('admin.transactions.show', $transaction->id)); ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($transaction->status == 'issued'): ?>
                                            <form action="<?php echo e(route('admin.transactions.return', $transaction)); ?>" 
                                                  method="POST" 
                                                  class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" 
                                                        class="btn btn-outline-success" 
                                                        title="Mark as Returned"
                                                        onclick="return confirm('Mark this book as returned?')">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted mb-0">No transactions found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($transactions->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($transactions->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/transactions/index.blade.php ENDPATH**/ ?>