@extends('layouts.docente')

@section('title', 'Base de datos de Contenidos')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Base de datos</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="overflow-x: auto;">
                <style>
                    /* Tabla con estructura fija y alineación perfecta */
                    .base-datos-table {
                        width: 100%;
                        table-layout: fixed;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    
                    /* Encabezados con alineación específica */
                    .base-datos-table thead th {
                        background-color: #f8f9fa;
                        border-bottom: 2px solid #dee2e6;
                        padding: 0.75rem;
                        font-weight: 600;
                        vertical-align: middle;
                        position: sticky;
                        top: 0;
                        z-index: 10;
                    }
                    
                    /* Alineación específica para cada encabezado */
                    .col-materia {
                        width: 15%;
                        min-width: 120px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-modulo {
                        width: 20%;
                        min-width: 150px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-contenido {
                        width: 35%;
                        min-width: 200px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-tipo {
                        width: 10%;
                        min-width: 100px;
                        text-align: center;
                        padding: 0.75rem;
                    }
                    
                    .col-acciones {
                        width: 20%;
                        min-width: 180px;
                        text-align: right;
                        padding-right: 1rem;
                    }
                    
                    /* Celdas con altura consistente y alineación específica */
                    .base-datos-table tbody td {
                        padding: 0.75rem;
                        vertical-align: middle;
                        border-bottom: 1px solid #dee2e6;
                        height: 60px;
                        max-height: 80px;
                        overflow: hidden;
                    }
                    
                    /* Contenedor interno para celdas - alineación específica */
                    .col-materia .cell-content,
                    .col-modulo .cell-content,
                    .col-contenido .cell-content {
                        display: flex;
                        align-items: center;
                        min-height: 40px;
                        max-height: 60px;
                        overflow: hidden;
                        justify-content: flex-start;
                        text-align: left;
                    }
                    
                    .col-tipo .cell-content {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        min-height: 40px;
                        max-height: 60px;
                        text-align: center;
                    }
                    
                    .col-acciones .cell-content {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        min-height: 40px;
                        max-height: 60px;
                        gap: 0.5rem;
                        padding-right: 0.5rem;
                    }
                    
                    /* Manejo de texto en todas las celdas */
                    .text-cell {
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        line-height: 1.4;
                        width: 100%;
                    }
                    
                    /* Solo la columna de contenido permite 2 líneas */
                    .col-contenido .text-cell {
                        white-space: normal;
                        display: -webkit-box;
                        -webkit-box-orient: vertical;
                        -webkit-line-clamp: 2;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        line-height: 1.4;
                        max-height: 2.8em;
                    }
                    
                    /* Badges centrados */
                    .badge-cell {
                        display: inline-block;
                    }
                    
                    /* Botones compactos */
                    .btn-compact {
                        padding: 0.3rem 0.6rem;
                        font-size: 0.8rem;
                        white-space: nowrap;
                        flex-shrink: 0;
                    }
                    
                    /* Efecto hover para filas */
                    .base-datos-table tbody tr:hover {
                        background-color: #f8f9fa;
                    }
                    
                    /* Responsive para tablets */
                    @media (max-width: 992px) {
                        .base-datos-table tbody td {
                            height: 55px;
                            padding: 0.6rem;
                        }
                        
                        .col-materia { width: 15%; min-width: 100px; }
                        .col-modulo { width: 18%; min-width: 120px; }
                        .col-contenido { width: 32%; min-width: 150px; }
                        .col-tipo { width: 10%; min-width: 80px; }
                        .col-acciones { width: 25%; min-width: 150px; }
                        
                        .col-materia,
                        .col-modulo,
                        .col-contenido {
                            padding-left: 0.75rem;
                        }
                        
                        .col-acciones {
                            padding-right: 0.75rem;
                        }
                    }
                    
                    /* Responsive para móviles */
                    @media (max-width: 768px) {
                        .base-datos-table {
                            font-size: 0.8rem;
                        }
                        
                        .base-datos-table thead th,
                        .base-datos-table tbody td {
                            padding: 0.5rem 0.3rem;
                        }
                        
                        .base-datos-table tbody td {
                            height: 50px;
                        }
                        
                        .col-materia { width: 18%; min-width: 80px; }
                        .col-modulo { width: 20%; min-width: 90px; }
                        .col-contenido { width: 30%; min-width: 120px; }
                        .col-tipo { width: 12%; min-width: 70px; }
                        .col-acciones { width: 20%; min-width: 130px; }
                        
                        .col-materia,
                        .col-modulo,
                        .col-contenido {
                            padding-left: 0.5rem;
                        }
                        
                        .col-acciones {
                            padding-right: 0.5rem;
                        }
                        
                        .btn-compact {
                            padding: 0.25rem 0.4rem;
                            font-size: 0.75rem;
                        }
                        
                        .cell-content {
                            min-height: 35px;
                            max-height: 45px;
                        }
                        
                        .col-acciones .cell-content {
                            gap: 0.25rem;
                            padding-right: 0.25rem;
                        }
                    }
                    
                    /* Scroll suave para tablas muy largas */
                    .table-responsive {
                        max-height: 70vh;
                        overflow-y: auto;
                    }
                </style>

                <table class="table table-striped base-datos-table">
                    <thead class="table-light">
                        <tr>
                            <th class="col-materia">Materia</th>
                            <th class="col-modulo">Módulo</th>
                            <th class="col-contenido">Contenido</th>
                            <th class="col-tipo">Tipo</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contenidos as $contenido)
                        <tr>
                            <td class="col-materia">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ optional(optional($contenido->modulo)->materia)->nombre ?? '' }}">
                                        {{ optional(optional($contenido->modulo)->materia)->nombre ?? '—' }}
                                    </div>
                                </div>
                            </td>
                            <td class="col-modulo">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ optional($contenido->modulo)->titulo ?? '' }}">
                                        {{ optional($contenido->modulo)->titulo ?? '—' }}
                                    </div>
                                </div>
                            </td>
                            <td class="col-contenido">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ $contenido->titulo }}">
                                        {{ $contenido->titulo }}
                                    </div>
                                </div>
                            </td>
                            <td class="col-tipo">
                                <div class="cell-content">
                                    <span class="badge bg-{{ $contenido->tipo === 'teoria' ? 'info' : 'warning' }} badge-cell">
                                        {{ ucfirst($contenido->tipo) }}
                                    </span>
                                </div>
                            </td>
                            <td class="col-acciones">
                                <div class="cell-content">
                                    <a href="{{ route('docente.base_datos.show', $contenido) }}" target="_blank" class="btn btn-sm btn-primary btn-compact">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <button class="btn btn-sm btn-primary btn-compact usar-contenido" data-id="{{ $contenido->id }}" data-titulo="{{ $contenido->titulo }}">
                                        <i class="fas fa-plus"></i> Usar
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 p-3">
                {{ $contenidos->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Asignar -->
<div class="modal fade" id="modalAsignar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Asignar contenido: <span id="modalTitulo"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="formAsignar">
            @csrf
            <input type="hidden" name="contenido_id" id="contenido_id">
            <div class="mb-3">
                <label for="modulo_id" class="form-label">Agregar a mi módulo</label>
                <select name="modulo_id" id="modulo_id" class="form-select">
                    <option value="">-- Seleccionar módulo propio --</option>
                    @if(isset($misModulos))
                        @foreach($misModulos as $m)
                            <option value="{{ $m->id }}">{{ optional($m->materia)->nombre }} / {{ $m->titulo }}</option>
                        @endforeach
                    @endif
                </select>
                <small class="text-muted">El contenido será copiado a ese módulo y quedará disponible en su lista de contenidos.</small>
            </div>
        </form>
        <div id="asignarAlert" class="alert d-none" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnGuardarAsignacion">Agregar a mi módulo</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modalEl = document.getElementById('modalAsignar');
    var modal = null;
    if (modalEl && window.bootstrap && typeof bootstrap.Modal === 'function') {
        modal = new bootstrap.Modal(modalEl);
    } else if (!modalEl) {
        console.warn('Modal element #modalAsignar no encontrado en el DOM.');
    }

    // Safe helper to get element by id
    function $id(name) { return document.getElementById(name); }

    // Get or create the asignarAlert element inside the modal body
    function getOrCreateAlert() {
        var alertEl = $id('asignarAlert');
        if (alertEl) return alertEl;
        // try to create it inside the modal body
        if (!modalEl) return null;
        var body = modalEl.querySelector('.modal-body');
        if (!body) return null;
        alertEl = document.createElement('div');
        alertEl.id = 'asignarAlert';
        alertEl.className = 'alert d-none';
        alertEl.setAttribute('role', 'alert');
        body.appendChild(alertEl);
        return alertEl;
    }

    var lastOpener = null;
    document.querySelectorAll('.usar-contenido').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            var titulo = this.getAttribute('data-titulo');

            // store opener to return focus later
            lastOpener = this;

            var contenidoInput = $id('contenido_id');
            if (contenidoInput) contenidoInput.value = id;

            var modalTituloEl = $id('modalTitulo');
            if (modalTituloEl) modalTituloEl.textContent = titulo;

            var asignarAlertEl = getOrCreateAlert();
            if (asignarAlertEl) asignarAlertEl.classList.add('d-none');

            var moduloSelect = $id('modulo_id');
            if (moduloSelect) moduloSelect.value = '';

            if (modal) {
                modal.show();
            } else if (modalEl) {
                // If bootstrap exists but modal wasn't instantiated for some reason, try a fallback
                try {
                    var tryModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    tryModal.show();
                } catch (e) {
                    console.error('No se pudo abrir el modal:', e);
                }
            }
        });
    });

    var btnGuardar = $id('btnGuardarAsignacion');
    if (btnGuardar) {
        btnGuardar.addEventListener('click', function() {
            var form = $id('formAsignar');
            if (!form) return console.warn('formAsignar no encontrado');
            var data = new FormData(form);
            fetch('{{ route('docente.base_datos.usar') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : ''
                },
                body: data
            }).then(function(res) {
                return res.json().then(function(body) { 
                    return {status: res.status, body: body}; 
                });
            }).then(function(result) {
                var alertEl = getOrCreateAlert();
                if (!alertEl) return console.warn('No se pudo encontrar ni crear asignarAlert para mostrar el resultado');

                if (result.status === 200) {
                    alertEl.className = 'alert alert-success';
                    alertEl.textContent = result.body.message || 'Agregado correctamente a su módulo.';
                    alertEl.classList.remove('d-none');

                    setTimeout(function() {
                        // Move focus out of the modal before hiding to avoid aria-hidden focus warning
                        try {
                            if (lastOpener && typeof lastOpener.focus === 'function') {
                                lastOpener.focus();
                            } else if (document.activeElement && typeof document.activeElement.blur === 'function') {
                                document.activeElement.blur();
                            }
                        } catch (e) {
                            // ignore
                        }

                        if (modal) modal.hide();
                    }, 2000);
                } else {
                    alertEl.className = 'alert alert-danger';
                    alertEl.textContent = (result.body && result.body.message) ? result.body.message : 'Error al agregar.';
                    alertEl.classList.remove('d-none');
                }
            }).catch(function(err) {
                var alertEl = getOrCreateAlert();
                if (!alertEl) return console.error('No se pudo encontrar ni crear asignarAlert en catch', err);
                alertEl.className = 'alert alert-danger';
                alertEl.textContent = 'Error de red al intentar agregar.';
                alertEl.classList.remove('d-none');
            });
        });
    }
});
</script>
@endpush