@extends('layouts.app')

@section('content')
<style>
    /* Limitar ancho en escritorio para que el contenido no se extienda demasiado */
    @media (min-width: 992px) {
        #contenido-panel {
            max-width: 900px;
            margin: 0 auto;
        }
    }
    body {
        background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
        font-family: 'Roboto', sans-serif;
        margin: 0;
        position: relative;
    }

    #modulos-list,
    #contenido-panel {
        /* Ajusta el alto considerando barra superior (80px) y barra inferior (60px) */
        height: calc(100vh - 140px);
        min-height: 200px;
        overflow-y: auto;
        scrollbar-gutter: stable;
        max-width: 100%;
        width: 100%;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        #modulos-list,
        #contenido-panel {
            height: calc(100vh - 140px);
        }
    }
    }

    .card {
        border-radius: 1.5rem;
        background: #fff;
        color: #000;
        background-size: 400% 400%;
        animation: gradientBG 8s ease infinite;
        flex: 0 0 auto;
    }
    .card:hover {
        transform: none;
    }

    /* Solo los títulos en negrita */
    #contenido-panel h3 {
        font-weight: bold;
        color: #000;
        text-align: center;
        margin-bottom: 20px;
    }

    #contenido-panel p,
    #contenido-panel div,
    .list-group-item,
    .card-body {
        color: #000;
        font-weight: normal;
    }

    /* Diseño para el examen */
    .examen-card {
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        background: #f8f9fa;
        box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
    }
    .examen-card h5 {
        text-align: center;
        margin-bottom: 15px;
        color: #343a40;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .bubble {
        position: absolute;
        border-radius: 50%;
        opacity: 0.15;
        z-index: 0;
        animation: float 12s infinite linear;
    }
    .bubble1 { width: 120px; height: 120px; left: 5%; top: 10%; background: var(--accent); animation-delay: 0s;}
    .bubble2 { width: 80px; height: 80px; right: 10%; top: 20%; background: var(--cyan); animation-delay: 2s;}
    .bubble3 { width: 100px; height: 100px; left: 15%; bottom: 10%; background: var(--primary); animation-delay: 4s;}
    .bubble4 { width: 60px; height: 60px; right: 15%; bottom: 15%; background: rgba(255,255,255,0.9); animation-delay: 6s;}

    @keyframes float {
        0% { transform: translateY(0);}
        50% { transform: translateY(-30px);}
        100% { transform: translateY(0);}
    }
</style>

<!-- Burbujas flotantes -->
<div class="bubble bubble1"></div>
<div class="bubble bubble2"></div>
<div class="bubble bubble3"></div>
<div class="bubble bubble4"></div>

