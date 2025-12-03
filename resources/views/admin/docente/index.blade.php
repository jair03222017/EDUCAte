@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Docentes</h5>
            <a href="{{ route('admin.docentes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Docente
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form method="GET" class="mb-3" autocomplete="off">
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
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombres</th>
                            <th>Apellido Paterno</th>
                            <th>Apellido Materno</th>
                            <th>DNI</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($docentes as $docente)
                        <tr>
                            <td>{{ $docente->id }}</td>
                            <td>{{ $docente->nombres }}</td>
                            <td>{{ $docente->apellido_paterno }}</td>
                            <td>{{ $docente->apellido_materno }}</td>
                            <td>{{ $docente->dni }}</td>
                            <td>{{ $docente->email }}</td>
                            <td>{{ $docente->telefono }}</td>
                            
                            <td>
                                <a href="{{ route('admin.docentes.edit', $docente) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.docentes.destroy', $docente) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este docente?')">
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
