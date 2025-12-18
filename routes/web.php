<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('easy', App\Http\Controllers\EasyController::class);
Route::get('/api/easy', [App\Http\Controllers\EasyController::class, 'getApi']);
