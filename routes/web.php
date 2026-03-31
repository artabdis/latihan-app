<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/login2', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    if (!session()->has('email')) {
        return redirect('/login');
    }
    return view('dashboard');
});

Route::get('/logout', [AuthController::class, 'logout']);
