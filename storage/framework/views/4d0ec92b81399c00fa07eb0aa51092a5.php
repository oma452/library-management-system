

<?php $__env->startSection('title', $book->title); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Book Details</h2>
    <a href="<?php echo e(route('member.books.index')); ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Books
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <?php if($book->cover_image): ?>
            <img src="<?php echo e(asset('storage/'.$book->cover_image)); ?>" class="img-fluid rounded shadow" alt="<?php echo e($book->title); ?>">
        <?php else: ?>
            <div class="card bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 400px;">
                <i class="bi bi-book" style="font-size: 6rem;"></i>
            </div>
        <?php endif; ?>

        <div class="card mt-3">
            <div class="card-body text-center">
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

                <?php
                    $member = auth()->user()->member;
                    $hasPendingRequest = \App\Models\BookRequest::where('member_id', $member->id)
                        ->where('book_id', $book->id)
                        ->where('status', 'pending')
                        ->exists();
                ?>

                <?php if($hasPendingRequest): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-clock"></i> You have a pending request for this book. Please wait for admin approval.
                    </div>
                <?php elseif($book->isAvailable()): ?>
                    <h4 class="text-success mb-3">
                        <i class="bi bi-check-circle-fill"></i> Available
                    </h4>
                    <p class="mb-2">
                        <strong><?php echo e($book->available_quantity); ?></strong> of <strong><?php echo e($book->total_quantity); ?></strong> copies available
                    </p>
                    <form action="<?php echo e(route('member.book-requests.store')); ?>" method="POST" onsubmit="return confirm('Are you sure you want to request this book?');" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="book_id" value="<?php echo e($book->id); ?>">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-hand-index"></i> Request This Book
                        </button>
                    </form>
                    <p class="text-muted mt-2 small">Your request will be reviewed by an administrator</p>
                <?php else: ?>
                    <h4 class="text-danger mb-3">
                        <i class="bi bi-x-circle-fill"></i> Not Available
                    </h4>
                    <p class="text-muted">All copies are currently borrowed</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><?php echo e($book->title); ?></h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Author:</th>
                        <td><?php echo e($book->author); ?></td>
                    </tr>
                    <tr>
                        <th>ISBN:</th>
                        <td><?php echo e($book->isbn); ?></td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td><span class="badge bg-info"><?php echo e($book->category); ?></span></td>
                    </tr>
                    <?php if($book->publisher): ?>
                    <tr>
                        <th>Publisher:</th>
                        <td><?php echo e($book->publisher); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if($book->publication_year): ?>
                    <tr>
                        <th>Publication Year:</th>
                        <td><?php echo e($book->publication_year); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th>Total Copies:</th>
                        <td><?php echo e($book->total_quantity); ?></td>
                    </tr>
                    <tr>
                        <th>Available Copies:</th>
                        <td>
                            <?php if($book->available_quantity > 0): ?>
                                <span class="badge bg-success"><?php echo e($book->available_quantity); ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">0</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Borrowing Information</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h3 class="text-primary"><?php echo e(config('library.loan_period_days')); ?></h3>
                        <p class="text-muted mb-0">Days Loan Period</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-warning">$<?php echo e(config('library.fine_per_day')); ?></h3>
                        <p class="text-muted mb-0">Fine Per Day (Overdue)</p>
                    </div>
                    <div class="col-md-4">
                        <h3 class="text-info"><?php echo e(config('library.max_books_per_member')); ?></h3>
                        <p class="text-muted mb-0">Max Books Per Member</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/books/show.blade.php ENDPATH**/ ?>