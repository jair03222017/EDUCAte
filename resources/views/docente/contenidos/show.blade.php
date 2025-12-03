@extends('layouts.docente')

@section('title', 'Ver Contenido')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-body">
            <h2>{{ $contenido->titulo }}</h2>
            <p class="text-muted">Módulo: {{ optional($contenido->modulo)->titulo }}</p>

            @if($contenido->tipo === 'teoria')
                <div class="mt-3">
                    {!! $contenido->contenido !!}
                </div>
            @else
                <h5>Examen</h5>
                @foreach($contenido->preguntas as $p)
                    <div class="mb-3 border p-2">
                        <strong>{{ $p->enunciado }}</strong>
                        @if($p->opciones->count())
                            <ul>
                                @foreach($p->opciones as $op)
                                    <li>{{ $op->texto }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
