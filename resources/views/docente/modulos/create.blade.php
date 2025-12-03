@extends('layouts.docente')

@section('title', 'Crear Nuevo Módulo')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nuevo Módulo</h1>
        <a href="{{ route('docente.modulos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('docente.modulos.store') }}">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="mb-3">
                    <label for="materia_id" class="form-label">Materia</label>
                    <select class="form-select" id="materia_id" name="materia_id" required>
                        <option value="">Seleccione una materia</option>
                        @foreach($materias as $materia)
                            <option value="{{ $materia->id }}" {{ old('materia_id') == $materia->id ? 'selected' : '' }}>{{ $materia->nombre }} ({{ $materia->tipo }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                </div>           
                
                <div class="mb-3">
                    <label for="orden" class="form-label">Orden</label>
                    <input type="number" class="form-control" id="orden" name="orden" min="1" value="{{ old('orden') }}">
                    <small class="text-muted">Si dejas este campo vacío, el sistema asignará automáticamente el siguiente orden (ascendente) para la materia seleccionada.</small>
                </div>
                
                <button type="submit" class="btn btn-primary">Crear Módulo</button>
            </form>
        </div>
    </div>
</div>
@endsection