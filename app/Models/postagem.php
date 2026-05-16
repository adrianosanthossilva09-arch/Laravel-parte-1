<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class postagem extends Model
{
   protected $fillable = [
        'titulo',
        'texto',
        'imagem',
        'ativo',
        'autor',
    ];
}
