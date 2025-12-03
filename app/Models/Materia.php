<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    // ...existing code...

    protected $fillable = ['nombre', 'tipo', 'descripcion', 'imagen', 'id_docente', 'grado_id', 'seccion_id'];

    public function modulos()
    {
        return $this->hasMany(Modulo::class);
    }

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class);
    }
}