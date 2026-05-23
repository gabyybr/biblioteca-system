@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        🏷️ Nova Categoria
    </h1>

    <form action="{{ route('categorias.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Nome
            </label>

            <input type="text"
                   name="nome"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Descrição
            </label>

            <input type="text"
                   name="descricao"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Status
            </label>

            <select name="status"
                    class="w-full border rounded-lg p-3">

                <option value="Ativo">
                    Ativo
                </option>

                <option value="Inativo">
                    Inativo
                </option>

            </select>

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Imagem da Categoria
            </label>

            <input type="file"
                   name="imagem"
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-blue-900 text-white px-6 py-3 rounded-lg hover:bg-blue-700">

            Salvar Categoria

        </button>

    </form>

</div>

@endsection