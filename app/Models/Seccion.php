<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    use HasFactory;

    protected $table = 'seccions';
    protected $fillable = [
        'nombre',
        'grado_id',
    ];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }
}