

<?php $__env->startSection('title', 'All Students'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h2>All Students</h2>

        <div class="search-box">
            <form method="GET" action="<?php echo e(route('students.index')); ?>" style="display: flex; gap: 10px; width: 100%;">
                <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo e($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if($search): ?>
                    <a href="<?php echo e(route('students.index')); ?>" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if($students->count() > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Date of Birth</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($student->id); ?></td>
                            <td><?php echo e($student->name); ?></td>
                            <td><?php echo e($student->email); ?></td>
                            <td><?php echo e($student->phone ?? 'N/A'); ?></td>
                            <td><?php echo e($student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : 'N/A'); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="<?php echo e(route('students.show', $student)); ?>" class="btn btn-primary">View</a>
                                    <a href="<?php echo e(route('students.edit', $student)); ?>" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="<?php echo e(route('students.destroy', $student)); ?>" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <div class="pagination">
                <?php echo e($students->links('pagination::bootstrap-4')); ?>

            </div>
        <?php else: ?>
            <p>No students found. <a href="<?php echo e(route('students.create')); ?>">Add your first student</a></p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\1\Desktop\Laravel\resources\views/students/index.blade.php ENDPATH**/ ?>