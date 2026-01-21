

<?php $__env->startSection('title', 'Transaction Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Transaction Details</h2>
    <div>
        <?php if($transaction->status === 'issued'): ?>
            <form action="<?php echo e(route('admin.transactions.return', $transaction)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-success" onclick="return confirm('Mark this book as returned?')">
                    <i class="bi bi-check-circle"></i> Return Book
                </button>
            </form>
        <?php endif; ?>
        <a href="<?php echo e(route('admin.transactions.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Transaction Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Transaction ID:</th>
                        <td><strong>#<?php echo e($transaction->id); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php if($transaction->status === 'issued'): ?>
                                <?php if($transaction->isOverdue()): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Issued</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-success">Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Issue Date:</th>
                        <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                    </tr>
                    <tr>
                        <th>Due Date:</th>
                        <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                    </tr>
                    <tr>
                        <th>Return Date:</th>
                        <td>
                            <?php if($transaction->return_date): ?>
                                <?php echo e($transaction->return_date->format('M d, Y')); ?>

                            <?php else: ?>
                                <span class="text-muted">Not returned yet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Loan Period:</th>
                        <td><?php echo e($transaction->issue_date->diffInDays($transaction->due_date)); ?> days</td>
                    </tr>
                    <?php if($transaction->status === 'issued' && !$transaction->return_date): ?>
                        <tr>
                            <th>Days Remaining:</th>
                            <td>
                                <?php
                                    $daysRemaining = (int) now()->diffInDays($transaction->due_date, false);
                                ?>
                                <?php if($daysRemaining < 0): ?>
                                    <span class="badge bg-danger"><?php echo e(abs($daysRemaining)); ?> days overdue</span>
                                <?php elseif($daysRemaining == 0): ?>
                                    <span class="badge bg-warning">Due today</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo e($daysRemaining); ?> days remaining</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php if($transaction->fine_amount > 0): ?>
                        <tr>
                            <th>Fine Amount:</th>
                            <td><span class="text-danger fw-bold">$<?php echo e(number_format($transaction->fine_amount, 2)); ?></span></td>
                        </tr>
                    <?php endif; ?>
                </table>

                <?php if($transaction->notes): ?>
                    <hr>
                    <h6>Notes:</h6>
                    <p class="text-muted mb-0"><?php echo e($transaction->notes); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Member Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Member ID:</th>
                        <td><?php echo e($transaction->member->member_id); ?></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td><?php echo e($transaction->member->user->name); ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo e($transaction->member->user->email); ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo e($transaction->member->phone ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php if($transaction->member->status === 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Active Loans:</th>
                        <td><?php echo e($transaction->member->activeLoans()->count()); ?></td>
                    </tr>
                    <tr>
                        <th>Total Fines:</th>
                        <td class="<?php echo e($transaction->member->total_fines > 0 ? 'text-danger' : 'text-success'); ?>">
                            $<?php echo e(number_format($transaction->member->total_fines, 2)); ?>

                        </td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="<?php echo e(route('admin.members.show', $transaction->member)); ?>" class="btn btn-sm btn-info w-100">
                        <i class="bi bi-person"></i> View Member Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Book Information</h5>
            </div>
            <div class="card-body">
                <?php if($transaction->book->cover_image): ?>
                    <img src="<?php echo e(asset('storage/' . $transaction->book->cover_image)); ?>" 
                         alt="<?php echo e($transaction->book->title); ?>" 
                         class="img-fluid rounded mb-3">
                <?php endif; ?>
                
                <table class="table table-borderless mb-0">
                    <tr>
                        <th>Title:</th>
                        <td><?php echo e($transaction->book->title); ?></td>
                    </tr>
                    <tr>
                        <th>Author:</th>
                        <td><?php echo e($transaction->book->author); ?></td>
                    </tr>
                    <tr>
                        <th>ISBN:</th>
                        <td><?php echo e($transaction->book->isbn); ?></td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td><?php echo e($transaction->book->category); ?></td>
                    </tr>
                    <tr>
                        <th>Rack Number:</th>
                        <td><?php echo e($transaction->book->rack_number ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Available:</th>
                        <td><?php echo e($transaction->book->available_quantity); ?> / <?php echo e($transaction->book->total_quantity); ?></td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="<?php echo e(route('admin.books.show', $transaction->book)); ?>" class="btn btn-sm btn-info w-100">
                        <i class="bi bi-book"></i> View Book Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if($transaction->fine && $transaction->fine_amount > 0): ?>
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Fine Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <h6 class="text-muted">Fine Amount</h6>
                    <h3 class="text-danger">$<?php echo e(number_format($transaction->fine_amount, 2)); ?></h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Days Overdue</h6>
                    <h3><?php echo e($transaction->isOverdue() ? abs(now()->diffInDays($transaction->due_date, false)) : 0); ?></h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Fine Status</h6>
                    <h3>
                        <?php if($transaction->fine && $transaction->fine->status === 'paid'): ?>
                            <span class="badge bg-success">Paid</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Unpaid</span>
                        <?php endif; ?>
                    </h3>
                </div>
                <?php if($transaction->fine && $transaction->fine->status === 'unpaid'): ?>
                    <div class="col-md-3">
                        <form action="<?php echo e(route('admin.fines.update', $transaction->fine)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="status" value="paid">
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Mark this fine as paid?')">
                                <i class="bi bi-check-circle"></i> Mark as Paid
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/transactions/show.blade.php ENDPATH**/ ?>