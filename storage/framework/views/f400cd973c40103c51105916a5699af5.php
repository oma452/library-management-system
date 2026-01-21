

<?php $__env->startSection('title', 'Member Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title">Welcome, <?php echo e(auth()->user()->name); ?>!</h1>

<!-- Member Info & Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <i class="bi bi-bookmark text-primary" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0"><?php echo e($stats['active_loans']); ?></h3>
                <small class="text-muted">Current Loans</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card danger">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0"><?php echo e($stats['overdue_loans']); ?></h3>
                <small class="text-muted">Overdue Books</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body text-center">
                <i class="bi bi-cash text-warning" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0">$<?php echo e(number_format($stats['total_fines'], 2)); ?></h3>
                <small class="text-muted">Total Fines</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body text-center">
                <i class="bi bi-book text-success" style="font-size: 2rem;"></i>
                <h3 class="mt-2 mb-0"><?php echo e($stats['books_borrowed']); ?></h3>
                <small class="text-muted">Total Borrowed</small>
            </div>
        </div>
    </div>
</div>

<!-- Alerts -->
<?php if($overdueLoans->count() > 0): ?>
<div class="alert alert-danger">
    <h5><i class="bi bi-exclamation-triangle"></i> You have <?php echo e($overdueLoans->count()); ?> overdue book(s)</h5>
    <p class="mb-0">Please return them as soon as possible to avoid additional fines.</p>
</div>
<?php endif; ?>

<?php if($unpaidFines->count() > 0): ?>
<div class="alert alert-warning">
    <h5><i class="bi bi-cash"></i> You have unpaid fines totaling $<?php echo e(number_format($unpaidFines->sum('amount'), 2)); ?></h5>
    <p class="mb-0">Please pay your fines at the library desk to continue borrowing books.</p>
</div>
<?php endif; ?>

<div class="row">
    <!-- Current Loans -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bookmark"></i> Current Loans</span>
                <a href="<?php echo e(route('member.transactions.current')); ?>" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if($currentLoans->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Author</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $currentLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(Str::limit($loan->book->title, 30)); ?></td>
                                    <td><?php echo e($loan->book->author); ?></td>
                                    <td><?php echo e($loan->issue_date->format('M d, Y')); ?></td>
                                    <td><?php echo e($loan->due_date->format('M d, Y')); ?></td>
                                    <td>
                                        <?php if($loan->isOverdue()): ?>
                                            <span class="badge badge-overdue">
                                                Overdue (<?php echo e($loan->getOverdueDays()); ?> days)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                Due in <?php echo e($loan->due_date->diffInDays(now())); ?> days
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-book" style="font-size: 4rem; color: #ddd;"></i>
                        <p class="text-muted mt-3">You don't have any active loans</p>
                        <a href="<?php echo e(route('member.books.index')); ?>" class="btn btn-primary">
                            <i class="bi bi-search"></i> Browse Books
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Quick Links
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo e(route('member.books.index')); ?>" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Search Books
                    </a>
                    <a href="<?php echo e(route('member.transactions.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history"></i> Borrowing History
                    </a>
                    <a href="<?php echo e(route('member.profile.show')); ?>" class="btn btn-outline-info">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Member Info -->
        <div class="card mt-3">
            <div class="card-header">
                <i class="bi bi-info-circle"></i> Member Information
            </div>
            <div class="card-body">
                <p><strong>Member ID:</strong><br><?php echo e(auth()->user()->member->member_id); ?></p>
                <p><strong>Member Since:</strong><br><?php echo e(auth()->user()->member->membership_date->format('M d, Y')); ?></p>
                <p><strong>Status:</strong><br>
                    <span class="badge bg-success"><?php echo e(ucfirst(auth()->user()->member->status)); ?></span>
                </p>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> You can borrow up to 5 books at a time
                </small>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/dashboard.blade.php ENDPATH**/ ?>