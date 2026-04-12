<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
Route::get('/', function () {
    return view('welcome');
});
// Route::get('/login', function () {
//     return view('login');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// });

// Route::view('/login', 'login');
// Route::view('/dashboard', 'dashboard');

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\UserController;

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);
// Route::get('/login2', [AuthController::class, 'login']);

// Route::get('/dashboard', function () {
//     if (!session()->has('email')) {
//         return redirect('/login');
//     }
//     return view('daftar_pengguna');
// });

Route::get('/dashboard', function () {
    $pengguna = DB::table('pengguna')
    ->orderBy('id', 'asc') ->get();
    return view('daftar_pengguna', compact('pengguna'));
});
Route::get('/pengguna', [UserController::class, 'pengguna']);

Route::get('/logout', [AuthController::class, 'logout']);

