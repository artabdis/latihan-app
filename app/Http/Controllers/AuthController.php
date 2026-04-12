<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
class AuthController extends Controller {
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
    session()->flush();
    return redirect('/login');
    }

    // public function pengguna()
    // {
    //     $pengguna = DB::table('pengguna')->get();

    //     return view('daftar_pengguna', compact('pengguna'));
    // }

}
