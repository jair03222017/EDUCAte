<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\DocenteGradoSeccion;
use App\Models\Grado;
use App\Models\Seccion;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        // Mostrar solo videos del docente autenticado (si existe docente_id en el usuario)
        $docenteId = auth()->user()->docente_id ?? null;
        if ($docenteId) {
            $videos = Video::where('id_docente', $docenteId)->get();
        } else {
            // Si el usuario no tiene docente asociado, devolver colección vacía
            $videos = collect();
        }
        return view('docente.videos.index', compact('videos'));
    }

    private function getGradosYSeccionesDelDocente()
    {
        $docenteId = auth()->user()->docente_id;
        $gradosSecciones = DocenteGradoSeccion::where('docente_id', $docenteId)
            ->with(['grado', 'seccion'])
            ->get();

        $grados = $gradosSecciones->pluck('grado')->unique('id')->values();
        $secciones = $gradosSecciones->pluck('seccion')->unique('id')->values();

        return compact('grados', 'secciones');
    }

    public function create()
    {
        // Pasar los grados del docente para el select; las secciones se cargarán via AJAX
        $data = $this->getGradosYSeccionesDelDocente();
        $grados = $data['grados'];
        return view('docente.videos.create', compact('grados'));
    }

    public function store(Request $request)
    {
        // Logging temporal para depuración: registrar payload y estado de archivos
        Log::info('VideoController@store - incoming', [
            'user_id' => auth()->id(),
            'inputs' => $request->except(['video_archivo']),
            'has_video_archivo' => $request->hasFile('video_archivo'),
        ]);

        // Soportamos dos tipos: URL o archivo (video_archivo)
        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo_video' => 'required|in:url,archivo',
            // Alineado con la migración: solo 'matematica' o 'comunicacion'
            'area' => 'required|in:matematica,comunicacion',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
        ];

        if ($request->input('tipo_video') === 'url') {
            $rules['video_url'] = 'required|url';
        }

        // Si el usuario eligió subir archivo, exigir el archivo en creación.
                if ($request->input('tipo_video') === 'archivo') {
            if ($request->hasFile('video_archivo')) {
                // Validar por extensión y tipo MIME; tolerante a diferentes detecciones
                $rules['video_archivo'] = 'file|mimes:mp4,ogg,webm,mov,avi|mimetypes:video/mp4,video/ogg,video/webm,video/quicktime,video/x-msvideo|max:102400'; // 100MB
            } else {
                // En store, si eligió archivo pero no subió archivo, forzamos el required
                $rules['video_archivo'] = 'required';
            }
        }

        // Usar Validator para poder loggear errores antes de re-throw
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            Log::warning('VideoController@store - validation failed', [
                'errors' => $validator->errors()->toArray(),
                'inputs' => $request->except(['video_archivo']),
            ]);
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'area' => $request->area,
            'grado_id' => $request->grado_id,
            'seccion_id' => $request->seccion_id,
        ];

        // asociar al docente autenticado cuando exista
        if (auth()->user() && isset(auth()->user()->docente_id)) {
            $data['id_docente'] = auth()->user()->docente_id;
        }

        // Si el cliente sigue enviando el valor antiguo 'ciencia', mapearlo a 'comunicacion'
        if (isset($data['area']) && $data['area'] === 'ciencia') {
            $data['area'] = 'comunicacion';
        }

        // Manejar video: si se sube archivo, guardarlo en storage (public), si no usar la URL
        if ($request->input('tipo_video') === 'archivo' && $request->hasFile('video_archivo')) {
            $file = $request->file('video_archivo');
            Log::info('VideoController@store - file uploaded', [
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ]);

            $path = $file->store('videos', 'public');
            Log::info('VideoController@store - file stored', ['path' => $path]);
            $data['imagen'] = $path;
        } else {
            $data['imagen'] = $request->input('video_url');
        }

        Video::create($data);

        return redirect()->route('docente.videos.index')->with('success', 'Video creado correctamente');
    }

    public function edit(Video $video)
    {
        // Protección: sólo el docente propietario puede editar
        if (auth()->user() && isset(auth()->user()->docente_id)) {
            if ($video->id_docente !== auth()->user()->docente_id) {
                abort(403);
            }
        } else {
            abort(403);
        }

        // Para la vista, colocamos video_url SOLO si la ruta es una URL pública.
        // Si `imagen` es una ruta de storage (archivo subido), dejamos video_url vacío
        // para que el campo no contenga una cadena inválida cuando se muestre.
        $esUrl = filter_var($video->imagen, FILTER_VALIDATE_URL);
        $video->video_url = $esUrl ? $video->imagen : null;
        $video->tipo_video = $esUrl ? 'url' : 'archivo';

        // Pasar grados y secciones del docente para la edición
        $data = $this->getGradosYSeccionesDelDocente();
        $grados = $data['grados'];
        $secciones = $data['secciones'];
        return view('docente.videos.edit', compact('video', 'grados', 'secciones'));
    }

    public function update(Request $request, Video $video)
    {
        // Protección: sólo el docente propietario puede actualizar
        if (! (auth()->user() && isset(auth()->user()->docente_id) && $video->id_docente === auth()->user()->docente_id)) {
            abort(403);
        }


        // Logging temporal para depuración: registrar payload y estado de archivos
        Log::info('VideoController@update - incoming', [
            'user_id' => auth()->id(),
            'video_id' => $video->id,
            'inputs' => $request->except(['video_archivo']),
            'has_video_archivo' => $request->hasFile('video_archivo'),
            'files_list' => array_keys($request->allFiles()),
        ]);

        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo_video' => 'required|in:url,archivo',
            // Alineado con la migración: solo 'matematica' o 'comunicacion'
            'area' => 'required|in:matematica,comunicacion',
            'grado_id' => 'required|exists:grados,id',
            'seccion_id' => 'required|exists:seccions,id',
        ];

        if ($request->input('tipo_video') === 'url') {
            $rules['video_url'] = 'required|url';
        }

        // Si suben un archivo en la actualización, validar el archivo.
        // Si el tipo es 'archivo' y NO suben un nuevo archivo, entonces:
        // - permitir mantener el archivo anterior si el video actual ya es un archivo almacenado
        // - exigir el archivo si el video actual es una URL o no existe (el usuario cambió a 'archivo')
        if ($request->hasFile('video_archivo')) {
            $rules['video_archivo'] = 'file|mimes:mp4,ogg,webm,mov,avi|mimetypes:video/mp4,video/ogg,video/webm,video/quicktime,video/x-msvideo|max:102400';
        } else {
            if ($request->input('tipo_video') === 'archivo') {
                // Si el video existente es una URL (o está vacío), forzamos que se suba un archivo nuevo
                if (!$video->imagen || filter_var($video->imagen, FILTER_VALIDATE_URL)) {
                    $rules['video_archivo'] = 'required|file|mimes:mp4,ogg,webm,mov,avi|mimetypes:video/mp4,video/ogg,video/webm,video/quicktime,video/x-msvideo|max:102400';
                }
                // Si ya existía un archivo almacenado (ruta en storage), no hacemos required: se puede conservar
            }
        }

        // Usar Validator para poder loggear errores antes de re-throw
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            Log::warning('VideoController@update - validation failed', [
                'errors' => $validator->errors()->toArray(),
                'inputs' => $request->except(['video_archivo']),
                'files_list' => array_keys($request->allFiles()),
            ]);
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        $data = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'area' => $request->area,
            'grado_id' => $request->grado_id,
            'seccion_id' => $request->seccion_id,
        ];

        // Si el cliente sigue enviando el valor antiguo 'ciencia', mapearlo a 'comunicacion'
        if (isset($data['area']) && $data['area'] === 'ciencia') {
            $data['area'] = 'comunicacion';
        }

        try {
            // Estado antes de actualizar (útil para depuración cuando el video no cambia)
            try {
                Log::info('VideoController@update - video_before', ['video' => $video->toArray()]);
            } catch (\Exception $e) {
                Log::warning('VideoController@update - could not log video_before', ['error' => $e->getMessage()]);
            }
            // Manejar video
            if ($request->input('tipo_video') === 'archivo' && $request->hasFile('video_archivo')) {
                $file = $request->file('video_archivo');
                Log::info('VideoController@update - file uploaded', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getClientMimeType(),
                ]);

                $path = $file->store('videos', 'public');
                Log::info('VideoController@update - file stored', ['path' => $path]);

                // Borrar archivo anterior si era un archivo almacenado (no una URL)
                if ($video->imagen && !filter_var($video->imagen, FILTER_VALIDATE_URL)) {
                    try {
                        if (Storage::disk('public')->exists($video->imagen)) {
                            Storage::disk('public')->delete($video->imagen);
                            Log::info('VideoController@update - previous file deleted', ['previous' => $video->imagen]);
                        }
                    } catch (\Exception $e) {
                        Log::warning('VideoController@update - could not delete previous file', ['error' => $e->getMessage()]);
                    }
                }

                $data['imagen'] = $path;
            } elseif ($request->input('tipo_video') === 'url') {
                $data['imagen'] = $request->input('video_url');
            } else {
                // Mantener actual si no se sube ni se especifica URL
                $data['imagen'] = $video->imagen;
            }

            $video->update($data);

            // Refrescar y loggear estado posterior
            try {
                $video->refresh();
                Log::info('VideoController@update - saved', ['video_id' => $video->id, 'data' => $data, 'video_after' => $video->toArray()]);
            } catch (\Exception $e) {
                Log::warning('VideoController@update - saved but could not refresh/log video_after', ['error' => $e->getMessage(), 'video_id' => $video->id, 'data' => $data]);
            }

            return redirect()->route('docente.videos.index')->with('success', 'Video actualizado correctamente');
        } catch (\Exception $e) {
            Log::error('VideoController@update - exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->withInput()->with('error', 'Ocurrió un error al actualizar el video');
        }
    }

    public function destroy(Video $video)
    {
        // Protección: sólo el docente propietario puede eliminar
        if (! (auth()->user() && isset(auth()->user()->docente_id) && $video->id_docente === auth()->user()->docente_id)) {
            abort(403);
        }

        $video->delete();
        return redirect()->route('docente.videos.index')->with('success', 'Video eliminado correctamente');
    }
}
