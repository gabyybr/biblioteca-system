@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        ✏️ Editar Autor
    </h1>

    <form action="{{ route('autors.update', $autor->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Nome
            </label>

            <input type="text"
                   name="nome"
                   value="{{ $autor->nome }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Email
            </label>

            <input type="email"
                   name="email"
                   value="{{ $autor->email }}"
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600">

            Atualizar Autor

        </button>

    </form>

</div>

@endsection