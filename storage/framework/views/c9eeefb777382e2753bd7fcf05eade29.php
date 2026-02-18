<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 AJAX CRUD Operation: Step-by-Step Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <h5 class="card-header bg-primary text-white">Laravel 12 AJAX CRUD Operation: Step-by-Step Guide - ItStuffSolutiotions</h5>
          
            <div class="card-body ">
                <button class="btn btn-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#create_post_modal"><i class='fa-regular fa-plus'></i> Create Post
                </button>
                <div class="alert alert-success print-success-msg" style="display:none">
                    </div>
                <div class="table_data">
                  <?php echo $__env->make('posts.pagination', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
               </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('posts.create', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('posts.edit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('posts.show', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  
  <script type="text/javascript">
    $(document).ready(function(){

    $(document).on('click', '.pagination a', function(event){
        event.preventDefault(); 
        var page = $(this).attr('href').split('page=')[1];
        get_data(page);
    });

        /* ------------------------------------------
    --------------------------------------------
      Fetch Posts page wise function
    --------------------------------------------
    --------------------------------------------*/
    function get_data(page)
    {
        $.ajax({
            url:"<?php echo e(route('posts.index')); ?>?page="+page,
            success:function(data)
            {
                $('.table_data').html(data);
            }
       });
    }    
    });

        /* ------------------------------------------
    --------------------------------------------
      Fetch All Posts  function
    --------------------------------------------
    --------------------------------------------*/

    function fetch_all_data()
    {
        $.ajax({
            url:"<?php echo e(route('posts.index')); ?>",
            success:function(data)
            {
                $('.table_data').html(data);
            }
       });
    }


    /* ------------------------------------------
    --------------------------------------------
      Add Form function
    --------------------------------------------
    --------------------------------------------*/
    
    $('#add_post_form').submit(function(e) {
        e.preventDefault();

        var url = "/posts";
        let formData = new FormData(this);
    
            $.ajax({
                type:'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    alert("Post created Successfully!");
                    $('#create_post_modal').modal('hide'); 
                    $('#add_post_form').trigger("reset");     
                    fetch_all_data(); 
                },
                error: function(response){
                     if (response.status === 422) {

                        $('#add_post_form').find(".print-error-msg").find("ul").html('');
                        $('#add_post_form').find(".print-error-msg").show();

                        $.each( response.responseJSON.errors, function( key, value ) {
                            $('#add_post_form').find(".print-error-msg").find("ul").append('<li>'+value+'</li>');
                        });

                    }
                    else {
                    alert('Something went wrong. Please try again.');
                    console.error(response.responseJSON);
                }
                }
           });
    });


     /*------------------------------------------
    --------------------------------------------
      Edit  function
    --------------------------------------------
    --------------------------------------------*/
        function editPost(id){

            var url = "/posts/"+id;    
            $.get(url, function(data) {
                $('#edit_post_modal').modal('show');                                  
                $('#edit_post_modal .id').val(data.id);     
                $('#edit_post_modal .title').val(data.title);     
                $('#edit_post_modal .status').val(data.status);        
                $('#edit_post_modal .description').text(data.description); 
            });
       }
    
           /* ------------------------------------------
    --------------------------------------------
      Update  function
    --------------------------------------------
    --------------------------------------------*/

        $('#edit_form').submit(function(e) {
        e.preventDefault();

        var url = "/posts/"+$('.id').val();
        let formData = new FormData(this);
    
            $.ajax({
                type:'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    alert('Post Updated Successfully');                            
                    $('#edit_post_modal').modal('hide'); 
                    $('#edit_form').trigger("reset");     
                    fetch_all_data(); 
                },
                error: function(response){
                    if (response.status === 422) {

                        $('#edit_form').find(".print-error-msg").find("ul").html('');
                        $('#edit_form').find(".print-error-msg").show();

                        $.each( response.responseJSON.errors, function( key, value ) {
                            $('#edit_form').find(".print-error-msg").find("ul").append('<li>'+value+'</li>');
                        });
                  }
                  else {
                    alert('Something went wrong. Please try again.');
                    console.error(response.responseJSON);
                }
                }
           });
    });

        /* ------------------------------------------
    --------------------------------------------
      Show  function
    --------------------------------------------
    --------------------------------------------*/
    function showPost(id){
        
        var url = "/posts/"+id;    
        $.get(url, function(data) {
            $('#show_modal').modal('show');                                  
            $('#show_modal .title').text(data.title);     
            $('#show_modal .status').text(data.status);        
            $('#show_modal .description').text(data.description);                
        });
    }
  /*------------------------------------------
    --------------------------------------------
      delete  function
    --------------------------------------------
    --------------------------------------------*/
       function deletePost(id){
        
        confirm("Are You sure want to delete?");
    
            $.ajax({
            type: "DELETE",
            url: "posts/"+id,
            data: { _token: "<?php echo e(csrf_token()); ?>" },
            success: function (data) {
                fetch_all_data();
            },
            error: function (data) {
                console.error(data);
            }
        });
    }
       
</script>
   
</body>

</html>
<?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/posts/list.blade.php ENDPATH**/ ?>