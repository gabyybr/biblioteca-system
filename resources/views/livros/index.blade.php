@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-blue-900">
            📚 Lista de Livros
        </h1>

        <a href="{{ route('livros.create') }}"
           class="bg-blue-900 text-white px-5 py-3 rounded-lg hover:bg-blue-700">

            + Novo Livro

        </a>

    </div>

    <form method="GET"
          action="{{ route('livros.index') }}"
          class="mb-6">

        <input type="text"
               name="busca"
               placeholder="Buscar livro..."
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
                    <th class="p-3">Título</th>
                    <th class="p-3">Autor</th>
                    <th class="p-3">Categoria</th>
                    <th class="p-3">Quantidade</th>
                    <th class="p-3">Ações</th>

                </tr>

            </thead>

            <tbody>

                @foreach($livros as $livro)

                <tr class="border-b hover:bg-gray-100">

                    <td class="p-3">
                        {{ $livro->id }}
                    </td>

                    <td class="p-3">

                        @if($livro->imagem)

                            <img src="{{ asset('storage/' . $livro->imagem) }}"
                                 width="80"
                                 class="rounded shadow">

                        @endif

                    </td>

                    <td class="p-3">
                        {{ $livro->titulo }}
                    </td>

                    <td class="p-3">
                        {{ $livro->autor }}
                    </td>

                    <td class="p-3">
                        {{ $livro->categoria->nome ?? 'Sem categoria' }}
                    </td>

                    <td class="p-3">
                        {{ $livro->quantidade }}
                    </td>

                    <td class="p-3 flex gap-2">

                        <a href="{{ route('livros.edit', $livro->id) }}"
                           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">

                            Editar

                        </a>

                        <form action="{{ route('livros.destroy', $livro->id) }}"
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