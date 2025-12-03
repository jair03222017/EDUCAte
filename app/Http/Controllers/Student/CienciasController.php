<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use App\Models\Modulo;

class CienciasController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $alumno = $user ? $user->alumno : null;

        if (! $alumno) {
            $materias = collect();
            return view('student.comunicacion', compact('materias'));
        }

        $cacheKey = 'materias_comunicacion_user_' . $user->id;
        $materias = \Cache::remember($cacheKey, 600, function() use ($alumno) {
            // Buscar materias cuyo tipo es 'comunicacion' y coincidan grado y sección
            return Materia::where('tipo', 'comunicacion')
                ->where('grado_id', $alumno->grado_id)
                ->where('seccion_id', $alumno->seccion_id)
                ->get();
        });

        return view('student.comunicacion', compact('materias'));
    }

    public function material($id)
    {
        $materia = Materia::findOrFail($id);
        if (request()->has('clear')) {
            \Cache::forget('modulos_materia_' . $materia->id);
            \Cache::forget('materias_comunicacion');
        }
        $modulos = Modulo::with(['contenidos' => function($q) {
                $q->where('estado', 'visible')->orderBy('orden');
            }])
            ->where('materia_id', $materia->id)
            ->orderBy('orden')
            ->paginate(8); // 8 módulos por página
        return view('student.c_material', compact('materia', 'modulos'));
    }
}