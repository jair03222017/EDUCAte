<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultadoExamen extends Model
{
    protected $table = 'resultados';
    protected $fillable = ['user_id', 'modulo_id', 'contenido_id', 'calificacion', 'completado'];


    public function contenido()
    {
        return $this->belongsTo(Contenido::class, 'contenido_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function modulo()
    {
        return $this->belongsTo(Modulo::class);
    }
}