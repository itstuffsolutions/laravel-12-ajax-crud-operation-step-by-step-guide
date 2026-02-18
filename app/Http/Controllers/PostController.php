<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = Post::latest()->paginate(5);

        if($request->ajax())
        {
            return view('posts.pagination', compact('posts'))->render();
        }
        
        return view('posts.list',compact('posts'));
    }
   

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'status' =>'required'
        ]);
           
        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'slug' =>Str::slug($request->title),
            'status' =>$request->status
        ]);
      
        return response()->json(['success' => 'Post created successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return response()->json($post);
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
         $request->validate([
            'title' => 'required',
            'description' => 'required',
            'status' =>'required'
        ]);

        $post->update($request->all());

        return response()->json($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        
        return response()->json(['success'=>'Post deleted successfully.']);
    }
}
