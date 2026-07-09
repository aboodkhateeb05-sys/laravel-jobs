<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showSignupForm(){
        return view('auth.signup');
    }

    public function signup(SignupRequest $request){
        $user = new User();
        $user->email = $request->input('email');
        $user->password = $request->input('password');
        $user->name = $request->input('name');
        $user->user_id = auth()->id;

        $user->save();

        auth()->login($user);

        return redirect('/blog');
    }

    public function showLoginForm(){
        return view('auth.login');
    }

    public function login(LoginRequest $request){
        $creadentals = $request->only('email' , 'password');

        if(auth()->attempt($creadentals)){
            $request->session()->regenerate();

            return redirect('/');
        }
    }

    public function logout(){
        auth()->logout();

        return redirect('/');
    }
}
