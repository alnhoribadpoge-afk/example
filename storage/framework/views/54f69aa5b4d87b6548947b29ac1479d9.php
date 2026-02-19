

<?php $__env->startSection('title', $student->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h2><?php echo e($student->name); ?></h2>

        <div class="detail-view">
            <div class="detail-item">
                <span class="detail-label">ID:</span>
                <span><?php echo e($student->id); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Name:</span>
                <span><?php echo e($student->name); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email:</span>
                <span>
                    <a href="mailto:<?php echo e($student->email); ?>"><?php echo e($student->email); ?></a>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Phone:</span>
                <span><?php echo e($student->phone ?? 'N/A'); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Date of Birth:</span>
                <span><?php echo e($student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'N/A'); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Address:</span>
                <span><?php echo e($student->address ?? 'N/A'); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Created:</span>
                <span><?php echo e($student->created_at->format('M d, Y h:i A')); ?></span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Updated:</span>
                <span><?php echo e($student->updated_at->format('M d, Y h:i A')); ?></span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <a href="<?php echo e(route('students.edit', $student)); ?>" class="btn btn-primary">Edit</a>
            <form method="POST" action="<?php echo e(route('students.destroy', $student)); ?>" style="display: inline;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
            </form>
            <a href="<?php echo e(route('students.index')); ?>" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\1\Desktop\Laravel\resources\views\students\show.blade.php ENDPATH**/ ?>