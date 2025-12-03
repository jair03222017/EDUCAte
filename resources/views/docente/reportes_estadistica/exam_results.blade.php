@extends('layouts.docente')

@section('title', 'Notas del Examen')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Notas - {{ $contenido->titulo }}</h5>
            <p class="text-muted">Módulo: {{ optional($contenido->modulo)->titulo }}</p>

            <form method="GET" id="examFiltersForm" class="row g-2 mb-3">
                <div class="col-auto form-check">
                    <input class="form-check-input" type="checkbox" name="solo_nota_mayor" id="solo_nota_mayor" value="1" {{ (isset($solo_nota_mayor) && $solo_nota_mayor) ? 'checked' : '' }} onchange="document.getElementById('examFiltersForm').submit();">
                    <label class="form-check-label" for="solo_nota_mayor">Solo nota mayor</label>
                </div>
                <div class="col-auto form-check">
                    <input class="form-check-input" type="checkbox" name="ordenar_por_nota" id="ordenar_por_nota" value="1" {{ (isset($ordenar_por_nota) && $ordenar_por_nota) ? 'checked' : '' }} onchange="document.getElementById('examFiltersForm').submit();">
                    <label class="form-check-label" for="ordenar_por_nota">Ordenar por nota</label>
                </div>
                <input type="hidden" name="grado_id" value="{{ request('grado_id') }}">
                <input type="hidden" name="seccion_id" value="{{ request('seccion_id') }}">
            </form>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th class="text-end">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resultados as $res)
                            <tr>
                                <td>{{ optional($res->user->alumno)->nombres ?? optional($res->user)->name ?? '-' }}</td>
                                <td class="text-end">{{ $res->calificacion }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">No hay notas registradas para este examen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="javascript:window.close();" class="btn btn-secondary">Cerrar</a>
        </div>
    </div>
</div>
@endsection
