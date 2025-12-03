@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Usuarios</h5>
            <div style="display:flex; gap:8px; align-items:center;">
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </a>
                <form action="{{ route('admin.users.createMissing') }}" method="POST" onsubmit="return confirm('Crear usuarios faltantes para alumnos y docentes sin cuenta? Se generarán contraseñas por defecto.')">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Crear usuarios faltantes
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            @if(session('created_details'))
                <?php $details = session('created_details'); ?>
                @php
                    $hasAlumnos = !empty($details['alumnos']) && count($details['alumnos']) > 0;
                    $hasDocentes = !empty($details['docentes']) && count($details['docentes']) > 0;
                @endphp
                @if($hasAlumnos || $hasDocentes)
                    <div class="card mb-3">
                        <div class="card-header">Usuarios creados</div>
                        <div class="card-body">
                            @if($hasAlumnos)
                                <h6>Alumnos</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr><th>ID Alumno</th><th>Nombre</th><th>Email</th><th>Contraseña (temporal)</th></tr>
                                        </thead>
                                        <tbody>
                                        @foreach($details['alumnos'] as $c)
                                            <tr>
                                                <td>{{ $c['alumno_id'] }}</td>
                                                <td>{{ $c['name'] }}</td>
                                                <td>{{ $c['email'] }}</td>
                                                <td>{{ $c['password'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if($hasDocentes)
                                <h6>Docentes</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr><th>ID Docente</th><th>Nombre</th><th>Email</th><th>Contraseña (temporal)</th></tr>
                                        </thead>
                                        <tbody>
                                        @foreach($details['docentes'] as $c)
                                            <tr>
                                                <td>{{ $c['docente_id'] }}</td>
                                                <td>{{ $c['name'] }}</td>
                                                <td>{{ $c['email'] }}</td>
                                                <td>{{ $c['password'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-primary">Administrador</span>
                                @elseif($user->role === 'student')
                                    <span class="badge bg-success">Estudiante</span>
                                @elseif($user->role === 'teacher')
                                    <span class="badge bg-info">Docente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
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