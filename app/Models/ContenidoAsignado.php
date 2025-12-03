<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContenidoAsignado extends Model
{
    protected $table = 'contenido_asignados';
    protected $fillable = [
        'contenido_id', 'docente_id', 'grado_id', 'seccion_id'
    ];

    public function contenido()
    {
        return $this->belongsTo(Contenido::class);
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class);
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
