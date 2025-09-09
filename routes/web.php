<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/prijava', [AuthController::class, 'index']);
Route::post('/obrada', [AuthController::class, 'obrada']);

Route::resource('books', BookController::class);