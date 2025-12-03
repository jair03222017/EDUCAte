<?php
namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use App\Models\Modulo;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    public function index()
    {
        // Obtener las materias del docente autenticado
    $materiaIds = \App\Models\Materia::where('id_docente', auth()->user()->docente_id)->pluck('id');
        $modulos = Modulo::with('materia')
            ->whereIn('materia_id', $materiaIds)
            ->get();
        return view('docente.modulos.index', compact('modulos'));
    }

    public function create()
    {
        // Mostrar únicamente las materias que pertenecen al docente autenticado
    $materias = Materia::where('id_docente', auth()->user()->docente_id)->get();
        return view('docente.modulos.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'titulo' => 'required|string|max:255',
            // 'orden' will be calculated automatically per materia to ensure ascending order
            'orden' => 'nullable|integer',
        ]);

        // Validar que la materia pertenezca al docente autenticado
        $materia = \App\Models\Materia::where('id', $request->materia_id)
            ->where('id_docente', auth()->user()->docente_id)
            ->firstOrFail();

        // Calcular el siguiente orden para la materia (ascendente por materia)
        $maxOrden = Modulo::where('materia_id', $request->materia_id)->max('orden');
        $nextOrden = ($maxOrden !== null ? $maxOrden : 0) + 1;

        $modulo = Modulo::create([
            'materia_id' => $request->materia_id,
            'titulo' => $request->titulo,
            'orden' => $nextOrden,
        ]);
        // Limpiar caché relacionado
        \Cache::forget('modulos_materia_' . $modulo->materia_id);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.modulos.index')
            ->with('success', 'Módulo creado exitosamente');
    }

    public function edit(Modulo $modulo)
    {
        // Solo permitir editar si la materia pertenece al docente
        if ($modulo->materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        $materias = \App\Models\Materia::where('id_docente', auth()->user()->docente_id)->get();
        return view('docente.modulos.edit', compact('modulo', 'materias'));
    }

    public function update(Request $request, Modulo $modulo)
    {
        // Solo permitir actualizar si la materia pertenece al docente
        if ($modulo->materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'titulo' => 'required|string|max:255',
            'orden' => 'required|integer',
        ]);

        // Validar que la materia pertenezca al docente autenticado
        $materia = \App\Models\Materia::where('id', $request->materia_id)
            ->where('id_docente', auth()->user()->docente_id)
            ->firstOrFail();

        $modulo->update([
            'materia_id' => $request->materia_id,
            'titulo' => $request->titulo,
            'orden' => $request->orden,
        ]);
        // Limpiar caché relacionado
    \Cache::forget('modulos_materia_' . $modulo->materia_id);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.modulos.index')
            ->with('success', 'Módulo actualizado exitosamente');
    }

    public function destroy(Modulo $modulo)
    {
        // Solo permitir eliminar si la materia pertenece al docente
        if ($modulo->materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        $materiaId = $modulo->materia_id;
        $modulo->delete();
        // Limpiar caché relacionado
    \Cache::forget('modulos_materia_' . $materiaId);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);
        return redirect()->route('docente.modulos.index')
            ->with('success', 'Módulo eliminado exitosamente');
    }
}