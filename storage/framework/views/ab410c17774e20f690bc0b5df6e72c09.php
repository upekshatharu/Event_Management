<form action="<?php echo e(route('events.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="text" name="name" placeholder="Name">
    <input type="date" name="date">
    <input type="text" name="location" placeholder="Location">
    <button type="submit">Save</button>
</form><?php /**PATH C:\Users\Admin\event-management\resources\views/events/create.blade.php ENDPATH**/ ?>