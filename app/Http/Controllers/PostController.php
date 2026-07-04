<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogPostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Post::latest()->cursorPaginate(5);

        return view('post.index', ['posts' =>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogPostRequest $request)
    {
        $post = new Post();
        $post->title= $request->input('title');
        $post->auther= $request->input('auther');
        $post->published= $request->has('published');
        $post->body =$request->input('body');

        $post->save();

        return redirect('/blog' )->with('success' , "post created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $post = Post::findOrFail($id);
        $comments= $post->comments;

        return view('post.show' , ['post' => $post , 'comments' => $comments]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $post= Post::find($id);
        return view('post.edit' , ["post"=>$post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogPostRequest $request, int $id)
    {
        $post= Post::findOrFail($id);

        $post = new Post();
        $post->title= $request->input('title');
        $post->auther= $request->input('auther');
        $post->published= $request->has('published');
        $post->body =$request->input('body');

        $post->save();

        return redirect('/blog' )->with('success' , "post updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $post= Post::findOrFail($id);
        $post->delete();

        return redirect('/blog' )->with('success' , "post deleted successfully");
    }
}
