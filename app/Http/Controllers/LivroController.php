<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LivroController extends Controller
{
    public function index()
    {
        $livros = Livro::all();
        return view('livros.index', compact('livros'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('livros.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $request->all();

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $request->file('imagem')
                ->store('livros', 'public');
        }

        Livro::create($dados);

        return redirect()->route('livros.index')
            ->with('success', 'Livro cadastrado com sucesso!');
    }

    public function show(Livro $livro)
    {
        //
    }

    public function edit(Livro $livro)
    {
        $categorias = Categoria::all();
        return view('livros.edit', compact('livro', 'categorias'));
    }

    public function update(Request $request, Livro $livro)
    {
        $dados = $request->all();

        if ($request->hasFile('imagem')) {
            if ($livro->imagem) {
                Storage::disk('public')->delete($livro->imagem);
            }

            $dados['imagem'] = $request->file('imagem')
                ->store('livros', 'public');
        }

        $livro->update($dados);

        return redirect()->route('livros.index')
            ->with('success', 'Livro atualizado com sucesso!');
    }

    public function destroy(Livro $livro)
    {
        if ($livro->imagem) {
            Storage::disk('public')->delete($livro->imagem);
        }

        $livro->delete();

        return redirect()->route('livros.index')
            ->with('success', 'Livro removido com sucesso!');
    }

    public function graficos()
    {
        $livros = Livro::all();
        return view('graficos.index', compact('livros'));
    }
}