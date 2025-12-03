<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Docente;

class Video extends Model
{
    protected $fillable = [
        'nombre',
        'imagen',
        'descripcion',
        'area',
        'id_docente',
        'grado_id',
        'seccion_id',
    ];

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente');
    }

    public function grado()
    {
        return $this->belongsTo(\App\Models\Grado::class, 'grado_id');
    }

    public function seccion()
    {
        return $this->belongsTo(\App\Models\Seccion::class, 'seccion_id');
    }
}
