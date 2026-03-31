<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {

        $email = $request->email;
        $password = $request->password;


        if($email == "abdis@co.id" && $password == "123"){
        session()->put('email', $email);
        return redirect('/dashboard');
        }


        return back()->with('error', 'Email atau password salah');
    }

    public function logout()
    {
        return redirect('/login');
    }
}
