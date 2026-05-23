<?php

namespace App\Http\Controllers;

use App\Models\Livro;

class GraficoController extends Controller
{
    public function index()
    {
        $livros = Livro::all();

        return view('graficos.index', compact('livros'));
    }
}