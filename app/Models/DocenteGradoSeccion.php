<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocenteGradoSeccion extends Model
{
    protected $table = 'docente_grado_seccion';
    protected $fillable = [
        'docente_id',
        'grado_id',
        'seccion_id',
    ];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class);
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class);
    }
}
