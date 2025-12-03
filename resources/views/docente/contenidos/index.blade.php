@extends('layouts.docente')

@section('title', 'Gestión de Contenidos')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Contenidos</h1>
        <a href="{{ route('docente.contenidos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Contenido
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm overflow-hidden rounded bg-white" style="border-radius: 1.25rem; overflow: hidden; background-color: #ffffff;">
        <div class="card-body p-3">
            <div class="table-responsive" style="overflow-x: auto;">
                <style>
                    .contenidos-table {
                        width: 100%;
                        table-layout: fixed;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    .contenidos-table thead th {
                        background-color: #f8f9fa;
                        border-bottom: 2px solid #dee2e6;
                        padding: 0.75rem;
                        font-weight: 600;
                        vertical-align: middle;
                        position: sticky;
                        top: 0;
                        z-index: 10;
                    }
                    .col-id { width: 8%; min-width: 60px; text-align:left; padding-left:1rem; }
                    .col-titulo { width: 36%; min-width: 160px; text-align:left; padding-left:1rem; }
                    .col-modulo { width: 24%; min-width: 140px; text-align:left; padding-left:1rem; }
                    .col-tipo { width: 12%; min-width: 90px; text-align:center; padding:0.75rem; }
                    .col-orden { width: 8%; min-width:70px; text-align:center; }
                    .col-estado { width: 8%; min-width:70px; text-align:center; }
                    .col-acciones { width: 12%; min-width:110px; text-align:right; padding-right:1rem; }

                    .contenidos-table tbody td { padding:0.75rem; vertical-align: middle; border-bottom:1px solid #dee2e6; height:60px; max-height:80px; overflow:hidden; }

                    .col-id .cell-content, .col-titulo .cell-content, .col-modulo .cell-content { display:flex; align-items:center; min-height:40px; max-height:60px; overflow:hidden; justify-content:flex-start; }
                    .col-estado .cell-content { display:flex; align-items:center; justify-content:center; overflow:visible; }
                    .estado-toggle { min-width:38px; min-height:34px; display:inline-flex; align-items:center; justify-content:center; }
                    .col-tipo .cell-content, .col-orden .cell-content { display:flex; align-items:center; justify-content:center; min-height:40px; max-height:60px; }
                    .col-acciones .cell-content { display:flex; align-items:center; justify-content:flex-end; min-height:40px; max-height:60px; gap:0.5rem; padding-right:0.5rem; }

                    .text-cell { white-space: nowrap; overflow:hidden; text-overflow:ellipsis; line-height:1.4; width:100%; }
                    .col-titulo .text-cell { white-space: normal; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden; max-height:2.8em; }

                    .badge-cell { display:inline-block; }
                    .btn-compact { padding:0.3rem 0.6rem; font-size:0.8rem; white-space:nowrap; }

                    .table-responsive { max-height:70vh; overflow-y:auto; }
                </style>

                <table class="table table-striped contenidos-table">
                    <thead class="table-light">
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-titulo">Título</th>
                            <th class="col-modulo">Módulo</th>
                            <th class="col-tipo">Tipo</th>
                            <th class="col-orden">Orden</th>
                            <th class="col-orden">Estado</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contenidos as $contenido)
                        <tr>
                            <td class="col-id"><div class="cell-content"><div class="text-cell" title="{{ $contenido->id }}">{{ $contenido->id }}</div></div></td>
                            <td class="col-titulo"><div class="cell-content"><div class="text-cell" title="{{ $contenido->titulo }}">{{ $contenido->titulo }}</div></div></td>
                            <td class="col-modulo"><div class="cell-content"><div class="text-cell" title="{{ optional($contenido->modulo)->titulo }}">{{ optional($contenido->modulo)->titulo }}</div></div></td>
                            <td class="col-tipo"><div class="cell-content"><span class="badge bg-{{ $contenido->tipo === 'teoria' ? 'info' : 'warning' }} badge-cell">{{ ucfirst($contenido->tipo) }}</span></div></td>
                            <td class="col-orden"><div class="cell-content"><div class="text-cell" title="{{ $contenido->orden }}">{{ $contenido->orden }}</div></div></td>
                            <td class="col-estado"><div class="cell-content">
                                <form class="d-inline estado-form" data-id="{{ $contenido->id }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" class="btn btn-sm btn-outline-secondary estado-toggle" data-id="{{ $contenido->id }}" data-estado="{{ $contenido->estado }}" data-url="{{ url('/docente/contenidos/' . $contenido->id . '/estado') }}" aria-label="Cambiar estado">
                                        @if($contenido->estado === 'visible')
                                            <i class="fas fa-eye" title="Visible"></i>
                                        @else
                                            <i class="fas fa-lock" title="Oculto"></i>
                                        @endif
                                    </button>
                                </form>
                            </div></td>
                            <td class="col-acciones"><div class="cell-content">
                                <a href="{{ route('docente.contenidos.edit', $contenido) }}" class="btn btn-sm btn-warning btn-compact me-1"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('docente.contenidos.destroy', $contenido) }}" method="POST" class="action-form d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-compact" onclick="return confirm('¿Estás seguro de eliminar este contenido?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </div></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handler para botones de estado (toggle)
        document.querySelectorAll('.estado-toggle').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                const id = this.getAttribute('data-id');
                const current = this.getAttribute('data-estado') || 'visible';
                const newEstado = current === 'visible' ? 'oculto' : 'visible';
                const token = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '{{ csrf_token() }}';
                const button = this;
                const url = this.getAttribute('data-url') || (`{{ url('/docente/contenidos') }}/${id}/estado`);

                // Enviar PATCH (incluir cookies/credenciales y X-Requested-With)
                fetch(url, {
                    method: 'PATCH',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ estado: newEstado })
                }).then(async response => {
                    let data = null;
                    try { data = await response.json(); } catch(e) { /* ignore parse error */ }
                    if (response.ok && data && data.success === true) {
                        // Actualizar icono y atributo
                        button.setAttribute('data-estado', data.estado);
                        if (data.estado === 'visible') {
                            button.innerHTML = '<i class="fas fa-eye" title="Visible"></i>';
                        } else {
                            button.innerHTML = '<i class="fas fa-lock" title="Oculto"></i>';
                        }
                    } else {
                        console.error('Update estado failed', response.status, data);
                        alert('No se pudo actualizar el estado. Revisa la consola del navegador para más detalles.');
                    }
                }).catch(err => {
                    console.error('Error updating estado', err);
                    alert('Error al actualizar estado');
                });
            });
        });
    });
</script>
@endpush