<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;


class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Cachear módulos recientes y módulos por área
        $modulosRecientes = \Cache::remember('modulos_recientes_'.$user->id, 600, function() use ($user) {
            return \App\Models\Resultado::where('user_id', $user->id)
                ->with('modulo')
                ->orderBy('updated_at', 'desc')
                ->take(3)
                ->get();
        });

        $modulosMatematicas = \Cache::remember('modulos_matematicas_'.$user->id, 600, function() {
            return \App\Models\Modulo::with('materia')->whereHas('materia', function($q) {
                $q->where('tipo', 'matematica');
            })->get();
        });
        $modulosComunicacion = \Cache::remember('modulos_comunicacion_'.$user->id, 600, function() {
            // Obtener módulos cuya materia es de tipo 'comunicacion'
            return \App\Models\Modulo::with('materia')->whereHas('materia', function($q) {
                $q->where('tipo', 'comunicacion');
            })->get();
        });

        // Módulos completados por el usuario
        $modulosMatematicasCompletados = $modulosMatematicas->filter(function($modulo) use ($user) {
            return $modulo->resultados()->where('user_id', $user->id)->where('completado', true)->exists();
        })->count();
        $modulosComunicacionCompletados = $modulosComunicacion->filter(function($modulo) use ($user) {
            return $modulo->resultados()->where('user_id', $user->id)->where('completado', true)->exists();
        })->count();

        // Exámenes pendientes: solo los contenidos donde el usuario nunca ha obtenido 100
        $contenidosPendientes = \App\Models\ResultadoExamen::where('user_id', $user->id)
            ->select('contenido_id')
            ->groupBy('contenido_id')
            ->havingRaw('MAX(calificacion) < 100')
            ->pluck('contenido_id');

        $examenesPendientes = \App\Models\ResultadoExamen::where('user_id', $user->id)
            ->whereIn('contenido_id', $contenidosPendientes)
            ->orderBy('calificacion', 'desc')
            ->with(['modulo', 'contenido'])
            ->get()
            ->unique('contenido_id')
            ->values();

        return view('student.dashboard', [
            'modulosMatematicasTotal' => $modulosMatematicas->count(),
            'modulosMatematicasCompletados' => $modulosMatematicasCompletados,
            'modulosComunicacionTotal' => $modulosComunicacion->count(),
            'modulosComunicacionCompletados' => $modulosComunicacionCompletados,
            'modulosRecientes' => $modulosRecientes,
            'examenesPendientes' => $examenesPendientes
        ]);
    }
}