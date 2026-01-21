

<?php $__env->startSection('title', 'Book Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Requests</h2>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?php echo e(session('error')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pending Requests</h5>
    </div>
    <div class="card-body">
        <?php if($requests->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Requested On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>#<?php echo e($request->id); ?></td>
                        <td>
                            <a href="<?php echo e(route('admin.members.show', $request->member)); ?>">
                                <?php echo e($request->member->user->name); ?>

                            </a>
                            <br>
                            <small class="text-muted"><?php echo e($request->member->member_id); ?></small>
                        </td>
                        <td>
                            <strong><?php echo e($request->book->title); ?></strong>
                            <br>
                            <small class="text-muted">by <?php echo e($request->book->author); ?></small>
                            <br>
                            <small>
                                <span class="badge bg-<?php echo e($request->book->available_quantity > 0 ? 'success' : 'danger'); ?>">
                                    <?php echo e($request->book->available_quantity); ?> / <?php echo e($request->book->total_quantity); ?> Available
                                </span>
                            </small>
                        </td>
                        <td>
                            <?php echo e($request->created_at->format('M d, Y')); ?>

                            <br>
                            <small class="text-muted"><?php echo e($request->created_at->diffForHumans()); ?></small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <form action="<?php echo e(route('admin.book-requests.process', $request)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" 
                                            class="btn btn-sm btn-success" 
                                            onclick="return confirm('Approve this request and issue the book to <?php echo e($request->member->user->name); ?>?')"
                                            <?php echo e(!$request->book->isAvailable() || !$request->member->canBorrow() ? 'disabled' : ''); ?>>
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                </form>
                                
                                <form action="<?php echo e(route('admin.book-requests.process', $request)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="action" value="deny">
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Deny this book request?')">
                                        <i class="bi bi-x-circle"></i> Deny
                                    </button>
                                </form>
                            </div>
                            
                            <?php if(!$request->book->isAvailable()): ?>
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle"></i> Book not available
                                </div>
                            <?php endif; ?>
                            
                            <?php if(!$request->member->canBorrow()): ?>
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle"></i> Member cannot borrow
                                    <?php if($request->member->status !== 'active'): ?>
                                        (Status: <?php echo e($request->member->status); ?>)
                                    <?php elseif($request->member->unpaidFines()->exists()): ?>
                                        (Has unpaid fines)
                                    <?php elseif($request->member->overdueLoans()->exists()): ?>
                                        (Has overdue books)
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($requests->links()); ?>

        </div>
        <?php else: ?>
        <div class="text-center py-4">
            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
            <p class="text-muted mt-2">No pending book requests</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/book-requests/index.blade.php ENDPATH**/ ?>