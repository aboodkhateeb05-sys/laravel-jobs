<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogCommentRequest;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Comment::paginate(10);

        return view('blog.show', ['comments' =>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('comment.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogCommentRequest $request)
    {
        $comment = new Comment();
        $comment->content = $request->input('content');
        $comment->auther = $request->input('auther');
        $comment->post_id = $request->input('post_id');

        $comment->save();

        return redirect()->back()->with('success' , "comment created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $comment = Comment::find($id);

        return view('comment.show' , ['comment' => $comment]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $comment = Comment::find($id);
        return view('comment.edit' , ['comment' => $comment]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogCommentRequest $request, int $id)
    {
        $comment = Comment::findOrFail($id) ;
        $comment->content = $request->input('content');
        $comment->auther = $request->input('auther');
        $comment->post_id = $request->input('post_id');

        $comment->save();

        return redirect('/blog/'. $comment->post_id)->with('success' , "comment updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->back()->with('success' , "comment deleted successfully");

    }
}
