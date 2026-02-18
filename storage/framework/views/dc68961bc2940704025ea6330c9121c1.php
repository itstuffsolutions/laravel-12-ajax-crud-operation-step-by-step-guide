  <table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Status</th>
            <th>Slug</th>
            <th>Action</th>
        </tr>
    </thead>
        <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
        <td><?php echo e($posts->firstItem() + $key); ?></td>
        <td><?php echo e($post->title); ?></td>
        <td><?php echo e($post->status); ?></td>
        <td><?php echo e($post->slug); ?></td> 
        <td>
            <button class="btn btn-primary btn-sm edit" onclick="editPost(<?php echo e($post->id); ?>)"><i class='fa-regular fa-pen-to-square'></i> Edit
            </button> | 
            <button class="btn btn-success btn-sm show" onclick="showPost(<?php echo e($post->id); ?>)"><i class="fa-regular fa-eye"></i>  Show
            </button> | 
            <button class="btn btn-danger btn-sm delete" onclick="deletePost(<?php echo e($post->id); ?>)"><i class="fa-solid fa-trash"></i> Delete
           </button> 
        </td> 
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="5" class="text-center">No Posts Found!!</td>
    </tr>
    <?php endif; ?>
</table>
    <!-- Pagination -->
<?php echo $posts->withQueryString()->links('pagination::bootstrap-5'); ?><?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/posts/pagination.blade.php ENDPATH**/ ?>