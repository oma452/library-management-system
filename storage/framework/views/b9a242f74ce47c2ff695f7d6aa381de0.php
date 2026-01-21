

<?php $__env->startSection('title', 'Books Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Books Management</h2>
    <a href="<?php echo e(route('admin.books.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Book
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?php echo e(route('admin.books.index')); ?>" method="GET">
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

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Total Qty</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php if($book->cover_image): ?>
                                    <img src="<?php echo e(asset('storage/'.$book->cover_image)); ?>" 
                                         alt="<?php echo e($book->title); ?>" 
                                         style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 70px; border-radius: 4px;">
                                        <i class="bi bi-book"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($book->isbn); ?></td>
                            <td><strong><?php echo e($book->title); ?></strong></td>
                            <td><?php echo e($book->author); ?></td>
                            <td><span class="badge bg-info"><?php echo e($book->category); ?></span></td>
                            <td><?php echo e($book->total_quantity); ?></td>
                            <td>
                                <?php if($book->available_quantity > 0): ?>
                                    <span class="badge bg-success"><?php echo e($book->available_quantity); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">0</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('admin.books.edit', $book)); ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('admin.books.destroy', $book)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">No books found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    <?php echo e($books->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Omar Shibl\Downloads\library_managment_system\resources\views/admin/books/index.blade.php ENDPATH**/ ?>