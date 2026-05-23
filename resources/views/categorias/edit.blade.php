@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        ✏️ Editar Categoria
    </h1>

    <form action="{{ route('categorias.update', $categoria->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Nome
            </label>

            <input type="text"
                   name="nome"
                   value="{{ $categoria->nome }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Descrição
            </label>

            <input type="text"
                   name="descricao"
                   value="{{ $categoria->descricao }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Status
            </label>

            <select name="status"
                    class="w-full border rounded-lg p-3">

                <option value="Ativo"
                    {{ $categoria->status == 'Ativo' ? 'selected' : '' }}>

                    Ativo

                </option>

                <option value="Inativo"
                    {{ $categoria->status == 'Inativo' ? 'selected' : '' }}>

                    Inativo

                </option>

            </select>

        </div>

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Imagem Atual
            </label>

            @if($categoria->imagem)

                <img src="{{ asset('storage/' . $categoria->imagem) }}"
                     width="120"
                     class="rounded-lg shadow mb-4">

            @endif

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Nova Imagem
            </label>

            <input type="file"
                   name="imagem"
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600">

            Atualizar Categoria

        </button>

    </form>

</div>

@endsection