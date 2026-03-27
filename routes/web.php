<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/' ,[UserController::class ,'show'])->named('home');
// Route::get('/user/{id}' ,[UserController::class ,'showUser'])->name('user');
// Route::get('/about' ,[UserController::class ,'showAbout'])->name('about');

Route::controller(UserController::class)->group(function () {
    Route::get('/', 'show')->named('home');
    Route::get('/user/{id}', 'showUser')->name('user');
    Route::get('/about', 'showAbout')->name('about');

});