@extends('layouts.docente')

@section('title', 'Gestión de Materias')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Materias</h1>
        <a href="{{ route('docente.materias.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Materia
        </a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow-sm overflow-hidden rounded bg-white" style="border-radius: 1.25rem; overflow: hidden; background-color: #ffffff;">
        <div class="card-body p-3">
            <div class="table-responsive" style="overflow-x: auto;">
                <style>
                    /* Tabla con estructura fija y alineación perfecta */
                    .materias-table {
                        width: 100%;
                        table-layout: fixed;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    
                    /* Encabezados con alineación específica */
                    .materias-table thead th {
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
                    .col-id {
                        width: 10%;
                        min-width: 80px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-nombre {
                        width: 40%;
                        min-width: 200px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-grado {
                        width: 12%;
                        min-width: 100px;
                        text-align: left;
                        padding-left: 1rem;
                    }

                    .col-seccion {
                        width: 12%;
                        min-width: 100px;
                        text-align: left;
                        padding-left: 1rem;
                    }
                    
                    .col-tipo {
                        width: 20%;
                        min-width: 120px;
                        text-align: center;
                        padding: 0.75rem;
                    }
                    
                    .col-acciones {
                        width: 30%;
                        min-width: 150px;
                        text-align: right;
                        padding-right: 1rem;
                    }
                    
                    /* Celdas con altura consistente y alineación específica */
                    .materias-table tbody td {
                        padding: 0.75rem;
                        vertical-align: middle;
                        border-bottom: 1px solid #dee2e6;
                        height: 60px;
                        max-height: 80px;
                        overflow: hidden;
                    }
                    
                    /* Contenedor interno para celdas - alineación específica */
                    .col-id .cell-content,
                    .col-nombre .cell-content {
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
                    
                    /* Columna nombre permite 2 líneas */
                    .col-nombre .text-cell {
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
                    
                    /* Formulario inline para acciones */
                    .action-form {
                        display: inline;
                        margin: 0;
                    }
                    
                    /* Efecto hover para filas */
                    .materias-table tbody tr:hover {
                        background-color: #f8f9fa;
                    }
                    
                    /* Responsive para tablets */
                    @media (max-width: 992px) {
                        .materias-table tbody td {
                            height: 55px;
                            padding: 0.6rem;
                        }
                        
                        .col-id { width: 10%; min-width: 70px; }
                        .col-nombre { width: 30%; min-width: 160px; }
                        .col-grado { width: 12%; min-width: 90px; }
                        .col-seccion { width: 12%; min-width: 90px; }
                        .col-tipo { width: 18%; min-width: 100px; }
                        .col-acciones { width: 18%; min-width: 140px; }
                        
                        .col-id,
                        .col-nombre {
                            padding-left: 0.75rem;
                        }
                        
                        .col-acciones {
                            padding-right: 0.75rem;
                        }
                    }
                    
                    /* Responsive para móviles */
                    @media (max-width: 768px) {
                        .materias-table {
                            font-size: 0.8rem;
                        }
                        
                        .materias-table thead th,
                        .materias-table tbody td {
                            padding: 0.5rem 0.3rem;
                        }
                        
                        .materias-table tbody td {
                            height: 50px;
                        }
                        
                        .col-id { width: 12%; min-width: 60px; }
                        .col-nombre { width: 30%; min-width: 140px; }
                        .col-grado { width: 12%; min-width: 80px; }
                        .col-seccion { width: 12%; min-width: 80px; }
                        .col-tipo { width: 18%; min-width: 90px; }
                        .col-acciones { width: 16%; min-width: 120px; }
                        
                        .col-id,
                        .col-nombre {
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

                <table class="table table-striped materias-table">
                    <thead class="table-light">
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-nombre">Nombre</th>
                            <th class="col-grado">Grado</th>
                            <th class="col-seccion">Sección</th>
                            <th class="col-tipo">Tipo</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materias as $materia)
                        <tr>
                            <td class="col-id">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ $materia->id }}">
                                        {{ $materia->id }}
                                    </div>
                                </div>
                            </td>
                            <td class="col-nombre">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ $materia->nombre }}">
                                        {{ $materia->nombre }}
                                    </div>
                                </div>
                            </td>
                            <td class="col-grado">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ $materia->grado?->nombre ?? '-' }}">
                                        {{ $materia->grado?->nombre ?? '-' }}
                                    </div>
                                </div>
                            </td>

                            <td class="col-seccion">
                                <div class="cell-content">
                                    <div class="text-cell" title="{{ $materia->seccion?->nombre ?? '-' }}">
                                        {{ $materia->seccion?->nombre ?? '-' }}
                                    </div>
                                </div>
                            </td>

                            <td class="col-tipo">
                                <div class="cell-content">
                                    <span class="badge bg-{{ $materia->tipo === 'matematica' ? 'primary' : 'success' }} badge-cell">
                                        @if($materia->tipo === 'matematica')
                                            Matemáticas
                                        @else
                                            Comunicación
                                        @endif
                                    </span>
                                </div>
                            </td>
                            <td class="col-acciones">
                                <div class="cell-content">
                                    <a href="{{ route('docente.materias.edit', $materia) }}" class="btn btn-sm btn-warning btn-compact">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('docente.materias.destroy', $materia) }}" method="POST" class="action-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-compact" 
                                            onclick="return confirm('¿Estás seguro de eliminar esta materia?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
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