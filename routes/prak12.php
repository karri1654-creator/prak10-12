<?php

use App\Http\Controllers\Prak12\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about']);
Route::get('/catalog/{id}', [PageController::class, 'show'])->whereNumber('id');
Route::get('/hello/{name?}', [PageController::class, 'hello'])->name('hello');
Route::get('/posts/{post}/comments/{comment}', [PageController::class, 'comment']);
Route::get('/posts/{id}', [PageController::class, 'postShow'])->whereNumber('id')->name('posts.show');
