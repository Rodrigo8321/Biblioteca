<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::resource('autors', AuthorController::class);
Route::resource('livros', BookController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/db-test', function () {
    return response()->json(['db' => config('database.default')]);
});
