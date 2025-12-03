@extends('layouts.docente')

@section('title', 'Panel Docente')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5">
            <h1 class="display-4">Panel Docente</h1>
            <p class="lead">Bienvenido/a, {{ Auth::user()->name }}</p>
            <p>Desde aquí puedes gestionar los contenidos, videos y consultar estadísticas.</p>
        </div>
    </div>

    <div class="row justify-content-center g-4">
        <!-- Tarjeta 1: Contenidos -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card content-card text-white">
                <div class="card-body text-center p-4">
                    <div class="card-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3 class="card-title">Contenidos Educativos</h3>
                    <p class="card-text">Administra módulos y actividades de matemáticas y comunicacion</p>
                    <div class="btn-group-card mt-3">
                        <a href="{{ route('docente.materias.index') }}" class="btn btn-light">
                            <i class="fas fa-cube me-1"></i> Materias
                        </a>
                        <a href="{{ route('docente.modulos.index') }}" class="btn btn-light">
                            <i class="fas fa-layer-group me-1"></i> Módulos
                        </a>
                        <a href="{{ route('docente.contenidos.index') }}" class="btn btn-light">
                            <i class="fas fa-file-alt me-1"></i> Contenidos
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Referentes -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card videos-card text-white">
                <div class="card-body text-center p-4">
                    <div class="card-icon">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <h3 class="card-title">Videos Instructivos</h3>
                    <p class="card-text">Gestiona los videos instructivos del sistema</p>
                    <a href="{{ route('docente.videos.index') }}" class="btn btn-light mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta nueva: Base de datos -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card database-card text-white">
                <div class="card-body text-center p-4">
                    <div class="card-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3 class="card-title">Base de datos</h3>
                    <p class="card-text">Explora contenidos de otros docentes y añádelos a tus módulos.</p>
                    <a href="{{ route('docente.base_datos.index') }}" class="btn btn-light mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Abrir
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Estadística -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card reports-card text-white">
                <div class="card-body text-center p-4">
                    <div class="card-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="card-title">Estadística</h3>
                    <p class="card-text">Consulta reportes y estadísticas</p>
                    <a href="{{ route('docente.reportes.dashboard') }}" class="btn btn-dark mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Estilos -->
<style>
    .dashboard-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
    }
    .dashboard-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .card-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    /* Paleta unisex: cada tarjeta tiene un color/degradado distintivo y buen contraste */
    .content-card { background: linear-gradient(135deg, #06b6d4 0%, #0ea5a4 100%); }
    .videos-card { background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%); }
    .database-card { background: linear-gradient(135deg, #4fd1c5 0%, #60a5fa 100%); }
    .reports-card { background: linear-gradient(135deg, #10b981 0%, #047857 100%); }

    body {
        background-color: #f8f9fa;
    }
    .footer {
        background-color: #6f42c1;
        color: white;
        padding: 20px 0;
        margin-top: 30px;
    }
    .btn-light {
        background-color: rgba(255,255,255,0.95);
        border: none;
        color: #0f172a;
    }
    /* Botón usado en la tarjeta de reportes: fondo claro para contraste con el degradado verde */
    .btn-dark {
        background-color: rgba(255,255,255,0.95);
        border: none;
        color: #0f172a;
    }
    .btn-group-card {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
    }
    .btn-group-card .btn {
        flex: 1;
        min-width: 100px;
        margin: 3px 0;
        font-size: 0.85rem;
        padding: 6px 10px;
    }
</style>
@endsection
