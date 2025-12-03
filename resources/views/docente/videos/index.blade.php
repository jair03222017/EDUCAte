@extends('layouts.docente')

@section('title', 'Gestión de Videos')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Videos Instructivos</h1>
        <a href="{{ route('docente.videos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Agregar Video
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Video</th>
                            <th>Área</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($videos as $video)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $video->nombre }}</td>
                            <td>{{ $video->descripcion }}</td>
                            <td>
                                @if($video->imagen)
                                    @php
                                        // Si el campo es una URL completa, usarla; si es una ruta en storage, generar la URL pública
                                        $esUrl = filter_var($video->imagen, FILTER_VALIDATE_URL);
                                        // Usar asset('storage/...') para que la URL respete el contexto/base path del aplicativo (útil si está en un subdirectorio)
                                        $href = $esUrl ? $video->imagen : asset('storage/' . $video->imagen);
                                    @endphp
                                    <a href="{{ $href }}" target="_blank" class="btn btn-sm btn-info">
                                        Ver Video
                                    </a>
                                @else
                                    <span class="text-muted">No disponible</span>
                                @endif
                            </td>
                            <td>{{ ucfirst($video->area) }}</td>
                            <td>
                                <a href="{{ route('docente.videos.edit', $video) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form action="{{ route('docente.videos.destroy', $video) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este video?')">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay videos registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
