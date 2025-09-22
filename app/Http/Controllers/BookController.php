<?php

namespace App\Http\Controllers;

use App\Models\livros;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return livros::all();
    }

    public function store(Request $request)
    {
        return livros::create($request->all());
    }

    public function show(livros $livro)
    {
        return $livro;
    }

    public function update(Request $request, livros $livro)
    {
        $livro->update($request->all());
        return $livro;
    }

    public function destroy(livros $livro)
    {
        $livro->delete();
        return response()->json(null, 204);
    }
}