<div class="container-fluid m-0 p-0">
    <div class="row g-0 position-relative">
        <!-- Botón hamburguesa superpuesto en la esquina superior izquierda del segmento de contenido (solo móvil) -->
        <div id="btn-hamburguesa" class="d-block d-md-none" style="position: fixed; top: 80px; left: 16px; z-index: 1100; background: transparent; box-shadow: none;">
            <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width:48px; height:48px; font-size:2rem; padding:0; opacity:0.4; background:rgba(13,71,161,0.4); border:none;" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasModulos" aria-controls="offcanvasModulos">
                <i class="bi bi-list" style="margin:0; padding:0; display:flex; align-items:center; justify-content:center; width:100%; height:100%; opacity:0.9;"></i>
            </button>
        </div>
        <!-- Panel de módulos: visible en desktop/tablet, oculto en móvil -->
        <div class="col-lg-3 col-md-4 d-none d-md-flex flex-column">
            <div class="card shadow-lg rounded-0 flex-fill">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0" style="color: var(--primary);">{{ $materia->nombre }}</h4>
                        <a href="{{ route('student.comunicacion') }}" class="btn btn-outline-dark btn-sm" title="Volver">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                    </div>
                    <div id="modulos-list">
                        @php $hayContenido = false; @endphp
                        @foreach($modulos as $modulo)
                            @php
                                $teoricos = $modulo->contenidos->where('tipo', 'teoria');
                                $examenes = $modulo->contenidos->where('tipo', 'examen');
                            @endphp
                            @if($teoricos->isNotEmpty() || $examenes->isNotEmpty())
                                @php $hayContenido = true; @endphp
                                <div class="mb-3">
                                    <button class="btn w-100 text-start fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#modulo-{{ $modulo->id }}" aria-expanded="false" aria-controls="#modulo-{{ $modulo->id }}" style="background: rgba(255,255,255,0.95); color: var(--primary);">
                                        {{ $modulo->titulo }}
                                    </button>
                                    <div class="collapse" id="modulo-{{ $modulo->id }}">
                                        <ul class="list-group mt-2">
                                            {{-- Primero los contenidos teóricos --}}
                                            @foreach($teoricos as $contenido)
                                                <li class="list-group-item list-group-item-action" style="cursor:pointer" onclick="mostrarContenido({{ $contenido->id }})">
                                                    <strong>{{ $contenido->titulo }}</strong>
                                                    <span class="badge bg-info ms-2">Teoría</span>
                                                </li>
                                            @endforeach
                                            {{-- Luego los exámenes --}}
                                            @foreach($examenes as $contenido)
                                                <li class="list-group-item list-group-item-action" style="cursor:pointer" onclick="mostrarContenido({{ $contenido->id }})">
                                                    <strong>{{ $contenido->titulo }}</strong>
                                                    <span class="badge bg-warning ms-2">Examen</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        @if(!$hayContenido)
                            <p class="text-muted">No hay módulos con contenido disponible.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
@section('offcanvas_modulos')
<!-- Offcanvas para menú de módulos en móvil (fuera de cualquier contenedor principal) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasModulos" aria-labelledby="offcanvasModulosLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasModulosLabel">{{ $materia->nombre }}</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>
  <div class="offcanvas-body">
    <a href="{{ route('student.comunicacion') }}" class="btn btn-outline-dark btn-sm mb-3" title="Volver">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
    <div id="modulos-list-mobile">
        @php $hayContenido = false; @endphp
        @foreach($modulos as $modulo)
            @php
                $teoricos = $modulo->contenidos->where('tipo', 'teoria');
                $examenes = $modulo->contenidos->where('tipo', 'examen');
            @endphp
            @if($teoricos->isNotEmpty() || $examenes->isNotEmpty())
                @php $hayContenido = true; @endphp
                <div class="mb-3">
                    <button class="btn w-100 text-start fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#modulo-mobile-{{ $modulo->id }}" aria-expanded="false" aria-controls="#modulo-mobile-{{ $modulo->id }}" style="background: rgba(255,255,255,0.95); color: var(--primary);">
                        {{ $modulo->titulo }}
                    </button>
                    <div class="collapse" id="modulo-mobile-{{ $modulo->id }}">
                        <ul class="list-group mt-2">
                            @foreach($teoricos as $contenido)
                                <li class="list-group-item list-group-item-action" style="cursor:pointer" onclick="mostrarContenidoYCerrar('{{ $contenido->id }}')">
                                    <strong>{{ $contenido->titulo }}</strong>
                                    <span class="badge bg-info ms-2">Teoría</span>
                                </li>
                            @endforeach
                            @foreach($examenes as $contenido)
                                <li class="list-group-item list-group-item-action" style="cursor:pointer" onclick="mostrarContenidoYCerrar('{{ $contenido->id }}')">
                                    <strong>{{ $contenido->titulo }}</strong>
                                    <span class="badge bg-warning ms-2">Examen</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @endforeach
        @if(!$hayContenido)
            <p class="text-muted">No hay módulos con contenido disponible.</p>
        @endif
    </div>
  </div>
