<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ResultadoExamen;
use App\Models\DocenteGradoSeccion;
use App\Models\Contenido;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ReporteController extends Controller
{
    public function dashboard(Request $request)
    {
        // Obtener listados para los filtros: sólo lo asignado al docente autenticado
        $docenteId = auth()->user()->docente_id ?? null;
        $grados = collect();
        $seccions = collect();

        if ($docenteId) {
            $gss = DocenteGradoSeccion::where('docente_id', $docenteId)->with(['grado', 'seccion'])->get();
            $grados = $gss->pluck('grado')->filter()->unique('id')->values();
            $seccionsAll = $gss->pluck('seccion')->filter()->unique('id')->values();
        } else {
            // Si no es docente, mantener comportamiento por compatibilidad: cargar todos
            $grados = \App\Models\Grado::all();
            $seccionsAll = \App\Models\Seccion::all();
        }

        // Esperamos selects simples: grado_id y seccion_id
        $grado_id = $request->input('grado_id');
        $seccion_id = $request->input('seccion_id');

        // Si hay grado seleccionado, filtrar secciones disponibles a las de ese grado (y asignadas al docente si aplica)
        if ($grado_id) {
            $seccions = isset($seccionsAll) ? $seccionsAll->where('grado_id', $grado_id)->values() : \App\Models\Seccion::where('grado_id', $grado_id)->get();
        }

        // Obtener exámenes (contenidos tipo 'examen') asignados al docente
        $examenesQuery = Contenido::with('modulo')
            ->where('tipo', 'examen')
            ->when($docenteId, function($q) use ($docenteId) {
                $q->whereHas('modulo.materia', function($q2) use ($docenteId) {
                    $q2->where('id_docente', $docenteId);
                });
            });

        // Si se filtró por grado/sección, limitar a los exámenes que tienen resultados para esos alumnos
        if ($grado_id || $seccion_id) {
            $examenesQuery->whereHas('resultadosExamen', function($q) use ($grado_id, $seccion_id) {
                $q->when($grado_id, function($q2) use ($grado_id) {
                    $q2->whereHas('user.alumno', function($q3) use ($grado_id) {
                        $q3->where('grado_id', $grado_id);
                    });
                });
                $q->when($seccion_id, function($q2) use ($seccion_id) {
                    $q2->whereHas('user.alumno', function($q3) use ($seccion_id) {
                        $q3->where('seccion_id', $seccion_id);
                    });
                });
            });
        }

        $examenes = $examenesQuery->orderBy('titulo')->get();

        return view('docente.reportes_estadistica.dashboard_report', compact('examenes', 'grados', 'seccions', 'grado_id', 'seccion_id'));
    }

    // Mostrar página con todas las notas del examen (contenido)
    public function showExam(Request $request, $contenido_id)
    {
        $grado_id = $request->input('grado_id');
        $seccion_id = $request->input('seccion_id');

        // filtros solicitados por el usuario (checkboxes)
        $solo_nota_mayor = $request->boolean('solo_nota_mayor');
        $ordenar_por_nota = $request->boolean('ordenar_por_nota');

        $contenido = Contenido::with('modulo.materia')->findOrFail($contenido_id);

        $baseQuery = ResultadoExamen::with(['user.alumno'])
            ->where('contenido_id', $contenido_id)
            ->when($grado_id, function($q) use ($grado_id) {
                $q->whereHas('user.alumno', function($q2) use ($grado_id) {
                    $q2->where('grado_id', $grado_id);
                });
            })
            ->when($seccion_id, function($q) use ($seccion_id) {
                $q->whereHas('user.alumno', function($q2) use ($seccion_id) {
                    $q2->where('seccion_id', $seccion_id);
                });
            });

        if ($solo_nota_mayor) {
            // obtener todas las presentaciones y luego reducir a la mejor por estudiante
            $all = $baseQuery->get();
            $grouped = $all->groupBy('user_id');
            $resultados = $grouped->map(function($items) {
                return $items->sortByDesc('calificacion')->first();
            })->values();

            if ($ordenar_por_nota) {
                $resultados = $resultados->sortByDesc('calificacion')->values();
            }
        } else {
            // no agrupar por estudiante; aplicar orden si se pide
            if ($ordenar_por_nota) {
                $resultados = $baseQuery->orderByDesc('calificacion')->get();
            } else {
                $resultados = $baseQuery->orderByDesc('created_at')->get();
            }
        }

        return view('docente.reportes_estadistica.exam_results', compact('contenido', 'resultados', 'solo_nota_mayor', 'ordenar_por_nota'));
    }

    // Descargar CSV de todos los resultados del examen (aplica filtro nota_mayor/primera_nota)
    public function downloadExam(Request $request, $contenido_id)
    {
        // Nuevos flags: compatibilidad con la vista de "Ver notas"
        $grado_id = $request->input('grado_id');
        $seccion_id = $request->input('seccion_id');
        $solo_nota_mayor = $request->boolean('solo_nota_mayor');
        $ordenar_por_nota = $request->boolean('ordenar_por_nota');

        // Compatibilidad legacy: si viene 'filter' lo respetamos
        $filter = $request->input('filter', null);
        $primera_nota = false;
        if (!$request->has('solo_nota_mayor') && $filter) {
            if ($filter === 'nota_mayor') {
                $solo_nota_mayor = true;
            } elseif ($filter === 'primera_nota') {
                $solo_nota_mayor = true;
                $primera_nota = true;
            }
        }

        $query = ResultadoExamen::with(['user.alumno'])
            ->where('contenido_id', $contenido_id)
            ->when($grado_id, function($q) use ($grado_id) {
                $q->whereHas('user.alumno', function($q2) use ($grado_id) {
                    $q2->where('grado_id', $grado_id);
                });
            })
            ->when($seccion_id, function($q) use ($seccion_id) {
                $q->whereHas('user.alumno', function($q2) use ($seccion_id) {
                    $q2->where('seccion_id', $seccion_id);
                });
            });

        $rows = [];

        // Cargar contenido y preguntas para cálculos
        $contenido = \App\Models\Contenido::with('preguntas')->find($contenido_id);
        $tituloExamen = $contenido->titulo ?? ('Examen ' . $contenido_id);
        $preguntas = $contenido ? $contenido->preguntas : collect();
        $totalPreguntas = $preguntas->count();
        $puntosTotales = $preguntas->sum('puntos');
        $uniformPoints = $preguntas->pluck('puntos')->unique()->count() <= 1;

        // Obtener nombres de grado/seccion legibles
        $gradoName = 'Todos';
        $seccionName = 'Todas';
        if ($grado_id) {
            $g = \App\Models\Grado::find($grado_id);
            $gradoName = $g ? $g->nombre : $grado_id;
        }
        if ($seccion_id) {
            $s = \App\Models\Seccion::find($seccion_id);
            $seccionName = $s ? $s->nombre : $seccion_id;
        }

        // Encabezado del CSV
        $rows[] = ['Examen', $tituloExamen];
        $rows[] = ['Grado', $gradoName];
        $rows[] = ['Sección', $seccionName];
        $rows[] = [];

        // Fila de cabecera de la tabla solicitada
        $rows[] = ['ID', 'Nombres y Apellidos', 'Respuestas Buenas', 'Respuestas Malas', 'Nota Final'];

        $all = $query->get();

        // Preparar la lista de presentaciones a exportar según filtros (nota mayor / primera / todas)
        if ($solo_nota_mayor) {
            $grouped = $all->groupBy('user_id');
            $itemsToOutput = collect();
            foreach ($grouped as $userId => $items) {
                if ($primera_nota) {
                    $item = $items->sortBy('created_at')->first();
                } else {
                    $item = $items->sortByDesc('calificacion')->first();
                }
                if ($item) $itemsToOutput->push($item);
            }

            if ($ordenar_por_nota) {
                $itemsToOutput = $itemsToOutput->sortByDesc('calificacion')->values();
            }
        } else {
            if ($ordenar_por_nota) {
                $itemsToOutput = $all->sortByDesc('calificacion')->values();
            } else {
                $itemsToOutput = $all->sortByDesc('created_at')->values();
            }
        }

        foreach ($itemsToOutput as $r) {
            $user = $r->user;
            $studentName = optional($user->alumno)->nombres ?? optional($user)->name ?? '-';

            // Calcular conteos de buenas/malas: si todas las preguntas tienen el mismo puntaje usamos el cálculo exacto,
            // si no, aproximamos usando promedio de puntos por pregunta.
            $notaFinal = $r->calificacion;
            $buenas = '-';
            $malas = '-';

            if ($totalPreguntas > 0) {
                if ($uniformPoints) {
                    // suponer igualdad de puntos por pregunta
                    $correctCount = (int) round(($notaFinal / 100) * $totalPreguntas);
                    $buenas = $correctCount;
                    $malas = $totalPreguntas - $correctCount;
                } else {
                    // aproximación por puntos totales
                    $puntosObtenidos = round(($notaFinal / 100) * $puntosTotales, 2);
                    $avgPoint = $puntosTotales / max(1, $totalPreguntas);
                    $approxCorrect = (int) round($puntosObtenidos / $avgPoint);
                    $approxCorrect = max(0, min($approxCorrect, $totalPreguntas));
                    $buenas = $approxCorrect . ' (aprox)';
                    $malas = ($totalPreguntas - $approxCorrect) . ' (aprox)';
                }
            }

            $rows[] = [$r->id, $studentName, $buenas, $malas, $notaFinal];
        }
        // Si se solicita PDF, intentar generarlo usando dompdf
        $format = $request->input('format', 'csv');
        if ($format === 'pdf') {
            // preparar items enriquecidos para la vista (añadir campos buenas/malas como propiedades)
            $itemsForView = collect();
            foreach ($itemsToOutput as $r) {
                $copy = clone $r;
                // recalcular los valores de buenas/malas para adjuntar
                $notaFinal = $r->calificacion;
                if ($totalPreguntas > 0) {
                    if ($uniformPoints) {
                        $correctCount = (int) round(($notaFinal / 100) * $totalPreguntas);
                        $buenas = $correctCount;
                        $malas = $totalPreguntas - $correctCount;
                    } else {
                        $puntosObtenidos = round(($notaFinal / 100) * $puntosTotales, 2);
                        $avgPoint = $puntosTotales / max(1, $totalPreguntas);
                        $approxCorrect = (int) round($puntosObtenidos / $avgPoint);
                        $approxCorrect = max(0, min($approxCorrect, $totalPreguntas));
                        $buenas = $approxCorrect . ' (aprox)';
                        $malas = ($totalPreguntas - $approxCorrect) . ' (aprox)';
                    }
                } else {
                    $buenas = '-';
                    $malas = '-';
                }
                $copy->__buenas = $buenas;
                $copy->__malas = $malas;
                $itemsForView->push($copy);
            }

            $data = [
                'tituloExamen' => $tituloExamen,
                'gradoName' => $gradoName,
                'seccionName' => $seccionName,
                'items' => $itemsForView,
                'docenteName' => auth()->user()->name ?? '',
                'fecha' => now()->format('d/m/Y'),
            ];

            try {
                $pdf = app('dompdf.wrapper');
                $pdf->loadView('docente.reportes_estadistica.exam_pdf', $data)->setPaper('a4', 'portrait');
                $filename = 'examen_' . $contenido_id . '_resultados.pdf';
                return $pdf->stream($filename);
            } catch (\Exception $e) {
                // Si no está instalada la dependencia, retornar CSV con mensaje en headers
                $rows[] = [];
                $rows[] = ['ERROR', 'No se pudo generar PDF: instala "barryvdh/laravel-dompdf" y registra el provider.'];
            }
        }

        $filename = 'examen_' . $contenido_id . '_resultados.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Mostrar detalle simple del resultado (para abrir en nueva pestaña)
    public function showResultado($id)
    {
        $resultado = ResultadoExamen::with(['user.alumno', 'contenido', 'modulo'])->findOrFail($id);
        return view('docente.reportes_estadistica.show_result', compact('resultado'));
    }

    // Descargar resultado (genera un CSV simple) según filtro
    public function downloadResultado(Request $request, $id)
    {
        $filter = $request->input('filter', 'nota_mayor');
        $resultado = ResultadoExamen::with(['user.alumno', 'contenido', 'modulo'])->findOrFail($id);

        $filename = 'resultado_' . $resultado->id . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $rows = [];
        $rows[] = ['Filtro seleccionado', $filter];
        $rows[] = [];
        $rows[] = ['Estudiante', optional($resultado->user->alumno)->nombres ?? optional($resultado->user)->name ?? '-'];
        $rows[] = ['Módulo', optional($resultado->modulo)->nombre ?? '-'];
        $rows[] = ['Examen', optional($resultado->contenido)->titulo ?? '-'];
        $rows[] = ['Nota', $resultado->calificacion];

        $callback = function() use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
