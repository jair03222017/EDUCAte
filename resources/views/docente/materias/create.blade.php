@extends('layouts.docente')

@section('title', 'Crear Nueva Materia')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nueva Materia</h1>
        <a href="{{ route('docente.materias.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>¡Ups! Hubo algunos problemas con tu entrada:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('docente.materias.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="matematica">Matemáticas</option>
                            <option value="comunicacion">Comunicación</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="grado_id" class="form-label">Grado</label>
                        <select class="form-select" id="grado_id" name="grado_id" required>
                            <option value="">Seleccione un grado</option>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}">{{ $grado->nombre ?? (isset($grado->descripcion) ? $grado->descripcion : $grado->id) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="seccion_id" class="form-label">Sección</label>
                        {{-- Inicialmente no mostramos opciones de sección; se cargarán cuando se seleccione grado --}}
                        <select class="form-select" id="seccion_id" name="seccion_id" required>
                            <option value="">Seleccione una sección</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tipo de Imagen</label>
                        <select class="form-select" id="tipo_imagen" name="tipo_imagen" required onchange="mostrarCampoImagen()">
                            <option value="url">URL</option>
                            <option value="archivo">Archivo</option>
                        </select>
                    </div>
                    <div class="col-md-8" id="campo_url_imagen">
                        <label for="imagen" class="form-label">URL de la Imagen</label>
                        <input type="text" class="form-control" id="imagen" name="imagen">
                    </div>
                    <div class="col-md-8 d-none" id="campo_archivo_imagen">
                        <label for="imagen_archivo" class="form-label">Subir Imagen</label>
                        <input type="file" class="form-control" id="imagen_archivo" name="imagen_archivo" accept="image/*">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Crear Materia</button>
            </form>
            <script>
                // URL base para pedir secciones por grado (ej: /docente/grados/{grado}/secciones)
                var seccionesBaseUrl = "{{ url('docente/grados') }}";

                function cargarSeccionesPorGrado(gradoId) {
                    var seccionSelect = document.getElementById('seccion_id');
                    // limpiar opciones excepto la primera
                    seccionSelect.innerHTML = '<option value="">Seleccione una sección</option>';
                    if (!gradoId) {
                        return;
                    }
                    fetch(seccionesBaseUrl + '/' + gradoId + '/secciones', {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    })
                    .then(function(response) {
                        if (!response.ok) throw new Error('Error al obtener secciones');
                        return response.json();
                    })
                    .then(function(data) {
                        if (!Array.isArray(data)) return;
                        data.forEach(function(seccion) {
                            var opt = document.createElement('option');
                            opt.value = seccion.id;
                            opt.textContent = seccion.nombre || (seccion.descripcion || seccion.id);
                            seccionSelect.appendChild(opt);
                        });
                    })
                    .catch(function(err) {
                        console.error(err);
                    });
                }

                function mostrarCampoImagen() {
                    var tipo = document.getElementById('tipo_imagen').value;
                    var campoUrl = document.getElementById('campo_url_imagen');
                    var campoArchivo = document.getElementById('campo_archivo_imagen');
                    if (tipo === 'url') {
                        campoUrl.classList.remove('d-none');
                        campoArchivo.classList.add('d-none');
                        document.getElementById('imagen').required = true;
                        document.getElementById('imagen_archivo').required = false;
                    } else {
                        campoUrl.classList.add('d-none');
                        campoArchivo.classList.remove('d-none');
                        document.getElementById('imagen').required = false;
                        document.getElementById('imagen_archivo').required = true;
                    }
                }
                document.addEventListener('DOMContentLoaded', function() {
                    mostrarCampoImagen();
                    // Al cargar la página, mantener la lista de secciones vacía hasta seleccionar grado
                    var gradoSelect = document.getElementById('grado_id');
                    var seccionSelect = document.getElementById('seccion_id');
                    // Si el select de grado cambia, cargar secciones correspondientes al docente
                    gradoSelect.addEventListener('change', function() {
                        cargarSeccionesPorGrado(this.value);
                    });
                    // Si hubiera un valor por defecto (no típico en create), cargarlo
                    if (gradoSelect.value) {
                        cargarSeccionesPorGrado(gradoSelect.value);
                    } else {
                        // asegurar que no haya opciones previas
                        seccionSelect.innerHTML = '<option value="">Seleccione una sección</option>';
                    }
                });
            </script>
        </div>
    </div>
</div>
@endsection