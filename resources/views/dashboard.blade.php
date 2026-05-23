@extends('layout')

@section('content')

<h1 class="text-4xl font-bold text-center mb-10">
    Sistema de Biblioteca
</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <a href="/livros"
       class="bg-white p-8 rounded-xl shadow hover:scale-105 transition">

        <h2 class="text-2xl font-bold text-blue-900">
            📚 Livros
        </h2>

        <p class="mt-4 text-gray-600">
            Gerenciar livros do sistema.
        </p>

    </a>

    <a href="/categorias"
       class="bg-white p-8 rounded-xl shadow hover:scale-105 transition">

        <h2 class="text-2xl font-bold text-green-700">
            🏷️ Categorias
        </h2>

        <p class="mt-4 text-gray-600">
            Gerenciar categorias.
        </p>

    </a>

    <a href="/autors"
       class="bg-white p-8 rounded-xl shadow hover:scale-105 transition">

        <h2 class="text-2xl font-bold text-purple-700">
            ✍️ Autores
        </h2>

        <p class="mt-4 text-gray-600">
            Gerenciar autores.
        </p>

    </a>



    <a href="/categorias/pdf"
       class="bg-white p-8 rounded-xl shadow hover:scale-105 transition">

        <h2 class="text-2xl font-bold text-red-700">
            📄 PDF Categorias
        </h2>

    </a>

    <a href="/graficos"
       class="bg-white p-8 rounded-xl shadow hover:scale-105 transition">

        <h2 class="text-2xl font-bold text-yellow-600">
            📊 Gráficos
        </h2>

    </a>

</div>

@endsection