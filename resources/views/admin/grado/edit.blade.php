@extends('layouts.admin')

@section('title', 'Editar Grado')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Grado: {{ $grado->nombre }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.grados.update', $grado) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $grado->nombre) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nivel" class="form-label">Nivel</label>
                            <select class="form-select" id="nivel" name="nivel" required>
                                <option value="">Seleccione un nivel</option>
                                <option value="inicial" {{ old('nivel', $grado->nivel) == 'inicial' ? 'selected' : '' }}>Inicial</option>
                                <option value="primaria" {{ old('nivel', $grado->nivel) == 'primaria' ? 'selected' : '' }}>Primaria</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.grados.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
