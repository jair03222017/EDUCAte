<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ResultadoExamen;

class ReporteController extends Controller
{
    public function dashboard(Request $request)
    {
        // Obtener grados, secciones y exámenes
        $grados = \App\Models\Grado::all();
        $seccions = collect();
        $examenes = collect();

        $grado_id = $request->input('grado_id');
        $seccion_id = $request->input('seccion_id');
        $examen_id = $request->input('examen_id');

        if ($grado_id) {
            $seccions = \App\Models\Seccion::where('grado_id', $grado_id)->get();
        }
        if ($seccion_id) {
            // Buscar usuarios/alumnos de esa sección y sus exámenes
            $alumnosIds = \App\Models\Alumno::where('seccion_id', $seccion_id)->pluck('id');
            $userIds = \App\Models\User::whereIn('alumno_id', $alumnosIds)->pluck('id');
            $examenes = \App\Models\Contenido::whereHas('resultadosExamen', function($q) use ($userIds) {
                $q->whereIn('user_id', $userIds);
            })->get();
        } else if ($grado_id) {
            // Buscar usuarios/alumnos de ese grado y sus exámenes
            $alumnosIds = \App\Models\Alumno::where('grado_id', $grado_id)->pluck('id');
            $userIds = \App\Models\User::whereIn('alumno_id', $alumnosIds)->pluck('id');
            $examenes = \App\Models\Contenido::whereHas('resultadosExamen', function($q) use ($userIds) {
                $q->whereIn('user_id', $userIds);
            })->get();
        } else {
            $examenes = \App\Models\Contenido::has('resultadosExamen')->get();
        }

        // Filtrar resultados
        $resultados = \App\Models\ResultadoExamen::with(['user.alumno', 'contenido'])
            ->when($grado_id, function($q) use ($grado_id) {
                $q->whereHas('user.alumno', function($q2) use ($grado_id) {
                    $q2->where('grado_id', $grado_id);
                });
            })
            ->when($seccion_id, function($q) use ($seccion_id) {
                $q->whereHas('user.alumno', function($q2) use ($seccion_id) {
                    $q2->where('seccion_id', $seccion_id);
                });
            })
            ->when($examen_id, function($q) use ($examen_id) {
                $q->where('contenido_id', $examen_id);
            })
            ->orderByDesc('created_at')
            ->paginate(50);

        return view('admin.reportes_estadistica.dashboard_report', compact('resultados', 'grados', 'seccions', 'examenes', 'grado_id', 'seccion_id', 'examen_id'));
    }
}
