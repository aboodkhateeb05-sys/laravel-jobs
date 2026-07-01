<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    function index(){
        $data = Comment::all();

        return view('comment.index', ['comments' =>$data]);
    }

    function show($id){
        $comment = Comment::find($id);

        return view('comment.show' , ['comment' => $comment]);
    }

    function create(){
        Comment::factory(100)->create();

        return redirect('/comments');
    }
}
