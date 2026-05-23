<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Livro extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'editora',
        'ano',
        'quantidade',
        'categoria_id',
        'imagem'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}