<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    protected $fillable = [
        'modulo_id',
        'titulo',
        'contenido',
        'tipo',
        'orden',
        'estado'
    ];

    /**
     * Scope para contenidos visibles
     */
    public function scopeVisible($query)
    {
        return $query->where('estado', 'visible');
    }

    public function modulo()
    {
        return $this->belongsTo(Modulo::class);
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class);
    }

    public function resultadosExamen()
    {
        return $this->hasMany(ResultadoExamen::class);
    }
}