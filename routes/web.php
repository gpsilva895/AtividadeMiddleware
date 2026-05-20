<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/logout', function () {
    session()->flush();
    return redirect('/');
})->name('logout');

Route::get('/cadastro', function () {
    return view('cadastro');
})->name('cadastro');

Route::get('/middleware', function () {
    return view('middleware');
})->middleware('business.hours')->name('middleware');

Route::get('/blocked', function () {
    return view('blocked');
});

Route::post('/welcome', [UserController::class, 'store'])->name('welcome.store');
Route::post('/login', [UserController::class, 'login'])->name('login.store');
Route::post('/cadastro', [UserController::class, 'store'])->name('cadastro.store');
Route::post('/middleware', [UserController::class, 'store'])->name('middleware.store');
Route::post('/postar', function (Illuminate\Http\Request $request) {
    $posts = session('posts', []);

    $posts[] = $request->texto;

    session(['posts' => $posts]);

    return redirect('/');
})->name('postar');