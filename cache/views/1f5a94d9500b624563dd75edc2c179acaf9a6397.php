

<?php $__env->startSection('content'); ?>
<form method="POST" action="index.php?page=update&id=<?php echo e($student['id']); ?>">
    <input name="name" value="<?php echo e($student['name']); ?>"><br><br>
    <input name="email" value="<?php echo e($student['email']); ?>"><br><br>
    <input name="course" value="<?php echo e($student['course']); ?>"><br><br>
    <button type="submit">Update</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/edit.blade.php ENDPATH**/ ?>