@extends('layouts.docente')

@section('title', 'Editar Video')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Editar Video</h2>
        <a href="{{ route('docente.videos.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('docente.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="nombre" class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" 
                           value="{{ old('nombre', $video->nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required>{{ old('descripcion', $video->descripcion) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tipo_video" class="form-label fw-semibold">Tipo de Video</label>
                        <select name="tipo_video" id="tipo_video" class="form-select" required onchange="mostrarCampoVideo()">
                            <option value="url" {{ old('tipo_video', $video->tipo_video ?? 'url') == 'url' ? 'selected' : '' }}>URL</option>
                            <option value="archivo" {{ old('tipo_video', $video->tipo_video) == 'archivo' ? 'selected' : '' }}>Archivo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div id="campo_url_video">
                            <label for="video_url" class="form-label fw-semibold">Enlace de Video (YouTube)</label>
                            <input type="url" name="video_url" id="video_url" class="form-control"
                                   placeholder="https://www.youtube.com/watch?v=..."
                                   value="{{ old('video_url', $video->video_url) }}">
                        </div>
                        <div id="campo_archivo_video" class="d-none">
                            <label for="video_archivo" class="form-label fw-semibold">Subir Video</label>
                            <input type="file" name="video_archivo" id="video_archivo" class="form-control" accept="video/*">
                            @if($video->tipo_video == 'archivo' && $video->imagen)
                                <small class="text-muted">Archivo actual: {{ $video->imagen }}</small>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="grado_id" class="form-label fw-semibold">Grado</label>
                        <select name="grado_id" id="grado_id" class="form-select" required>
                            <option value="">Seleccione grado</option>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}" {{ (old('grado_id', $video->grado_id) == $grado->id) ? 'selected' : '' }}>{{ $grado->nombre ?? ($grado->descripcion ?? $grado->id) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="seccion_id" class="form-label fw-semibold">Sección</label>
                        <select name="seccion_id" id="seccion_id" class="form-select" required>
                            <option value="">Seleccione sección</option>
                            @foreach($secciones as $seccion)
                                <option value="{{ $seccion->id }}" {{ (old('seccion_id', $video->seccion_id) == $seccion->id) ? 'selected' : '' }}>{{ $seccion->nombre ?? ($seccion->descripcion ?? $seccion->id) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="area" class="form-label fw-semibold">Área</label>
                        <select name="area" id="area" class="form-select" required>
                            <option value="">Seleccione área</option>
                            <option value="matematica" {{ old('area', $video->area) == 'matematica' ? 'selected' : '' }}>Matemática</option>
                            <option value="comunicacion" {{ old('area', $video->area) == 'comunicacion' ? 'selected' : '' }}>Comunicación</option>
                        </select>
                    </div>
                </div>

                <script>
                    // Cargar secciones dinámicamente cuando cambie el grado
                    var seccionesBaseUrl = "{{ url('docente/grados') }}";
                    document.addEventListener('DOMContentLoaded', function(){
                        var gradoSelect = document.getElementById('grado_id');
                        var seccionSelect = document.getElementById('seccion_id');
                        gradoSelect.addEventListener('change', function(){
                            var gradoId = this.value;
                            seccionSelect.innerHTML = '<option value="">Seleccione sección</option>';
                            if (!gradoId) return;
                            fetch(seccionesBaseUrl + '/' + gradoId + '/secciones', {
                                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                                credentials: 'same-origin'
                            })
                            .then(function(res){ if (!res.ok) throw new Error('Error'); return res.json(); })
                            .then(function(data){ if (!Array.isArray(data)) return; data.forEach(function(s){ var opt = document.createElement('option'); opt.value = s.id; opt.textContent = s.nombre || (s.descripcion || s.id); seccionSelect.appendChild(opt); }); })
                            .catch(function(err){ console.error(err); });
                        });
                    });
                </script>

                <script>
                    function mostrarCampoVideo() {
                        var tipo = document.getElementById('tipo_video').value;
                        var campoUrl = document.getElementById('campo_url_video');
                        var campoArchivo = document.getElementById('campo_archivo_video');
                        if (tipo === 'url') {
                            campoUrl.classList.remove('d-none');
                            campoArchivo.classList.add('d-none');
                            var urlInput = document.getElementById('video_url');
                            var archivoInput = document.getElementById('video_archivo');
                            if (urlInput) urlInput.required = true;
                            if (archivoInput) archivoInput.required = false;
                        } else {
                            campoUrl.classList.add('d-none');
                            campoArchivo.classList.remove('d-none');
                            var urlInput2 = document.getElementById('video_url');
                            var archivoInput2 = document.getElementById('video_archivo');
                            if (urlInput2) urlInput2.required = false;
                            if (archivoInput2) archivoInput2.required = true;
                        }
                    }
                    document.addEventListener('DOMContentLoaded', function(){
                        mostrarCampoVideo();
                    });
                </script>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4">Actualizar</button>
                    <a href="{{ route('docente.videos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
