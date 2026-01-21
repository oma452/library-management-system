

<?php $__env->startSection('title', 'Borrowing History'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Borrowing History</h2>
</div>

<?php if($transactions->count() > 0): ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($transaction->book->title); ?></strong><br>
                                    <small class="text-muted">by <?php echo e($transaction->book->author); ?></small>
                                </td>
                                <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                <td>
                                    <?php if($transaction->return_date): ?>
                                        <?php echo e($transaction->return_date->format('M d, Y')); ?>

                                    <?php else: ?>
                                        <span class="badge bg-primary">Not Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($transaction->status === 'issued'): ?>
                                        <span class="badge bg-primary">Issued</span>
                                    <?php elseif($transaction->status === 'returned'): ?>
                                        <span class="badge bg-success">Returned</span>
                                    <?php elseif($transaction->status === 'overdue'): ?>
                                        <span class="badge bg-danger">Overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($transaction->fine_amount > 0): ?>
                                        <span class="text-danger">$<?php echo e(number_format($transaction->fine_amount, 2)); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">$0.00</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        <?php echo e($transactions->links()); ?>

    </div>
<?php else: ?>
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> You haven't borrowed any books yet.
        <br>
        <a href="<?php echo e(route('member.books.index')); ?>" class="btn btn-primary mt-3">
            <i class="bi bi-search"></i> Browse Books
        </a>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/transactions/index.blade.php ENDPATH**/ ?>