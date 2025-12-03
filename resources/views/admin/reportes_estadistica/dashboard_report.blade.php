
@extends('layouts.admin')

@section('title', 'Estadística (Admin)')

@section('content')
<div class="container py-4">
    @push('styles')
    <style>
    .table-estadistica { border-collapse: collapse; }
    .table-estadistica th, .table-estadistica td {
        border: 1px solid #e9ecef;
        padding: .65rem .75rem;
        vertical-align: middle;
    }
    .table-estadistica thead th {
        background-color: #f8f9fa;
        font-weight: 600;
        border-bottom: 2px solid #e9ecef;
    }
    .table-estadistica tbody tr:nth-child(even) td {
        background-color: #fbfdff;
    }
    .table-estadistica tbody tr:hover td {
        background-color: #f1f7ff;
    }
    .table-estadistica .col-acciones { width: 170px; text-align: center; white-space: nowrap; }
    .table-estadistica .btn-sm { padding: .25rem .45rem; }
    .btn-compact { padding: .35rem .6rem; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; }
    .btn-compact i { margin-right: .35rem; }
    .btn-compact.btn-warning { color: #000; }
    .btn-compact.btn-danger { color: #fff; }
    .btn-compact.btn-primary {
        color: #fff;
        background: linear-gradient(90deg, #2b6ef6 0%, #06c6d8 100%) !important;
        border: 0 !important;
        box-shadow: 0 1px 2px rgba(43,110,246,0.15);
    }
    .btn-compact.btn-primary:hover { filter: brightness(0.95); }
    .btn-compact.btn-success { color: #fff; }
    .card .table-responsive { border-radius: 6px; overflow: hidden; }
    </style>
    @endpush

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Notas de Exámenes</h5>
            </div>

            <form method="GET" action="{{ route('admin.reportes.dashboard') }}" class="mb-3" id="filtrosForm">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">Grado</label>
                        <select name="grado_id" id="grado_id" class="form-select filtro-auto">
                            <option value="">Seleccione un grado</option>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}" {{ (isset($grado_id) && $grado_id == $grado->id) ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sección</label>
                        <select name="seccion_id" id="seccion_id" class="form-select filtro-auto" {{ (empty($seccions) || $seccions->count() == 0) ? 'disabled' : '' }}>
                            <option value="">Seleccione una sección</option>
                            @if(isset($seccions) && $seccions->count())
                                @foreach($seccions as $seccion)
                                    <option value="{{ $seccion->id }}" {{ (isset($seccion_id) && $seccion_id == $seccion->id) ? 'selected' : '' }}>{{ $seccion->nombre }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-estadistica align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Módulo</th>
                            <th>Examen</th>
                            <th class="text-center col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($examenes) && $examenes->count())
                            @foreach($examenes as $ex)
                                <tr>
                                    <td>{{ optional($ex->modulo)->titulo ?? '-' }}</td>
                                    <td>{{ $ex->titulo ?? '-' }}</td>
                                    <td class="text-center col-acciones">
                                        <div class="btn-group" role="group" aria-label="Acciones">
                                            <a class="btn btn-sm btn-primary btn-compact" target="_blank" href="{{ route('docente.reportes.examen.show', ['contenido' => $ex->id, 'grado_id' => $grado_id ?? '', 'seccion_id' => $seccion_id ?? '']) }}" title="Ver notas"><i class="fas fa-eye"></i>Ver</a>
                                            <button type="button" class="btn btn-sm btn-success btn-compact ms-1" onclick="openDownloadModalExam({{ $ex->id }}, '{{ addslashes($ex->titulo) }}')"><i class="fas fa-download"></i>Descargar</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="text-center text-muted">No hay exámenes para los filtros seleccionados.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Modal descarga -->
            <div class="modal fade" id="downloadModal" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Descargar resultado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                                <form id="downloadForm" method="POST" action="" target="_blank">
                                @csrf
                                <input type="hidden" name="grado_id" value="{{ $grado_id ?? '' }}">
                                <input type="hidden" name="seccion_id" value="{{ $seccion_id ?? '' }}">
                                <input type="hidden" name="format" id="download_format" value="pdf">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                                <label class="form-label">Opciones de descarga</label>
                                                <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="solo_nota_mayor" id="chk_solo_nota_mayor" value="1">
                                                        <label class="form-check-label" for="chk_solo_nota_mayor">Solo nota mayor por estudiante</label>
                                                </div>
                                                <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="ordenar_por_nota" id="chk_ordenar_por_nota" value="1">
                                                        <label class="form-check-label" for="chk_ordenar_por_nota">Ordenar por nota (descendente)</label>
                                                </div>
                                                <small class="text-muted d-block mt-2">Estas opciones replican los filtros de la vista "Ver notas".</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Descargar</button>
                                    </div>
                                    </form>
                </div>
              </div>
            </div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var grado = document.getElementById('grado_id');
    var seccion = document.getElementById('seccion_id');
    var filtrosForm = document.getElementById('filtrosForm');
    if (grado) grado.addEventListener('change', function(){ if (filtrosForm) filtrosForm.submit(); });
    if (seccion) seccion.addEventListener('change', function(){ if (filtrosForm) filtrosForm.submit(); });

    var modalEl = document.getElementById('downloadModal');
    var downloadModal = null;
    if (typeof bootstrap !== 'undefined' && modalEl) {
        downloadModal = new bootstrap.Modal(modalEl);
    } else if (window.jQuery && modalEl) {
        downloadModal = $(modalEl);
    }

    window.openDownloadModalExam = function(id, examenTitulo) {
        var form = document.getElementById('downloadForm');
        if (form) form.action = '/docente/reportes/examen/' + id + '/download';
        var g = document.querySelector('input[name="grado_id"]');
        var s = document.querySelector('input[name="seccion_id"]');
        if (g) g.value = '{{ $grado_id ?? '' }}';
        if (s) s.value = '{{ $seccion_id ?? '' }}';
        if (downloadModal) {
            if (typeof downloadModal.show === 'function') {
                downloadModal.show();
            } else if (window.jQuery && $(modalEl).modal) {
                $(modalEl).modal('show');
            }
        } else {
            alert('No se puede mostrar el modal de descarga porque Bootstrap no está cargado.');
        }
    };
});
</script>
@endpush

            <div class="mt-3">
                {{-- No paginación para exámenes, si la quieres puedo añadirla --}}
            </div>
        </div>
    </div>
</div>
@endsection
