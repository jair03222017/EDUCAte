@extends('layouts.app')

@section('title', 'Dashboard - Estudiante')

@section('content')
<style>
    :root{
        --primary: #6f42c1;
        --accent: #e83e8c;
        --cyan: #00bcd4;
        --bg1: #e0c3fc;
        --bg2: #8ec5fc;
        --math-bg: #f3e8ff;
        --com-bg: #e0f7fa;
        --vid-bg: #ffe0ef;
    }
    body {
        background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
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
    /* Ajustes para que tres tarjetas se mantengan en la misma fila */
    .top-cards { display: block; }
    @media (min-width: 768px) {
        /* usar flex no-wrap para la fila superior y permitir que las columnas encogan */
        .top-cards { display: flex; flex-wrap: nowrap; gap: 1rem; }
        .top-cards > [class*="col-"] { flex: 1 1 0; min-width: 0; }
    }
    /* En pantallas pequeñas, permitir wrap normal */
    @media (max-width: 767.98px) {
        .top-cards { display: block; }
    }
    /* Estilos específicos únicamente para las tarjetas de "Exámenes Pendientes" */
    :root{
        --exam-card-bg: linear-gradient(180deg,#f3fbfa 0%, #e8f4f3 100%);
        --exam-badge-bg: #0ea5a4; /* teal claro */
        --exam-badge-color: #ffffff;
        --exam-btn-border: #f6a623; /* ámbar cálido para outline */
        --exam-btn-color: #f6a623;
    }
    .exam-cards .card {
        background: var(--exam-card-bg) !important;
    }
    .exam-cards .card-title {
        color: var(--exam-badge-bg) !important;
    }
    .exam-cards .badge {
        background: var(--exam-badge-bg) !important;
        color: var(--exam-badge-color) !important;
    }
    .exam-cards .btn {
        border-color: var(--exam-btn-border) !important;
        color: var(--exam-btn-color) !important;
        background: transparent !important;
    }
    .exam-cards .btn:hover {
        background: var(--exam-btn-border) !important;
        color: #ffffff !important;
    }
</style>
<div style="position:fixed; width:100vw; height:100vh; left:0; top:0; pointer-events:none; z-index:0;">
    <div class="bubble bubble1"></div>
    <div class="bubble bubble2"></div>
    <div class="bubble bubble3"></div>
    <div class="bubble bubble4"></div>
</div>

<div class="container py-4" style="position:relative; z-index:2;">
    <!-- Banner motivacional -->
    

    <!-- Bienvenida -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold mb-2" style="color:var(--primary);">¡Bienvenido/a, {{ Auth::user()->name }}!</h1>
    </div>

    <!-- Accesos rápidos como tarjetas -->
    <div class="row g-4 mb-5 top-cards">
        <div class="col-12 col-sm-6 col-md-4">
            <a href="{{ route('student.matematicas') }}" class="text-decoration-none">
                <div class="card text-center shadow-sm h-100 border-0" style="background:var(--math-bg);">
                    <div class="card-body">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:64px; height:64px; background:var(--primary);">
                            <i class="fas fa-calculator text-white fs-2"></i>
                        </div>
                        <div class="fw-semibold" style="color:var(--primary);">Matemáticas</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <a href="{{ route('student.comunicacion') }}" class="text-decoration-none">
                <div class="card text-center shadow-sm h-100 border-0" style="background:var(--com-bg);">
                    <div class="card-body">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:64px; height:64px; background:var(--cyan);">
                            <i class="fas fa-book-open text-white fs-2"></i>
                        </div>
                        <div class="fw-semibold" style="color:var(--cyan);">Comunicación</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4">
            <a href="{{ route('student.videos') }}" class="text-decoration-none">
                <div class="card text-center shadow-sm h-100 border-0" style="background:var(--vid-bg);">
                    <div class="card-body">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width:64px; height:64px; background:var(--accent);">
                            <i class="fas fa-video text-white fs-2"></i>
                        </div>
                        <div class="fw-semibold" style="color:var(--accent);">Videos</div>
                    </div>
                </div>
            </a>
        </div>
        <!-- 'Nosotros' eliminado según la nueva configuración del sitio -->
    </div>

    <!-- Progreso General -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="background: linear-gradient(90deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.95) 100%);">
                <div class="card-body">
                    <h5 class="card-title" style="color:var(--primary);"><i class="fas fa-calculator me-2"></i>Matemáticas</h5>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar" style="width: {{ $modulosMatematicasTotal > 0 ? round(($modulosMatematicasCompletados / $modulosMatematicasTotal) * 100) : 0 }}%; background:var(--primary);"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted small">
                        <span>{{ $modulosMatematicasCompletados }} módulos completados</span>
                        <span>{{ $modulosMatematicasTotal }} módulos totales</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0" style="background:var(--com-bg);">
                <div class="card-body">
                    <h5 class="card-title" style="color:var(--cyan);"><i class="fas fa-book-open me-2"></i>Comunicación</h5>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar" style="width: {{ $modulosComunicacionTotal > 0 ? round(($modulosComunicacionCompletados / $modulosComunicacionTotal) * 100) : 0 }}%; background:var(--cyan);"></div>
                    </div>
                    <div class="d-flex justify-content-between text-muted small">
                        <span>{{ $modulosComunicacionCompletados }} módulos completados</span>
                        <span>{{ $modulosComunicacionTotal }} módulos totales</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Exámenes Pendientes -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0" style="color:var(--primary);">Tus Exámenes Pendientes</h4>
        </div>
        <div class="row g-4 exam-cards">
            @foreach($examenesPendientes as $examen)
                @php
                    $modulo = $examen->modulo;
                    $color = $modulo && $modulo->area == 'matematicas' ? 'var(--math-bg)' : ($modulo && $modulo->area == 'comunicacion' ? 'var(--com-bg)' : 'var(--vid-bg)');
                    $badgeColor = $modulo && $modulo->area == 'matematicas' ? 'var(--primary)' : ($modulo && $modulo->area == 'comunicacion' ? 'var(--cyan)' : 'var(--accent)');
                    $btnClass = $modulo && $modulo->area == 'matematicas' ? 'btn-outline-primary' : ($modulo && $modulo->area == 'comunicacion' ? 'btn-outline-info' : 'btn-outline-warning');
                    $calificacion = $examen->calificacion ?? 0;
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0" style="background:{{ $color }};">
                        <div class="card-body">
                            <h5 class="card-title" style="color:{{ $badgeColor }};">{{ $examen->contenido->titulo ?? 'Examen' }}</h5>
                            <p class="card-text text-muted small">{{ $modulo->descripcion ?? '' }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge" style="background:{{ $badgeColor }};">{{ $calificacion }}% completado</span>
                                <a href="{{ route('student.examen.reintentar', ['id' => $examen->id]) }}" class="btn {{ $btnClass }} btn-sm">Reintentar</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection