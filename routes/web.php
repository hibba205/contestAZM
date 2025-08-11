<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.signIn');
});
Route::get('/home', function () {
    return view('user.index');
});
Route::get('/about', function () {
    return view('user.about');
});
Route::get('/services', function () {
    return view('user.services');
});
Route::get('/projects', function () {
    return view('user.projects');
});
Route::get('/products', function () {
    return view('user.products');
});
Route::get('/contact', function () {
    return view('user.contact');
});
Route::get('/feedback', function () {
    return view('user.feedback');
});
// Route::get('/signIn', function () {
//     return view('user.signIn');
// });
Route::get('/admin/user', function () {
    return view('admin.user');
});

Route::get('/signIn', [AuthController::class, 'registerForm'])->name('login_register');
Route::post('/signIn', [AuthController::class, 'register'])->name('register');
Route::post('/sign_in', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/admin/user', [AuthController::class, 'index'])->name('users');
