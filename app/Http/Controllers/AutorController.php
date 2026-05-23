<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autors = Autor::all();

        return view('autors.index', compact('autors'));
    }

    public function create()
    {
        return view('autors.create');
    }

    public function store(Request $request)
    {
        Autor::create($request->all());

        return redirect()->route('autors.index')
            ->with('success', 'Autor cadastrado!');
    }

    public function edit(Autor $autor)
    {
        return view('autors.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor)
    {
        $autor->update($request->all());

        return redirect()->route('autors.index')
            ->with('success', 'Autor atualizado!');
    }

    public function destroy(Autor $autor)
    {
        $autor->delete();

        return redirect()->route('autors.index')
            ->with('success', 'Autor removido!');
    }
}