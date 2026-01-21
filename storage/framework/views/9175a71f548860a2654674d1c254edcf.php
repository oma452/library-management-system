

<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Profile</h2>
    <a href="<?php echo e(route('member.profile.edit')); ?>" class="btn btn-primary">
        <i class="bi bi-pencil"></i> Edit Profile
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Personal Information</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="30%">Member ID:</th>
                        <td><?php echo e($member->member_id); ?></td>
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
                        <td><?php echo e($member->phone ?: 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?php echo e($member->address ?: 'Not provided'); ?></td>
                    </tr>
                    <tr>
                        <th>Membership Date:</th>
                        <td><?php echo e($member->membership_date->format('M d, Y')); ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php if($member->status === 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Suspended</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Account Summary</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted">Current Loans</h6>
                    <h3 class="mb-0"><?php echo e($activeLoans); ?></h3>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Total Fines</h6>
                    <h3 class="mb-0 <?php echo e($member->total_fines > 0 ? 'text-danger' : 'text-success'); ?>">
                        $<?php echo e(number_format($member->total_fines, 2)); ?>

                    </h3>
                </div>
                <div>
                    <h6 class="text-muted">Overdue Books</h6>
                    <h3 class="mb-0 <?php echo e($overdueCount > 0 ? 'text-danger' : 'text-success'); ?>">
                        <?php echo e($overdueCount); ?>

                    </h3>
                </div>
            </div>
        </div>

        <?php if($member->total_fines >= config('library.max_fine_before_block')): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Account Blocked!</strong><br>
                Your fines exceed $<?php echo e(config('library.max_fine_before_block')); ?>. Please pay your fines to borrow books.
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/profile/show.blade.php ENDPATH**/ ?>