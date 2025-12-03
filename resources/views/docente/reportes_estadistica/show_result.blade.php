@extends('layouts.docente')

@section('title', 'Detalle de Resultado')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Detalle de Resultado</h5>
            <dl class="row">
                <dt class="col-sm-3">Estudiante</dt>
                <dd class="col-sm-9">{{ optional($resultado->user->alumno)->nombres ?? optional($resultado->user)->name ?? '-' }}</dd>

                <dt class="col-sm-3">Módulo</dt>
                <dd class="col-sm-9">{{ optional($resultado->modulo)->titulo ?? (optional($resultado->contenido)->modulo->titulo ?? '-') }}</dd>

                <dt class="col-sm-3">Examen</dt>
                <dd class="col-sm-9">{{ optional($resultado->contenido)->titulo ?? '-' }}</dd>

                <dt class="col-sm-3">Nota</dt>
                <dd class="col-sm-9">{{ $resultado->calificacion }}</dd>

                <dt class="col-sm-3">Completado</dt>
                <dd class="col-sm-9">{{ $resultado->completado ? 'Sí' : 'No' }}</dd>

                <dt class="col-sm-3">Fecha</dt>
                <dd class="col-sm-9">{{ $resultado->created_at }}</dd>
            </dl>

            <a href="javascript:window.close();" class="btn btn-secondary">Cerrar</a>
        </div>
    </div>
</div>
@endsection
