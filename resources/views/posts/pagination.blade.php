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
        @forelse($posts as $key=> $post)
    <tr>
        <td>{{ $posts->firstItem() + $key }}</td>
        <td>{{ $post->title }}</td>
        <td>{{ $post->status }}</td>
        <td>{{ $post->slug }}</td> 
        <td>
            <button class="btn btn-primary btn-sm edit" onclick="editPost({{$post->id}})"><i class='fa-regular fa-pen-to-square'></i> Edit
            </button> | 
            <button class="btn btn-success btn-sm show" onclick="showPost({{$post->id}})"><i class="fa-regular fa-eye"></i>  Show
            </button> | 
            <button class="btn btn-danger btn-sm delete" onclick="deletePost({{$post->id}})"><i class="fa-solid fa-trash"></i> Delete
           </button> 
        </td> 
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">No Posts Found!!</td>
    </tr>
    @endforelse
</table>
    <!-- Pagination -->
{!! $posts->withQueryString()->links('pagination::bootstrap-5') !!}