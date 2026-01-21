

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title">Dashboard</h1>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Books</h6>
                        <h2 class="mb-0"><?php echo e($stats['total_books']); ?></h2>
                        <small class="text-success"><?php echo e($stats['available_books']); ?> Available</small>
                    </div>
                    <div class="text-primary" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Members</h6>
                        <h2 class="mb-0"><?php echo e($stats['total_members']); ?></h2>
                        <small class="text-muted">Registered Members</small>
                    </div>
                    <div class="text-success" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Loans</h6>
                        <h2 class="mb-0"><?php echo e($stats['active_loans']); ?></h2>
                        <small class="text-danger"><?php echo e($stats['overdue_loans']); ?> Overdue</small>
                    </div>
                    <div class="text-warning" style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Transactions -->
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history"></i> Recent Transactions</span>
                <a href="<?php echo e(route('admin.transactions.index')); ?>" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if($recentTransactions->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Book</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($transaction->member->user->name); ?></td>
                                    <td><?php echo e(Str::limit($transaction->book->title, 30)); ?></td>
                                    <td><?php echo e($transaction->issue_date->format('M d, Y')); ?></td>
                                    <td>
                                        <?php if($transaction->status === 'issued'): ?>
                                            <span class="badge bg-primary">Issued</span>
                                        <?php elseif($transaction->status === 'returned'): ?>
                                            <span class="badge bg-success">Returned</span>
                                        <?php else: ?>
                                            <span class="badge badge-overdue">Overdue</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent transactions</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Overdue Books Alert -->
    <div class="col-md-5 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i> Overdue Books
            </div>
            <div class="card-body">
                <?php if($overdueBooks->count() > 0): ?>
                    <div style="max-height: 400px; overflow-y: auto;">
                        <?php $__currentLoopData = $overdueBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $overdue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="alert alert-warning mb-2">
                            <strong><?php echo e($overdue->member->user->name); ?></strong><br>
                            <small><?php echo e(Str::limit($overdue->book->title, 40)); ?></small><br>
                            <small class="text-danger">
                                Due: <?php echo e($overdue->due_date->format('M d, Y')); ?> 
                                (<?php echo e($overdue->due_date->diffForHumans()); ?>)
                            </small>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <a href="<?php echo e(route('admin.transactions.overdue')); ?>" class="btn btn-sm btn-danger w-100 mt-2">
                        View All Overdue
                    </a>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No overdue books</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Unpaid Fines -->
        <div class="card border-warning mt-3">
            <div class="card-header bg-warning">
                <i class="bi bi-cash"></i> Unpaid Fines
            </div>
            <div class="card-body text-center">
                <h3 class="mb-0">$<?php echo e(number_format($stats['total_fines'], 2)); ?></h3>
                <small class="text-muted">Total Outstanding</small>
                <a href="<?php echo e(route('admin.fines.index')); ?>" class="btn btn-sm btn-warning w-100 mt-3">
                    Manage Fines
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Quick Actions
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.books.create')); ?>" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus-circle"></i><br>Add New Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.members.create')); ?>" class="btn btn-outline-success w-100">
                            <i class="bi bi-person-plus"></i><br>Add New Member
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.transactions.create')); ?>" class="btn btn-outline-info w-100">
                            <i class="bi bi-book-half"></i><br>Issue Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('admin.transactions.overdue')); ?>" class="btn btn-outline-danger w-100">
                            <i class="bi bi-exclamation-triangle"></i><br>View Overdue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>