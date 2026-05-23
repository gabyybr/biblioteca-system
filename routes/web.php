<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LivroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\AutorController;

/*
|--------------------------------------------------------------------------
| Página inicial
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

/*
|--------------------------------------------------------------------------
| Livros
|--------------------------------------------------------------------------
*/
Route::resource('livros', LivroController::class);

Route::get('/livros/pdf', [LivroController::class, 'pdf'])
    ->name('livros.pdf');

/*
|--------------------------------------------------------------------------
| Categorias (SEM show)
|--------------------------------------------------------------------------
*/
Route::resource('categorias', CategoriaController::class)
    ->except(['show']);

Route::get('/categorias/pdf', [CategoriaController::class, 'pdf'])
    ->name('categorias.pdf');

/*
|--------------------------------------------------------------------------
| Autores
|--------------------------------------------------------------------------
*/
Route::resource('autors', AutorController::class);

/*
|--------------------------------------------------------------------------
| Gráficos
|--------------------------------------------------------------------------
*/
Route::get('/graficos', [LivroController::class, 'graficos'])
    ->name('graficos');