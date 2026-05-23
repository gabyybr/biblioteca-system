@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-blue-900">
            ✍️ Lista de Autores
        </h1>

        <a href="{{ route('autors.create') }}"
           class="bg-blue-900 text-white px-5 py-3 rounded-lg hover:bg-blue-700">

            + Novo Autor

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
            {{ session('success') }}
        </div>

    @endif

    <table class="w-full border-collapse">

        <thead>

            <tr class="bg-blue-900 text-white">

                <th class="p-3">ID</th>
                <th class="p-3">Nome</th>
                <th class="p-3">Email</th>
                <th class="p-3">Ações</th>

            </tr>

        </thead>

        <tbody>

            @foreach($autors as $autor)

            <tr class="border-b hover:bg-gray-100">

                <td class="p-3">
                    {{ $autor->id }}
                </td>

                <td class="p-3">
                    {{ $autor->nome }}
                </td>

                <td class="p-3">
                    {{ $autor->email }}
                </td>

                <td class="p-3 flex gap-2">

                    <a href="{{ route('autors.edit', $autor->id) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded">

                        Editar

                    </a>

                    <form action="{{ route('autors.destroy', $autor->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded">

                            Excluir

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection