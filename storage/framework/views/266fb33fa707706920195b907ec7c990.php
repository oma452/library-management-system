

<?php $__env->startSection('sidebar'); ?>
<nav class="col-md-3 col-lg-2 d-md-block sidebar">
    <div class="position-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('member.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('member.dashboard')); ?>">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('member.books.*') ? 'active' : ''); ?>" href="<?php echo e(route('member.books.index')); ?>">
                    <i class="bi bi-search"></i> Search Books
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('member.transactions.current') ? 'active' : ''); ?>" href="<?php echo e(route('member.transactions.current')); ?>">
                    <i class="bi bi-bookmark"></i> Current Loans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('member.transactions.index') ? 'active' : ''); ?>" href="<?php echo e(route('member.transactions.index')); ?>">
                    <i class="bi bi-clock-history"></i> Borrowing History
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->routeIs('member.profile.*') ? 'active' : ''); ?>" href="<?php echo e(route('member.profile.show')); ?>">
                    <i class="bi bi-person"></i> My Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/layouts/member.blade.php ENDPATH**/ ?>