  <!--Create modal --> 
     <div class="modal fade" id="create_post_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Create Post</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data" id="add_post_form">
                    <?php echo csrf_field(); ?>
                   <div class="alert alert-danger print-error-msg" style="display:none">
                        <ul></ul>
                    </div>
                    
                <div class="mb-3">
                    <label>Post Title</label>
                        <input type="text" name="title" class="form-control" />
                </div>
                
                <div class="mb-3">
                    <label>Status</label>
                      <select class="form-control" name="status">
                        <option value="draft">draft</option>
                        <option value="publish">publish</option>
                      </select>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea  name="description" class="form-control">
                    </textarea>
                </div>
                <div class="mb-3 text-center">
                    <button class="btn btn-success btn-submit" type="submit" ><i class="fa fa-save"></i> Save Post</button>
                </div>
             </form>
            </div>
            
            </div>
        </div>
    </div>
     <!-- End --><?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/posts/create.blade.php ENDPATH**/ ?>