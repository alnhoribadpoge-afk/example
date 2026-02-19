

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card" style="text-align: center;">
        <h2>Welcome to Student Management System</h2>
        <p style="margin: 20px 0; font-size: 16px;">
            A simple yet powerful system to manage student information.
        </p>
        <p style="margin: 20px 0;">
            <a href="<?php echo e(route('students.index')); ?>" class="btn btn-primary" style="padding: 15px 30px; font-size: 16px;">View All Students</a>
            <a href="<?php echo e(route('students.create')); ?>" class="btn btn-success" style="padding: 15px 30px; font-size: 16px;">Add New Student</a>
        </p>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h3>Features</h3>
        <ul style="list-style-position: inside; line-height: 1.8;">
            <li>✓ View all students with pagination</li>
            <li>✓ Add new student records</li>
            <li>✓ Edit existing student information</li>
            <li>✓ Delete student records</li>
            <li>✓ Search students by name or email</li>
            <li>✓ Store complete student details (name, email, phone, DOB, address)</li>
        </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\1\Desktop\Laravel\resources\views\welcome.blade.php ENDPATH**/ ?>