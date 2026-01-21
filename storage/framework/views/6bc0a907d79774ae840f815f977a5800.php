

<?php $__env->startSection('sidebar'); ?>
<nav class="col-md-3 col-lg-2 d-md-block sidebar">
    <div class="position-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.books.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.books.index')); ?>">
                    <i class="bi bi-book"></i> Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.members.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.members.index')); ?>">
                    <i class="bi bi-people"></i> Members
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.transactions.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.transactions.index')); ?>">
                    <i class="bi bi-arrow-left-right"></i> Transactions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.book-requests.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.book-requests.index')); ?>">
                    <i class="bi bi-hand-index"></i> Book Requests
                    <?php
                        $pendingCount = \App\Models\BookRequest::pending()->count();
                    ?>
                    <?php if($pendingCount > 0): ?>
                        <span class="badge bg-warning text-dark"><?php echo e($pendingCount); ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.transactions.overdue') ? 'active' : ''); ?>" href="<?php echo e(route('admin.transactions.overdue')); ?>">
                    <i class="bi bi-exclamation-triangle"></i> Overdue Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('admin.fines.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.fines.index')); ?>">
                    <i class="bi bi-cash"></i> Fines
                </a>
            </li>
        </ul>
    </div>
</nav>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/layouts/admin.blade.php ENDPATH**/ ?>