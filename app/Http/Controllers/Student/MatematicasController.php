<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Materia;

class MatematicasController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $alumno = $user ? $user->alumno : null;

        if (! $alumno) {
            // Si no hay alumno asociado, devolver colección vacía
            $materias = collect();
            return view('student.matematicas', compact('materias'));
        }

        $cacheKey = 'materias_matematicas_user_' . $user->id;
        // Cachear listado de materias del grado/sección del alumno por 10 minutos
        $materias = \Cache::remember($cacheKey, 600, function() use ($alumno) {
            return \App\Models\Materia::where('tipo', 'matematica')
                ->where('grado_id', $alumno->grado_id)
                ->where('seccion_id', $alumno->seccion_id)
                ->get();
        });

        return view('student.matematicas', compact('materias'));
    }

    public function material($id)
    {
        $materia = \App\Models\Materia::findOrFail($id);
        if (request()->has('clear')) {
            \Cache::forget('modulos_materia_' . $materia->id);
            \Cache::forget('materias_matematicas');
        }
        $modulos = \App\Models\Modulo::with(['contenidos' => function($q) {
                $q->where('estado', 'visible')->orderBy('orden');
            }])
            ->where('materia_id', $materia->id)
            ->orderBy('orden')
            ->paginate(8); // 8 módulos por página
        return view('student.m_material', compact('materia', 'modulos'));
    }
}