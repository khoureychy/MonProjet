<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;


 Route::get('/', function () {
   return view('user.home');
 });

Route::get('/home', [HomeController::class, 'redirect']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('contacts', ContactController::class);

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/contacts');
})->name('logout');


Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin/home', [HomeController::class, 'index'])->name('admin.home');
    Route::resource('contacts', ContactController::class);
});

// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

