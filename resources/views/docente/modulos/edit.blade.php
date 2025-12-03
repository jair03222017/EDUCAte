@extends('layouts.docente')

@section('title', 'Editar Módulo')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Módulo: {{ $modulo->titulo }}</h1>
        <a href="{{ route('docente.modulos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('docente.modulos.update', $modulo) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="materia_id" class="form-label">Materia</label>
                    <select class="form-select" id="materia_id" name="materia_id" required>
                        <option value="">Seleccione una materia</option>
                        @foreach($materias as $materia)
                            <option value="{{ $materia->id }}" {{ $modulo->materia_id == $materia->id ? 'selected' : '' }}>
                                {{ $materia->nombre }} ({{ $materia->tipo }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" 
                        value="{{ old('titulo', $modulo->titulo) }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="orden" class="form-label">Orden</label>
                    <input type="number" class="form-control" id="orden" name="orden" 
                        value="{{ old('orden', $modulo->orden) }}" min="1" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Actualizar Módulo</button>
            </form>
        </div>
    </div>
</div>
@endsection