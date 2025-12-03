<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pregunta extends Model
{
    protected $fillable = [
        'contenido_id', 
        'enunciado', 
        'imagen',  // Nuevo campo
        'puntos'
    ];

    public function contenido()
    {
        return $this->belongsTo(Contenido::class);
    }

    public function opciones()
    {
        return $this->hasMany(Opcion::class);
    }
}