</div>
@endsection

        <!-- Panel de contenido -->
        <div class="col-lg-9 col-md-8 col-sm-12 d-flex flex-column">
            <div class="card shadow-lg rounded-0 flex-fill">
                <div class="card-body" id="contenido-panel">
                    <div class="text-center">
                            @if($materia->imagen)
                                @php
                                    $esUrl = filter_var($materia->imagen, FILTER_VALIDATE_URL);
                                    $src = $esUrl ? $materia->imagen : asset('storage/' . $materia->imagen);
                                @endphp
                                <img src="{{ $src }}" alt="Imagen de la materia" class="img-fluid rounded mb-3" style="max-height: 250px; object-fit: cover; width: 100%;">
                            @endif
                        <h2 class="mb-3" style="color: var(--primary);">{{ $materia->nombre }}</h2>
                        <p class="mb-4">{{ $materia->descripcion ?? '' }}</p>
                        <hr>
                        <p class="text-muted">Selecciona un contenido del menú izquierdo para visualizarlo aquí.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $contenidoData = [];
    foreach ($modulos as $modulo) {
        // Primero los contenidos tipo 'teoria' en orden
        foreach ($modulo->contenidos as $contenido) {
            if ($contenido->tipo === 'teoria') {
                $contenidoData[] = [
                    'id' => $contenido->id,
                    'titulo' => $contenido->titulo,
                    'tipo' => $contenido->tipo,
                    'contenido' => $contenido->contenido,
                    'examen_url' => null,
                ];
            }
        }
        // Luego los contenidos tipo 'examen' en orden
        foreach ($modulo->contenidos as $contenido) {
            if ($contenido->tipo === 'examen') {
                $contenidoData[] = [
                    'id' => $contenido->id,
                    'titulo' => $contenido->titulo,
                    'tipo' => $contenido->tipo,
                    'contenido' => $contenido->contenido,
                    'examen_url' => route('student.examen.show', $contenido->id),
                ];
            }
        }
    }
@endphp

<script>
    const contenidos = @json($contenidoData);

    // Ocultar/mostrar botón hamburguesa según el estado del offcanvas
    document.addEventListener('DOMContentLoaded', function() {
        var offcanvas = document.getElementById('offcanvasModulos');
        var btnHamburguesa = document.getElementById('btn-hamburguesa');
        if (offcanvas && btnHamburguesa) {
            offcanvas.addEventListener('show.bs.offcanvas', function () {
                btnHamburguesa.classList.remove('d-block');
                btnHamburguesa.classList.add('d-none');
            });
            offcanvas.addEventListener('hidden.bs.offcanvas', function () {
                btnHamburguesa.classList.remove('d-none');
                btnHamburguesa.classList.add('d-block');
            });
        }
    });

    function mostrarContenido(id) {
        const c = contenidos.find(x => x.id == id);
        if (!c) return;

        let html = `<h3>${c.titulo}</h3>`;
        if (c.tipo === 'teoria') {
            html += `<div class='mt-2'>${c.contenido.replace(/\n/g, '<br>')}</div>`;
        } else if (c.tipo === 'examen') {
            html += `
                <div class='examen-card'>
                    <h5>Examen disponible</h5>
                    <p class='text-center text-muted'>Este examen evaluará los conocimientos del módulo seleccionado.</p>
                    <div class="text-center">
                        <button class='btn btn-success mt-3' onclick='iniciarExamen(${c.id})'>
                            <i class="bi bi-play-circle"></i> Iniciar examen
                        </button>
                    </div>
                </div>`;
        }

        document.getElementById('contenido-panel').innerHTML = html;
    }

    function mostrarContenidoYCerrar(id) {
        mostrarContenido(id);
        var offcanvas = bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('offcanvasModulos'));
        offcanvas.hide();
    }

    function iniciarExamen(id) {
        const c = contenidos.find(x => x.id == id);
        if (c && c.examen_url) {
            window.location.href = c.examen_url;
        }
    }
</script>
@endsection