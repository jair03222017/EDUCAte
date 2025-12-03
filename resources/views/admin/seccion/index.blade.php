@extends('layouts.admin')

@section('title', 'Gestión de Secciones')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Secciones</h5>
            <a href="{{ route('admin.seccions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nueva Sección
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Grado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seccions as $seccion)
                        <tr>
                            <td>{{ $seccion->id }}</td>
                            <td>{{ $seccion->nombre }}</td>
                            <td>{{ $seccion->grado ? $seccion->grado->nombre : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.seccions.edit', $seccion) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.seccions.destroy', $seccion) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta sección?')">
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
