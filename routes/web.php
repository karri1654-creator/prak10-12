<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('prak11')->name('prak11.')->group(base_path('routes/prak11.php'));

