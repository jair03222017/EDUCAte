@extends('layouts.docente')

@section('title', 'Gestión de Módulos')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Módulos</h1>
        <a href="{{ route('docente.modulos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Módulo
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm overflow-hidden rounded bg-white" style="border-radius: 1.25rem; overflow: hidden; background-color: #ffffff;">
        <div class="card-body p-3">
            <div class="table-responsive" style="overflow-x: auto;">
                <style>
                    .modulos-table {
                        width: 100%;
                        table-layout: fixed;
                        border-collapse: collapse;
                        margin: 0;
                    }
                    .modulos-table thead th {
                        background-color: #f8f9fa;
                        border-bottom: 2px solid #dee2e6;
                        padding: 0.75rem;
                        font-weight: 600;
                        vertical-align: middle;
                        position: sticky;
                        top: 0;
                        z-index: 10;
                    }
                    .col-id { width: 8%; min-width: 60px; text-align: left; padding-left: 1rem; }
                    .col-titulo { width: 40%; min-width: 180px; text-align: left; padding-left: 1rem; }
                    .col-materia { width: 28%; min-width: 140px; text-align: left; padding-left: 1rem; }
                    .col-orden { width: 12%; min-width: 80px; text-align: center; padding: 0.75rem; }
                    .col-acciones { width: 12%; min-width: 120px; text-align: right; padding-right: 1rem; }

                    .modulos-table tbody td { padding: 0.75rem; vertical-align: middle; border-bottom: 1px solid #dee2e6; height: 60px; max-height: 80px; overflow: hidden; }

                    .col-id .cell-content, .col-titulo .cell-content, .col-materia .cell-content { display:flex; align-items:center; min-height:40px; max-height:60px; overflow:hidden; justify-content:flex-start; }
                    .col-orden .cell-content { display:flex; align-items:center; justify-content:center; min-height:40px; max-height:60px; }
                    .col-acciones .cell-content { display:flex; align-items:center; justify-content:flex-end; min-height:40px; max-height:60px; gap:0.5rem; padding-right:0.5rem; }

                    .text-cell { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height:1.4; width:100%; }
                    .col-titulo .text-cell { white-space: normal; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden; text-overflow:ellipsis; max-height:2.8em; }

                    .btn-compact { padding:0.3rem 0.6rem; font-size:0.8rem; white-space:nowrap; }

                    @media (max-width: 992px) {
                        .modulos-table tbody td { height:55px; padding:0.6rem; }
                    }

                    .table-responsive { max-height: 70vh; overflow-y: auto; }
                </style>

                <table class="table table-striped modulos-table">
                    <thead class="table-light">
                        <tr>
                            <th class="col-id">ID</th>
                            <th class="col-titulo">Título</th>
                            <th class="col-materia">Materia</th>
                            <th class="col-orden">Orden</th>
                            <th class="col-acciones">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($modulos as $modulo)
                        <tr>
                            <td class="col-id"><div class="cell-content"><div class="text-cell" title="{{ $modulo->id }}">{{ $modulo->id }}</div></div></td>
                            <td class="col-titulo"><div class="cell-content"><div class="text-cell" title="{{ $modulo->titulo }}">{{ $modulo->titulo }}</div></div></td>
                            <td class="col-materia"><div class="cell-content"><div class="text-cell" title="{{ optional($modulo->materia)->nombre }}">{{ optional($modulo->materia)->nombre }}</div></div></td>
                            <td class="col-orden"><div class="cell-content"><div class="text-cell" title="{{ $modulo->orden }}">{{ $modulo->orden }}</div></div></td>
                            <td class="col-acciones"><div class="cell-content">
                                <a href="{{ route('docente.modulos.edit', $modulo) }}" class="btn btn-sm btn-warning btn-compact me-1"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('docente.modulos.destroy', $modulo) }}" method="POST" class="action-form d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-compact" onclick="return confirm('¿Estás seguro de eliminar este módulo?')"><i class="fas fa-trash"></i></button>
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