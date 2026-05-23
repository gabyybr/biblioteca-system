<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Livro;

class Capa extends Model
{
    protected $fillable = [
        'imagem',
        'livro_id'
    ];

    public function livro()
    {
        return $this->belongsTo(Livro::class);
    }
}