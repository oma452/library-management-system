

<?php $__env->startSection('title', 'Member Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Member Details</h2>
    <div>
        <a href="<?php echo e(route('admin.members.edit', $member)); ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="<?php echo e(route('admin.members.index')); ?>" class="btn btn-secondary">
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

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Member Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Member ID:</th>
                        <td><strong><?php echo e($member->member_id); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td><?php echo e($member->user->name); ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo e($member->user->email); ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo e($member->phone ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?php echo e($member->address ?: 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Member Since:</th>
                        <td><?php echo e($member->membership_date->format('M d, Y')); ?></td>
                    </tr>
                    <tr>
                        <th>Membership Expiry:</th>
                        <td>
                            <?php if($member->expiry_date): ?>
                                <?php echo e($member->expiry_date->format('M d, Y')); ?>

                                <?php if($member->isExpired()): ?>
                                    <span class="badge bg-danger ms-2">EXPIRED</span>
                                <?php elseif($member->expiry_date->diffInDays(now()) <= 30): ?>
                                    <span class="badge bg-warning ms-2">Expiring Soon</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">Not set</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php if($member->status === 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php elseif($member->status === 'suspended'): ?>
                                <span class="badge bg-danger">Suspended</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Expired</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <?php if($member->status === 'suspended'): ?>
                    <form action="<?php echo e(route('admin.members.updateStatus', $member)); ?>" method="POST" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Activate Member
                        </button>
                    </form>
                <?php else: ?>
                    <form action="<?php echo e(route('admin.members.updateStatus', $member)); ?>" method="POST" class="mt-3" onsubmit="return confirm('Suspend this member?')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="status" value="suspended">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-x-circle"></i> Suspend Member
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Membership Renewal Card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Membership Renewal</h5>
            </div>
            <div class="card-body">
                <?php if($member->expiry_date): ?>
                    <p class="text-muted mb-2">Current Expiry: <strong><?php echo e($member->expiry_date->format('M d, Y')); ?></strong></p>
                <?php else: ?>
                    <p class="text-muted mb-2">No expiry date set</p>
                <?php endif; ?>
                
                <form action="<?php echo e(route('admin.members.renew', $member)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Renew for:</label>
                        <select name="years" class="form-select" required>
                            <option value="1">1 Year</option>
                            <option value="2">2 Years</option>
                            <option value="3">3 Years</option>
                            <option value="5">5 Years</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Renew Membership
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Current Loans</h6>
                    <h3><?php echo e($activeLoans); ?></h3>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Total Fines</h6>
                    <h3 class="<?php echo e($member->total_fines > 0 ? 'text-danger' : 'text-success'); ?>">
                        $<?php echo e(number_format($member->total_fines, 2)); ?>

                    </h3>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Unpaid Fines</h6>
                    <?php
                        $unpaidFines = $member->unpaidFines()->get();
                        $unpaidCount = $unpaidFines->count();
                        $unpaidAmount = $unpaidFines->sum('amount');
                    ?>
                    <h3 class="<?php echo e($unpaidCount > 0 ? 'text-danger' : 'text-success'); ?>">
                        <?php echo e($unpaidCount); ?> fine(s) - $<?php echo e(number_format($unpaidAmount, 2)); ?>

                    </h3>
                    <?php if($unpaidCount > 0): ?>
                        <div class="alert alert-warning mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Cannot borrow books</strong> until fines are paid.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Overdue Books</h6>
                    <?php
                        $overdueBooks = $member->transactions()
                            ->where('status', 'issued')
                            ->where('due_date', '<', now())
                            ->with('book')
                            ->get();
                        $overdueCount = $overdueBooks->count();
                    ?>
                    <h3 class="<?php echo e($overdueCount > 0 ? 'text-danger' : 'text-success'); ?>">
                        <?php echo e($overdueCount); ?> book(s)
                    </h3>
                    <?php if($overdueCount > 0): ?>
                        <div class="alert alert-danger mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Cannot borrow books</strong> until overdue books are returned.
                            <ul class="mb-0 mt-2">
                                <?php $__currentLoopData = $overdueBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $overdue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($overdue->book->title); ?> (<?php echo e(now()->diffInDays($overdue->due_date)); ?> days late)</li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
                <div>
                    <h6 class="text-muted">Can Borrow Books?</h6>
                    <?php if($member->canBorrow()): ?>
                        <span class="badge bg-success fs-6">
                            <i class="bi bi-check-circle"></i> Yes
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6">
                            <i class="bi bi-x-circle"></i> No
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Current Loans -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Current Loans</h5>
            </div>
            <div class="card-body">
                <?php if($activeLoans > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $member->activeLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($transaction->book->title); ?></td>
                                        <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                        <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                        <td>
                                            <?php if($transaction->isOverdue()): ?>
                                                <span class="badge bg-danger">Overdue</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No active loans</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Borrowing History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Borrowing History</h5>
            </div>
            <div class="card-body">
                <?php if($member->transactions->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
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
                                <?php $__currentLoopData = $member->transactions()->latest()->limit(20)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($transaction->book->title); ?></td>
                                        <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                        <td><?php echo e($transaction->due_date->format('M d, Y')); ?></td>
                                        <td>
                                            <?php if($transaction->return_date): ?>
                                                <?php echo e($transaction->return_date->format('M d, Y')); ?>

                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($transaction->status === 'issued'): ?>
                                                <span class="badge bg-primary">Issued</span>
                                            <?php elseif($transaction->status === 'returned'): ?>
                                                <span class="badge bg-success">Returned</span>
                                            <?php else: ?>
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
                <?php else: ?>
                    <p class="text-muted mb-0">No borrowing history</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/members/show.blade.php ENDPATH**/ ?>