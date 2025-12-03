<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Contenido;
use App\Models\Modulo;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use App\Models\Grado;
use App\Models\Seccion;
use App\Models\DocenteGradoSeccion;
use App\Models\Docente;
use App\Models\ContenidoAsignado;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContenidoController extends Controller
{
    public function index()
    {
        // Cachear y paginar contenidos del docente autenticado
        $docenteId = auth()->user()->docente_id;
        $contenidos = \Cache::remember('contenidos_docente_' . $docenteId, 600, function() use ($docenteId) {
            return Contenido::whereHas('modulo.materia', function($q) use ($docenteId) {
                $q->where('id_docente', $docenteId);
            })
            ->with('modulo')
            ->paginate(50);
        });

        return view('docente.contenidos.index', compact('contenidos'));
    }

    /**
     * Upload image from editor (Quill) and return URL
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120' // 5MB
        ]);

        try {
            $file = $request->file('image');

            // Generar filename único
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::uuid()->toString() . '.' . $ext;

            // Guardar en disk public/contenidos
            $storedPath = Storage::disk('public')->putFileAs('contenidos', $file, $filename);

            // Asegurar visibilidad pública
            Storage::disk('public')->setVisibility('contenidos/' . $filename, 'public');

            // Obtener URL pública
            $url = Storage::url('contenidos/' . $filename);

            \Log::info('Contenido image uploaded', [
                'user_id' => auth()->id(),
                'filename' => $filename,
                'path' => $storedPath,
                'size' => $file->getSize()
            ]);

            return response()->json(['success' => true, 'url' => $url, 'filename' => $filename]);
        } catch (\Exception $e) {
            \Log::error('Error uploading contenido image', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id() ?? null
            ]);
            return response()->json(['success' => false, 'message' => 'Upload error', 'error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        // Mostrar solo los módulos que pertenecen a las materias del docente autenticado
        $materiaIds = \App\Models\Materia::where('id_docente', auth()->user()->docente_id)->pluck('id');
        $modulos = Modulo::whereIn('materia_id', $materiaIds)->with('materia')->get();
        return view('docente.contenidos.create', compact('modulos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'modulo_id' => 'required|exists:modulos,id',
            'titulo' => 'required|string|max:255',
            'contenido' => 'required_if:tipo,teoria|string|nullable',
            'tipo' => 'required|in:teoria,examen',
            'orden' => 'nullable|integer',
            'estado' => 'nullable|in:visible,oculto'
        ]);

        // Si no se envía 'orden', calcular el siguiente orden ascendente por modulo y tipo
        if (!$request->filled('orden')) {
            $maxOrden = Contenido::where('modulo_id', $request->modulo_id)
                ->where('tipo', $request->tipo)
                ->max('orden');
            $nextOrden = ($maxOrden !== null ? $maxOrden : 0) + 1;
            $request->merge(['orden' => $nextOrden]);
        } else {
            // Validación personalizada para evitar duplicados por módulo, tipo y orden
            $existe = Contenido::where('modulo_id', $request->modulo_id)
                ->where('tipo', $request->tipo)
                ->where('orden', $request->orden)
                ->exists();
            if ($existe) {
                return back()->withInput()->withErrors([
                    'orden' => 'Ya existe un contenido de tipo ' . $request->tipo . ' con ese número de orden en el módulo seleccionado.'
                ]);
            }
        }

        // Si el tipo es examen, fuerza contenido a null
        if ($request->tipo === 'examen') {
            $request->merge(['contenido' => null]);
        }

        $data = $request->all();
        $data['tipo'] = strtolower($data['tipo']);
        // Asegurar valor por defecto para estado
        if (!isset($data['estado']) || !in_array($data['estado'], ['visible','oculto'])) {
            $data['estado'] = 'visible';
        }
        $contenido = Contenido::create($data);

        if ($request->tipo === 'examen' && $request->has('preguntas')) {
            $this->procesarExamen($request, $contenido);
        }

        // Limpiar caché relacionado
        \Cache::forget('contenidos_docente_' . auth()->user()->docente_id);
        \Cache::forget('modulos_materia_' . $contenido->modulo_id);
        \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
        \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.contenidos.index')
            ->with('success', 'Contenido creado exitosamente');
    }

    public function edit(Contenido $contenido)
    {
        // Cargar solo módulos del docente
        $materiaIds = \App\Models\Materia::where('id_docente', auth()->user()->docente_id)->pluck('id');
        $modulos = Modulo::whereIn('materia_id', $materiaIds)->with('materia')->get();

        if ($contenido->tipo === 'examen') {
            $contenido->load('preguntas.opciones');
        }

    return view('docente.contenidos.edit', compact('contenido', 'modulos'));
    }

    public function update(Request $request, Contenido $contenido)
    {
        $request->validate([
            'modulo_id' => 'required|exists:modulos,id',
            'titulo' => 'required|string|max:255',
            'contenido' => 'required_if:tipo,teoria|string|nullable',
            'tipo' => 'required|in:teoria,examen',
            'orden' => 'nullable|integer',
            'estado' => 'nullable|in:visible,oculto'
        ]);

        // Si no se envía 'orden', calcular el siguiente orden ascendente por modulo y tipo
        if (!$request->filled('orden')) {
            $maxOrden = Contenido::where('modulo_id', $request->modulo_id)
                ->where('tipo', $request->tipo)
                ->max('orden');
            $nextOrden = ($maxOrden !== null ? $maxOrden : 0) + 1;
            $request->merge(['orden' => $nextOrden]);
        }

        // Validación personalizada para evitar duplicados por módulo, tipo y orden (excluyendo el actual)
        $existe = Contenido::where('modulo_id', $request->modulo_id)
            ->where('tipo', $request->tipo)
            ->where('orden', $request->orden)
            ->where('id', '!=', $contenido->id)
            ->exists();
        if ($existe) {
            return back()->withInput()->withErrors([
                'orden' => 'Ya existe un contenido de tipo ' . $request->tipo . ' con ese número de orden en el módulo seleccionado.'
            ]);
        }

        // Si el tipo es examen, fuerza contenido a null
        if ($request->tipo === 'examen') {
            $request->merge(['contenido' => null]);
        }

        $data = $request->all();
        $data['tipo'] = strtolower($data['tipo']);
        if (!isset($data['estado']) || !in_array($data['estado'], ['visible','oculto'])) {
            // mantener el estado actual si no se envía
            $data['estado'] = $contenido->estado ?? 'visible';
        }
        $contenido->update($data);

        if ($request->tipo === 'examen' && $request->has('preguntas')) {
            $this->procesarExamen($request, $contenido);
        }

        // Limpiar caché relacionado
        \Cache::forget('contenidos_docente_' . auth()->user()->docente_id);
        \Cache::forget('modulos_materia_' . $contenido->modulo_id);
        \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
        \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.contenidos.index')
            ->with('success', 'Contenido actualizado exitosamente');
    }

    public function destroy(Contenido $contenido)
    {
        $moduloId = $contenido->modulo_id;
        $contenido->delete();

        // Limpiar caché relacionado
        \Cache::forget('contenidos_docente_' . auth()->user()->docente_id);
        \Cache::forget('modulos_materia_' . $moduloId);
        \Cache::forget('modulos_matematicas_' . auth()->user()->docente_id);
        \Cache::forget('modulos_comunicacion_' . auth()->user()->docente_id);

        return redirect()->route('docente.contenidos.index')
            ->with('success', 'Contenido eliminado exitosamente');
    }

    /**
     * Actualizar sólo el campo 'estado' (AJAX o form simple con PATCH)
     */
    public function updateEstado(Request $request, Contenido $contenido)
    {
        $request->validate([
            'estado' => 'required|in:visible,oculto'
        ]);

        $contenido->estado = $request->estado;
        $contenido->save();

        // Limpiar caché relacionado
        \Cache::forget('contenidos_docente_' . auth()->user()->docente_id);
        \Cache::forget('modulos_materia_' . $contenido->modulo_id);

        // Responder dependiendo del tipo de petición
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'estado' => $contenido->estado]);
        }

        return back()->with('success', 'Estado actualizado correctamente');
    }

    /**
     * Mostrar la "Base de datos": todos los contenidos disponibles (teoría y examen)
     */
    public function baseDatos()
    {
        $contenidos = Contenido::with(['modulo.materia'])->paginate(50);
        $grados = Grado::all();
        // pasar también lista de docentes para seleccionar en el modal (mantener compatibilidad)
        $docentes = Docente::all();
        // módulos del docente autenticado (para permitir agregar el contenido a uno de sus módulos)
        $misMateriaIds = \App\Models\Materia::where('id_docente', auth()->user()->docente_id)->pluck('id')->toArray();
        $misModulos = Modulo::whereIn('materia_id', $misMateriaIds)->get();

        return view('docente.base_datos.index', compact('contenidos', 'grados', 'docentes', 'misModulos'));
    }

    /**
     * Mostrar un contenido completo (vista simple). Abre en nueva pestaña desde el listado.
     */
    public function show(Contenido $contenido)
    {
        if ($contenido->tipo === 'examen') {
            $contenido->load('preguntas.opciones');
        }
        return view('docente.contenidos.show', compact('contenido'));
    }

    /**
     * Asignar un contenido a un grado/seccion/docente (invocado vía AJAX o POST simple).
     */
    public function asignar(Request $request)
    {
        $request->validate([
            'contenido_id' => 'required|exists:contenidos,id',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
            'docente_id' => 'required|exists:docentes,id',
        ]);

        // Evitar duplicados
        $exists = ContenidoAsignado::where('contenido_id', $request->contenido_id)
            ->where('grado_id', $request->grado_id)
            ->where('seccion_id', $request->seccion_id)
            ->where('docente_id', $request->docente_id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'El contenido ya fue asignado previamente.'], 422);
        }

        ContenidoAsignado::create([
            'contenido_id' => $request->contenido_id,
            'grado_id' => $request->grado_id,
            'seccion_id' => $request->seccion_id,
            'docente_id' => $request->docente_id,
        ]);

        return response()->json(['message' => 'Asignación guardada correctamente.']);
    }

    /**
     * Usar un contenido: copiarlo dentro de uno de los módulos del docente autenticado.
     */
    public function usar(Request $request)
    {
        $request->validate([
            'contenido_id' => 'required|exists:contenidos,id',
            'modulo_id' => 'required|exists:modulos,id',
        ]);

        $contenidoOriginal = Contenido::findOrFail($request->contenido_id);
        $modulo = Modulo::findOrFail($request->modulo_id);

        // Validar que el módulo pertenece a alguna materia del docente autenticado
        $esPropio = \App\Models\Materia::where('id', $modulo->materia_id)
            ->where('id_docente', auth()->user()->docente_id)
            ->exists();
        if (! $esPropio) {
            return response()->json(['message' => 'El módulo seleccionado no pertenece al docente autenticado.'], 422);
        }

        // Calcular siguiente orden para ese módulo y tipo
        $maxOrden = Contenido::where('modulo_id', $modulo->id)
            ->where('tipo', $contenidoOriginal->tipo)
            ->max('orden');
        $nextOrden = ($maxOrden !== null ? $maxOrden : 0) + 1;

        $nuevo = Contenido::create([
            'modulo_id' => $modulo->id,
            'titulo' => $contenidoOriginal->titulo,
            'contenido' => $contenidoOriginal->contenido,
            'tipo' => $contenidoOriginal->tipo,
            'orden' => $nextOrden,
        ]);

        // Si es examen y tiene preguntas, opcional: duplicarlas también (si existen)
        if ($contenidoOriginal->tipo === 'examen' && $contenidoOriginal->preguntas()->count()) {
            foreach ($contenidoOriginal->preguntas as $pregunta) {
                $nP = $nuevo->preguntas()->create([
                    'enunciado' => $pregunta->enunciado,
                    'imagen' => $pregunta->imagen,
                    'puntos' => $pregunta->puntos,
                ]);
                foreach ($pregunta->opciones as $op) {
                    $nP->opciones()->create([
                        'texto' => $op->texto,
                        'correcta' => $op->correcta,
                    ]);
                }
            }
        }

        // Limpiar cachés relacionados
        \Cache::forget('contenidos_docente_' . auth()->user()->docente_id);
        \Cache::forget('modulos_materia_' . $modulo->id);

        return response()->json(['message' => 'Contenido agregado a su módulo correctamente.']);
    }

    /**
     * PROCESAR PREGUNTAS Y OPCIONES DEL EXAMEN
     */
    private function procesarExamen(Request $request, Contenido $contenido)
    {
        \Log::info('ProcesarExamen ejecutado', ['preguntas' => $request->preguntas]);

        // Elimina preguntas existentes antes de recrear
        $contenido->preguntas()->delete();

        if (!$request->has('preguntas')) return;

        foreach ($request->preguntas as $index => $preguntaData) {
            $pregunta = $contenido->preguntas()->create([
                'enunciado' => $preguntaData['enunciado'],
                'imagen' => $preguntaData['imagen'] ?? null,
                'puntos' => $preguntaData['puntos'] ?? 1
            ]);

            // Validar que opciones sea un array
            if (!isset($preguntaData['opciones']) || !is_array($preguntaData['opciones'])) {
                continue;
            }

            foreach ($preguntaData['opciones'] as $opcion) {
                // $opcion debe ser array con 'texto' y 'correcta'
                if (!is_array($opcion) || !isset($opcion['texto'])) continue;
                $pregunta->opciones()->create([
                    'texto' => $opcion['texto'],
                    'correcta' => isset($opcion['correcta']) && $opcion['correcta'] ? 1 : 0
                ]);
            }
        }
    }
}
