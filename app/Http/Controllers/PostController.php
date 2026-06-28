<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Redirect;

class PostController extends Controller
{
    function index(){
        $data = Post::all();

        return view('post.index', ['posts' =>$data]);
    }

    function show($id){
        $post = Post::find($id);

        return view('post.show' , ['post' => $post]);
    }

    function create(){
        Post::create([
            'title' => 'my find post',
            'body' => 'this is my find content',
            'auther' => 'abood',
            'published'=> true
        ]);

        return redirect('/blog');
    }
}
