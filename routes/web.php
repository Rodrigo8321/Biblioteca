<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);

Route::get('/', function () {
    return view('authors.index', [
        'authors' => \App\Models\Author::all(),
        'books' => \App\Models\Book::all()
    ]);
});

Route::get('/db-test', function () {
    return response()->json(['db' => config('database.default')]);
});
