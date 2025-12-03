<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MateriaController extends Controller
{
    public function index()
    {
        // Cargar relaciones grado y seccion para mostrarlas en la vista
        $materias = Materia::where('id_docente', auth()->user()->docente_id)
            ->with(['grado', 'seccion'])
            ->get();

        return view('docente.materias.index', compact('materias'));
    }
    
    public function create()
    {
        // Pasamos únicamente los grados del docente. Las secciones se cargarán vía AJAX
        $data = $this->getGradosYSeccionesDelDocente();
        $grados = $data['grados'];
        return view('docente.materias.create', compact('grados'));
    }
    
    public function store(Request $request)
    {

        $request->validate([
            'nombre' => 'required|string|max:255',
            // Ajuste: aceptar 'comunicacion' (coincide con la migración). Mantendremos
            // compatibilidad mapeando 'ciencia' más abajo.
            'tipo' => 'required|in:matematica,comunicacion',
            'descripcion' => 'required|string',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
            'tipo_imagen' => 'required|in:url,archivo',
            'imagen' => 'required_if:tipo_imagen,url|nullable|string|max:255',
            'imagen_archivo' => 'required_if:tipo_imagen,archivo|nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['nombre', 'tipo', 'descripcion', 'grado_id', 'seccion_id']);
        // Compatibilidad: si el cliente aún envía 'ciencia' (valor antiguo), mapearlo
        // a 'comunicacion' antes de persistir.
        if (isset($data['tipo']) && strtolower($data['tipo']) === 'ciencia') {
            $data['tipo'] = 'comunicacion';
        }
        $data['tipo'] = strtolower($data['tipo']);
        $data['id_docente'] = auth()->user()->docente_id;

        // Manejar imagen
        if ($request->tipo_imagen === 'archivo' && $request->hasFile('imagen_archivo')) {
            $path = $request->file('imagen_archivo')->store('materias', 'public');
            $data['imagen'] = $path;
        } else {
            $data['imagen'] = $request->input('imagen');
        }

        $materia = Materia::create($data);

        // Limpiar caché relacionado
        \Cache::forget('materias_matematicas');
        \Cache::forget('materias_comunicacion');
        \Cache::forget('modulos_materia_' . $materia->id);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);
        $this->clearMateriaCache($materia);

        return redirect()->route('docente.materias.index')
            ->with('success', 'Materia creada exitosamente');
    }
    
    public function edit(Materia $materia)
    {
        if ($materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        // Para edición sí necesitamos pasar tanto grados como secciones (del docente)
        $this->authorize('update', $materia);
        $data = $this->getGradosYSeccionesDelDocente();
        $grados = $data['grados'];
        $secciones = $data['secciones'];
        return view('docente.materias.edit', compact('materia', 'grados', 'secciones'));
    }
    
    public function update(Request $request, Materia $materia)
    {

        if ($materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        $this->authorize('update', $materia);

        // Logging temporal para depuración: registrar payload y estado de archivos
        Log::info('MateriaController@update - incoming', [
            'user_id' => auth()->id(),
            'materia_id' => $materia->id,
            'inputs' => $request->except(['imagen_archivo']), // evitar volcar binarios
            'has_imagen_archivo' => $request->hasFile('imagen_archivo'),
        ]);

        // Validación dinámica: en actualización permitimos mayor flexibilidad.
        $rules = [
            'nombre' => 'required|string|max:255',
            // Aceptar 'comunicacion' que coincide con la migración
            'tipo' => 'required|in:matematica,comunicacion',
            'descripcion' => 'required|string',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
            'tipo_imagen' => 'required|in:url,archivo',
        ];

        // Si el usuario elige URL, exigir la URL
        if ($request->input('tipo_imagen') === 'url') {
            $rules['imagen'] = 'required|url|max:255';
        }

        // Si sube un archivo, validar que sea imagen; no forzamos subir uno en la edición

        if ($request->hasFile('imagen_archivo')) {
            $rules['imagen_archivo'] = 'image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        // Validar con Validator manualmente para poder loggear errores y entender
        // por qué la validación podría fallar en el cliente.
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            Log::warning('MateriaController@update - validation failed', [
                'errors' => $validator->errors()->toArray(),
                'inputs' => $request->except(['imagen_archivo']),
            ]);
            // Rethrow para mantener comportamiento por defecto (redirect back with errors)
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $data = $request->only(['nombre', 'tipo', 'descripcion', 'grado_id', 'seccion_id']);
        // Compatibilidad: mapear 'ciencia' -> 'comunicacion'
        if (isset($data['tipo']) && strtolower($data['tipo']) === 'ciencia') {
            $data['tipo'] = 'comunicacion';
        }
        $data['tipo'] = strtolower($data['tipo']);

        // Manejar imagen
        if ($request->hasFile('imagen_archivo')) {
            $file = $request->file('imagen_archivo');
            Log::info('MateriaController@update - file uploaded', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ]);

            $path = $file->store('materias', 'public');
            Log::info('MateriaController@update - file stored', ['path' => $path]);
            $data['imagen'] = $path;
        } elseif ($request->input('tipo_imagen') === 'url') {
            Log::info('MateriaController@update - using URL', ['imagen' => $request->input('imagen')]);
            $data['imagen'] = $request->input('imagen');
        } else {
            // Si no se sube nada nuevo, mantener la imagen actual
            Log::info('MateriaController@update - keeping current image', ['current' => $materia->imagen]);
            $data['imagen'] = $materia->imagen;
        }

        $materia->update($data);

        // Limpiar caché relacionado
        \Cache::forget('materias_matematicas');
        \Cache::forget('materias_comunicacion');
        \Cache::forget('modulos_materia_' . $materia->id);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);
        $this->clearMateriaCache($materia);

        return redirect()->route('docente.materias.index')
            ->with('success', 'Materia actualizada exitosamente');
    }

    /**
     * Retorna en JSON las secciones de un grado específico que pertenecen al docente autenticado.
     * Endpoint usado por AJAX desde la vista de creación/edición.
     */
    public function seccionesPorGrado($gradoId)
    {
        $docenteId = auth()->user()->docente_id;
        $secciones = \App\Models\DocenteGradoSeccion::where('docente_id', $docenteId)
            ->where('grado_id', $gradoId)
            ->with('seccion')
            ->get()
            ->pluck('seccion')
            ->unique('id')
            ->values();

        return response()->json($secciones);
    }
    
    public function destroy(Materia $materia)
    {
    if ($materia->id_docente !== auth()->user()->docente_id) {
            abort(403);
        }
        $materiaId = $materia->id;
        $this->authorize('delete', $materia);
        $this->clearMateriaCache($materia);
        $materia->delete();

        // Limpiar caché relacionado
        \Cache::forget('materias_matematicas');
        \Cache::forget('materias_comunicacion');
        \Cache::forget('modulos_materia_' . $materiaId);
    \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
    \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.materias.index')
            ->with('success', 'Materia eliminada exitosamente');
    }

    private function getGradosYSeccionesDelDocente()
    {
        $docenteId = auth()->user()->docente_id;
        $gradosSecciones = \App\Models\DocenteGradoSeccion::where('docente_id', $docenteId)
            ->with(['grado', 'seccion'])
            ->get();

        $grados = $gradosSecciones->pluck('grado')->unique('id')->values();
        $secciones = $gradosSecciones->pluck('seccion')->unique('id')->values();

        return compact('grados', 'secciones');
    }

    private function clearMateriaCache(Materia $materia)
    {
        Cache::forget('materias_matematicas');
        Cache::forget('materias_comunicacion');
        Cache::forget('modulos_materia_' . $materia->id);
        
        $docenteId = auth()->user()->docente_id;
        Cache::forget('modulos_matematicas_' . $docenteId);
        Cache::forget('modulos_comunicacion_' . $docenteId);
    }
}