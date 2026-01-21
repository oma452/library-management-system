

<?php $__env->startSection('title', 'Browse Books'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Browse Books</h2>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('member.books.index')); ?>" method="GET">
            <div class="row g-3">
                <div class="col-md-10">
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Search by title, author, ISBN, or category..." 
                           value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if(request('search')): ?>
    <div class="alert alert-info">
        Showing results for: <strong><?php echo e(request('search')); ?></strong>
        <a href="<?php echo e(route('member.books.index')); ?>" class="float-end">Clear Search</a>
    </div>
<?php endif; ?>

<!-- Books Grid -->
<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100" style="cursor: pointer;" onclick="window.location='<?php echo e(route('member.books.show', $book)); ?>'">
                <?php if($book->cover_image): ?>
                    <img src="<?php echo e(asset('storage/'.$book->cover_image)); ?>" class="card-img-top" alt="<?php echo e($book->title); ?>" style="height: 250px; object-fit: cover;">
                <?php else: ?>
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                        <i class="bi bi-book" style="font-size: 4rem; color: white;"></i>
                    </div>
                <?php endif; ?>
                
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($book->title); ?></h5>
                    <p class="card-text">
                        <strong>Author:</strong> <?php echo e($book->author); ?><br>
                        <strong>Category:</strong> <span class="badge bg-info"><?php echo e($book->category); ?></span><br>
                        <strong>ISBN:</strong> <?php echo e($book->isbn); ?><br>
                        <strong>Publisher:</strong> <?php echo e($book->publisher); ?><br>
                        <strong>Year:</strong> <?php echo e($book->publication_year); ?>

                    </p>
                </div>
                
                <div class="card-footer">
                    <?php if($book->isAvailable()): ?>
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle"></i> Available (<?php echo e($book->available_quantity); ?>/<?php echo e($book->total_quantity); ?>)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger">
                            <i class="bi bi-x-circle"></i> Not Available
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle"></i> 
                <?php if(request('search')): ?>
                    No books found matching your search.
                <?php else: ?>
                    No books available in the library.
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    <?php echo e($books->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.member', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/member/books/index.blade.php ENDPATH**/ ?>