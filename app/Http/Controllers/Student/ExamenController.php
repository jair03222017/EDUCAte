<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use App\Models\Opcion;
use App\Models\Pregunta;
use App\Models\ResultadoExamen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamenController extends Controller
{
    // Permite reintentar un examen: solo redirige al examen, no elimina resultados previos
    public function reintentar($id)
    {
        $resultado = ResultadoExamen::findOrFail($id);
        if ($resultado->user_id !== Auth::id()) {
            abort(403, 'No autorizado');
        }
        $contenido = $resultado->contenido;
        // Solo redirigir al examen correspondiente
        return redirect()->route('student.examen.show', ['contenido' => $contenido->id]);
    }
    public function show(Contenido $contenido)
    {
        // No permitir acceso al examen si está oculto
        if ($contenido->estado !== 'visible') {
            abort(404);
        }

        $contenido->load('preguntas.opciones');
        return view('student.examen', compact('contenido'));
    }

    public function submit(Request $request, Contenido $contenido)
    {
        $request->validate([
            'respuestas' => 'required|array'
        ]);

        $respuestas = $request->input('respuestas', []);
        $puntosObtenidos = 0;
        $puntosTotales = 0;

        foreach ($contenido->preguntas as $pregunta) {
            $puntosTotales += $pregunta->puntos;
            
            if (isset($respuestas[$pregunta->id])) {
                $opcionId = $respuestas[$pregunta->id];
                $opcion = Opcion::find($opcionId);
                
                if ($opcion && $opcion->correcta) {
                    $puntosObtenidos += $pregunta->puntos;
                }
            }
        }

        // Calcular la calificación (porcentaje)
        $calificacion = $puntosTotales > 0 ? round(($puntosObtenidos / $puntosTotales) * 100, 2) : 0;

        ResultadoExamen::create([
            'user_id' => Auth::id(),
            'modulo_id' => $contenido->modulo_id,
            'contenido_id' => $contenido->id,
            'calificacion' => $calificacion,
            'completado' => $calificacion == 100 ? 1 : 0
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', "Examen completado! Calificación: $calificacion%");
    }
}