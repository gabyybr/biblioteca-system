@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        📚 Cadastrar Livro
    </h1>

    <form action="{{ route('livros.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Título
            </label>

            <input type="text"
                   name="titulo"
                   class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Autor
            </label>

            <input type="text"
                   name="autor"
                   class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Editora
            </label>

            <input type="text"
                   name="editora"
                   class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">
                Ano
            </label>

            <input type="number"
                   name="ano"
                   class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Categoria
            </label>

            <select name="categoria_id"
                    class="w-full border rounded-lg p-3">

                @foreach($categorias as $categoria)

                    <option value="{{ $categoria->id }}">
                        {{ $categoria->nome }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Imagem da Capa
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
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-blue-900 text-white px-6 py-3 rounded-lg hover:bg-blue-700">

            Salvar Livro

        </button>

    </form>

</div>

@endsection