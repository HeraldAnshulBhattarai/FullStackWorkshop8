

<?php $__env->startSection('content'); ?>
<form method="POST" action="index.php?page=store">
    <input name="name" placeholder="Name"><br><br>
    <input name="email" placeholder="Email"><br><br>
    <input name="course" placeholder="Course"><br><br>
    <button type="submit">Save</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/create.blade.php ENDPATH**/ ?>