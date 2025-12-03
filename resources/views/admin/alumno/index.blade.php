@extends('layouts.admin')

@section('title', 'Gestión de Alumnos')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Alumnos</h5>
            <div class="d-flex align-items-center" style="gap:8px;">
                <a href="{{ route('admin.alumnos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Alumno
                </a>

                {{-- Botón único para abrir modal de importación CSV --}}
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                    <i class="fas fa-file-csv"></i> Importar CSV
                </button>
            </div>
        </div>
        <div class="card-body">
            {{-- Modal para importar CSV --}}
            <div class="modal fade" id="importCsvModal" tabindex="-1" aria-labelledby="importCsvModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="importCsvModalLabel">Importar Alumnos (CSV)</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <form action="{{ route('admin.alumnos.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-2">
                                    <label for="import_file" class="form-label">Archivo CSV</label>
                                    <input type="file" id="import_file" name="file" accept=".csv" class="form-control" required>
                                    <div class="form-text">Encabezado: nombres,apellido_paterno,apellido_materno,dni,grado,seccion,nivel (opcional). Se permiten también grado_id y seccion_id.</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-success">Subir</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- Filtros --}}
            <form method="GET" class="mb-3" id="filtrosForm" autocomplete="off">
                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <select name="nivel" class="form-select filtro-auto" id="nivel">
                            <option value="">Todos los niveles</option>
                            <option value="inicial" {{ request('nivel') == 'inicial' ? 'selected' : '' }}>Inicial</option>
                            <option value="primaria" {{ request('nivel') == 'primaria' ? 'selected' : '' }}>Primaria</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="grado_id" class="form-select filtro-auto" id="grado_id">
                            <option value="">Todos los grados</option>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}" data-nivel="{{ $grado->nivel }}" 
                                    {{ request('grado_id') == $grado->id ? 'selected' : '' }}>
                                    {{ $grado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="seccion_id" class="form-select filtro-auto" id="seccion_id">
                            <option value="">Todas las secciones</option>
                            @foreach($seccions as $seccion)
                                <option value="{{ $seccion->id }}" data-grado="{{ $seccion->grado_id }}" 
                                    {{ request('seccion_id') == $seccion->id ? 'selected' : '' }}>
                                    {{ $seccion->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                </div>
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <input type="text" name="nombres" class="form-control" placeholder="Buscar nombres" value="{{ request('nombres') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="apellido_paterno" class="form-control" placeholder="Buscar apellido paterno" value="{{ request('apellido_paterno') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="apellido_materno" class="form-control" placeholder="Buscar apellido materno" value="{{ request('apellido_materno') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="dni" class="form-control" placeholder="Buscar DNI" value="{{ request('dni') }}">
                    </div>
                    <div class="col-md-1 d-flex align-items-center">
                        <button type="submit" class="btn btn-sm btn-primary w-100" title="Buscar">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Scripts para filtros dinámicos --}}
            <script>
                function filtrarGradosPorNivel() {
                    var nivel = document.querySelector('select[name="nivel"]').value;
                    var gradoSelect = document.getElementById('grado_id');
                    Array.from(gradoSelect.options).forEach(function(option) {
                        if (!option.value) return option.style.display = '';
                        option.style.display = (nivel === '' || option.getAttribute('data-nivel') === nivel) ? '' : 'none';
                    });
                    if (gradoSelect.selectedOptions.length && gradoSelect.selectedOptions[0].style.display === 'none') {
                        gradoSelect.value = '';
                    }
                }

                function filtrarSeccionesPorGrado() {
                    var gradoId = document.getElementById('grado_id').value;
                    var seccionSelect = document.getElementById('seccion_id');
                    Array.from(seccionSelect.options).forEach(function(option) {
                        if (!option.value) return option.style.display = '';
                        option.style.display = (gradoId === '' || option.getAttribute('data-grado') === gradoId) ? '' : 'none';
                    });
                    if (seccionSelect.selectedOptions.length && seccionSelect.selectedOptions[0].style.display === 'none') {
                        seccionSelect.value = '';
                    }
                }

                document.getElementById('nivel').addEventListener('change', function() {
                    filtrarGradosPorNivel();
                    filtrarSeccionesPorGrado();
                });
                document.getElementById('grado_id').addEventListener('change', filtrarSeccionesPorGrado);

                // Inicializar al cargar
                filtrarGradosPorNivel();
                filtrarSeccionesPorGrado();

                // Envío automático al cambiar filtros
                document.querySelectorAll('.filtro-auto').forEach(function(select) {
                    select.addEventListener('change', function() {
                        document.getElementById('filtrosForm').submit();
                    });
                });
            </script>

            {{-- Mensaje de éxito --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('import_errors'))
                <div class="alert alert-warning">
                    <strong>Algunos registros no se importaron:</strong>
                    <ul class="mb-0">
                        @foreach(session('import_errors') as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tabla de alumnos --}}
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombres</th>
                            <th>Apellido Paterno</th>
                            <th>Apellido Materno</th>
                            <th>DNI</th>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Nivel</th>
                            
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alumnos as $alumno)
                        <tr>
                            <td>{{ $alumno->id }}</td>
                            <td>{{ $alumno->nombres }}</td>
                            <td>{{ $alumno->apellido_paterno }}</td>
                            <td>{{ $alumno->apellido_materno }}</td>
                            <td>{{ $alumno->dni }}</td>
                            <td>{{ $alumno->grado ? $alumno->grado->nombre : '-' }}</td>
                            <td>{{ $alumno->seccion ? $alumno->seccion->nombre : '-' }}</td>
                            <td>{{ $alumno->nivel }}</td>
                            
                            <td>
                                <a href="{{ route('admin.alumnos.edit', $alumno) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.alumnos.destroy', $alumno) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este alumno?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
