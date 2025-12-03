@extends('layouts.admin')

@section('title', 'Editar Sección')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Sección: {{ $seccion->nombre }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.seccions.update', $seccion) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $seccion->nombre) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="grado_id" class="form-label">Grado</label>
                            <select class="form-select" id="grado_id" name="grado_id">
                                <option value="">Sin grado</option>
                                @foreach($grados as $grado)
                                    <option value="{{ $grado->id }}" {{ $seccion->grado_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.seccions.index') }}" class="btn btn-secondary">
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
