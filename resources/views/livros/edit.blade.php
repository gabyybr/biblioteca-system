@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        ✏️ Editar Livro
    </h1>

    <form action="{{ route('livros.update', $livro->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Título
            </label>

            <input type="text"
                   name="titulo"
                   value="{{ $livro->titulo }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Autor
            </label>

            <input type="text"
                   name="autor"
                   value="{{ $livro->autor }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Editora
            </label>

            <input type="text"
                   name="editora"
                   value="{{ $livro->editora }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Ano
            </label>

            <input type="number"
                   name="ano"
                   value="{{ $livro->ano }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Categoria
            </label>

            <select name="categoria_id"
                    class="w-full border rounded-lg p-3">

                @foreach($categorias as $categoria)

                    <option value="{{ $categoria->id }}"
                        {{ $livro->categoria_id == $categoria->id ? 'selected' : '' }}>

                        {{ $categoria->nome }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Imagem Atual
            </label>

            @if($livro->imagem)

                <img src="{{ asset('storage/' . $livro->imagem) }}"
                     width="120"
                     class="rounded-lg shadow mb-4">

            @endif

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Nova Imagem
            </label>

            <input type="file"
                   name="imagem"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Quantidade
            </label>

            <input type="number"
                   name="quantidade"
                   value="{{ $livro->quantidade }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600">

            Atualizar Livro

        </button>

    </form>

</div>

@endsection