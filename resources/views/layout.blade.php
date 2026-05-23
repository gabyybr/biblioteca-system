<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Biblioteca</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100">

    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between">

            <h1 class="text-2xl font-bold">
                Sistema Biblioteca
            </h1>

            <div class="space-x-4">

                <a href="/dashboard">Dashboard</a>

                <a href="/livros">Livros</a>

                <a href="/categorias">Categorias</a>

                <a href="/autors">Autores</a>

            </div>

        </div>
    </nav>

    <div class="container mx-auto mt-8">

        @yield('content')

    </div>

</body>
</html>