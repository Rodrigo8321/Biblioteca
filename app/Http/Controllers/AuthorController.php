<?php

namespace App\Http\Controllers;

use App\Models\autor;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        return autor::all();
    }

    public function store(Request $request)
    {
        return autor::create($request->all());
    }

    public function show(autor $autor)
    {
        return $autor;
    }

    public function update(Request $request, autor $autor)
    {
        $autor->update($request->all());
        return $autor;
    }

    public function destroy(autor $autor)
    {
        $autor->delete();
        return response()->json(null, 204);
    }
}
