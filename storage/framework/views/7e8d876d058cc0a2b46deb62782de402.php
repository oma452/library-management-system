

<?php $__env->startSection('title', 'Current Loans'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Current Loans</h2>
</div>

<?php if($currentLoans->count() > 0): ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>ISBN</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Days Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $currentLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($transaction->book->title); ?></strong><br>
                                    <small class="text-muted">by <?php echo e($transaction->book->author); ?></small>
                                </td>
                                <td><?php echo e($transaction->book->isbn); ?></td>
                                <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                <td>
                                    <?php
                                        $daysRemaining = now()->diffInDays($transaction->due_date, false);
                                    ?>
                                    <?php if($daysRemaining > 0): ?>
                                        <span class="badge bg-success"><?php echo e($daysRemaining); ?> days</span>
                                    <?php elseif($daysRemaining == 0): ?>
                                        <span class="badge bg-warning">Due Today</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?php echo e(abs($daysRemaining)); ?> days overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($transaction->status === 'issued'): ?>
                                        <span class="badge bg-primary">Issued</span>
                                    <?php elseif($transaction->status === 'overdue'): ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-triangle"></i> Overdue
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($overdueCount > 0): ?>
        <div class="alert alert-danger mt-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Warning!</strong> You have <?php echo e($overdueCount); ?> overdue book(s). Please return them as soon as possible to avoid additional fines.
        </div>
    <?php endif; ?>

    <?php if($totalFines > 0): ?>
        <div class="alert alert-warning mt-3">
            <i class="bi bi-currency-dollar"></i>
            <strong>Outstanding Fines:</strong> $<?php echo e(number_format($totalFines, 2)); ?>

        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> You don't have any books currently borrowed.
        <br>
        <a href="<?php echo e(route('member.books.index')); ?>" class="btn btn-primary mt-3">
            <i class="bi bi-search"></i> Browse Books
        </a>
    </div>
<?php endif; ?>

<!-- Loan Limits Info -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Loan Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-primary"><?php echo e($currentLoans->count()); ?>/<?php echo e(config('library.max_books_per_member')); ?></h3>
                    <p class="text-muted mb-0">Books Borrowed</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-success"><?php echo e(config('library.loan_period_days')); ?></h3>
                    <p class="text-muted mb-0">Days Loan Period</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <h3 class="text-warning">$<?php echo e(config('library.fine_per_day')); ?></h3>
                    <p class="text-muted mb-0">Fine Per Day</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/transactions/current.blade.php ENDPATH**/ ?>