<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $categorias = Categoria::where('nome', 'like', "%{$busca}%")
            ->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
{
    $dados = $request->all();

    if ($request->hasFile('imagem')) {
        $dados['imagem'] = $request->file('imagem')
            ->store('categorias', 'public');
    }

    Categoria::create($dados);

    return redirect()->route('categorias.index')
        ->with('success', 'Categoria cadastrada com sucesso!');
}

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
{
    $dados = $request->all();

    if ($request->hasFile('imagem')) {

        if ($categoria->imagem) {
            Storage::disk('public')->delete($categoria->imagem);
        }

        $dados['imagem'] = $request->file('imagem')
            ->store('categorias', 'public');
    }

    $categoria->update($dados);

    return redirect()->route('categorias.index')
        ->with('success', 'Categoria atualizada com sucesso!');
}

public function destroy(Categoria $categoria)
{
    if ($categoria->imagem) {
        Storage::disk('public')->delete($categoria->imagem);
    }

    $categoria->delete();

    return redirect()->route('categorias.index')
        ->with('success', 'Categoria excluída com sucesso!');
}

public function pdf()
{
    $categorias = Categoria::all();

    $pdf = PDF::loadView('categorias.pdf', compact('categorias'));

    return $pdf->download('categorias.pdf');
}
}