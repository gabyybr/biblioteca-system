@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-blue-900">
            🏷️ Lista de Categorias
        </h1>

        <a href="{{ route('categorias.create') }}"
           class="bg-blue-900 text-white px-5 py-3 rounded-lg hover:bg-blue-700">

            + Nova Categoria

        </a>

    </div>

    <form method="GET"
          action="{{ route('categorias.index') }}"
          class="mb-6">

        <input type="text"
               name="busca"
               placeholder="Buscar categoria..."
               class="border rounded-lg p-3 w-full">

    </form>

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
            {{ session('success') }}
        </div>

    @endif

    <div class="overflow-x-auto">

        <table class="w-full border-collapse">

            <thead>

                <tr class="bg-blue-900 text-white">

                    <th class="p-3">ID</th>
                    <th class="p-3">Imagem</th>
                    <th class="p-3">Nome</th>
                    <th class="p-3">Descrição</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Ações</th>

                </tr>

            </thead>

            <tbody>

                @foreach($categorias as $categoria)

                <tr class="border-b hover:bg-gray-100">

                    <td class="p-3">
                        {{ $categoria->id }}
                    </td>

                    <td class="p-3">

                        @if($categoria->imagem)

                            <img src="{{ asset('storage/' . $categoria->imagem) }}"
                                 width="80"
                                 class="rounded shadow">

                        @endif

                    </td>

                    <td class="p-3">
                        {{ $categoria->nome }}
                    </td>

                    <td class="p-3">
                        {{ $categoria->descricao }}
                    </td>

                    <td class="p-3">
                        {{ $categoria->status }}
                    </td>

                    <td class="p-3 flex gap-2">

                        <a href="{{ route('categorias.edit', $categoria->id) }}"
                           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">

                            Editar

                        </a>

                        <form action="{{ route('categorias.destroy', $categoria->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">

                                Excluir

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection