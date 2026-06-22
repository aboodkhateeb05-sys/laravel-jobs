<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index() {
        return view('job/welcome');
    }
    public function about() {
        return view('job/about');
    }
    public function contact() {
        return view('job/contact');
    }
}
