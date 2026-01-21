

<?php $__env->startSection('title', 'Overdue Books'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Overdue Books</h2>
    <a href="<?php echo e(route('admin.transactions.index')); ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> All Transactions
    </a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if($transactions->count() > 0): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <strong><?php echo e($transactions->count()); ?> overdue book(s)</strong> - Please follow up with members to return these books.
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Fine Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($transaction->member->user->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($transaction->member->member_id); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo e($transaction->book->title); ?></strong><br>
                                    <small class="text-muted"><?php echo e($transaction->book->isbn); ?></small>
                                </td>
                                <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                <td>
                                    <?php
                                        $daysOverdue = abs(now()->diffInDays($transaction->due_date, false));
                                    ?>
                                    <span class="badge bg-danger"><?php echo e($daysOverdue); ?> days</span>
                                </td>
                                <td>
                                    <?php
                                        $fineAmount = $transaction->calculateFine();
                                    ?>
                                    <span class="text-danger fw-bold">$<?php echo e(number_format($fineAmount, 2)); ?></span>
                                </td>
                                <td>
                                    <form action="<?php echo e(route('admin.transactions.return', $transaction)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Mark this book as returned?')">
                                            <i class="bi bi-check-circle"></i> Return
                                        </button>
                                    </form>
                                    <a href="<?php echo e(route('admin.members.show', $transaction->member)); ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-person"></i> View Member
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-danger">
                            <td colspan="5" class="text-end"><strong>Total Fines:</strong></td>
                            <td colspan="2">
                                <strong class="text-danger fs-5">
                                    $<?php echo e(number_format($transactions->sum(fn($t) => $t->calculateFine()), 2)); ?>

                                </strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        <?php echo e($transactions->links()); ?>

    </div>
<?php else: ?>
    <div class="alert alert-success text-center">
        <i class="bi bi-check-circle-fill"></i> 
        <strong>Great!</strong> No overdue books at this time.
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/transactions/overdue.blade.php ENDPATH**/ ?>