<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    function index(){
        $data = Tag::all();

        return view('tag.index', ['tags' =>$data]);
    }

    function create(){
        tag::create([
            'title' => 'html',
        ]);

        return redirect('/tag');
    }

    function testManyToMany(){
        $post1 = Post::find(1);

        $post1->tags()->attach([1,2]);

        return response()->json(([
            'post1' => $post1->tags
        ]));
    }

}
