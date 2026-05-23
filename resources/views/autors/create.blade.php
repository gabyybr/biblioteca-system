@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md max-w-2xl mx-auto">

    <h1 class="text-3xl font-bold mb-8 text-blue-900">
        ✍️ Novo Autor
    </h1>

    <form action="{{ route('autors.store') }}"
      method="POST">

    @csrf

        <div class="mb-4">

            <label class="block font-semibold mb-2">
                Nome
            </label>

            <input type="text"
                   name="nome"
                   class="w-full border rounded-lg p-3">

        </div>

        <div class="mb-6">

            <label class="block font-semibold mb-2">
                Email
            </label>

            <input type="email"
                   name="email"
                   class="w-full border rounded-lg p-3">

        </div>

        <button type="submit"
                class="bg-blue-900 text-white px-6 py-3 rounded-lg hover:bg-blue-700">

            Salvar Autor

        </button>

    </form>

</div>

@endsection