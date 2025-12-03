<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';
    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'dni',
        'grado_id',
        'seccion_id',
        'nivel',
    ];


    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    /**
     * Relación con el modelo User.
     */
    public function user()
    {
        return $this->hasOne(User::class, 'alumno_id');
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class);
    }

    protected static function booted()
    {
        static::deleting(function ($alumno) {
            if ($alumno->user) {
                $alumno->user->delete();
            }
        });
    }
}