<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $fillable = [
        'materia_id', 
        'titulo', 
        'orden'
    ];

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function resultados()
    {
        return $this->hasMany(\App\Models\Resultado::class);
    }

    public function contenidos()
    {
        return $this->hasMany(Contenido::class);
    }
}