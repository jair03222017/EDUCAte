@extends('layouts.admin')

@section('title', 'Panel de Administración')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 text-center mb-5">
            <h1 class="display-4">Panel de Administración</h1>
            <p class="lead">Bienvenido/a, {{ Auth::user()->name }}</p>
        </div>
    </div>

    {{-- Primera fila: 3 tarjetas --}}
    <div class="row justify-content-center g-4">
        <!-- Tarjeta 1: Gestión de Nivel -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card content-card text-dark">
                <div class="card-body text-center p-4">
                    <div class="card-icon"><i class="fas fa-layer-group"></i></div>
                    <h3 class="card-title">Gestión de Nivel</h3>
                    <div class="btn-group-card mt-3">
                        <a href="{{ route('admin.grados.index') }}" class="btn btn-light">
                            <i class="fas fa-graduation-cap me-1"></i> Grados
                        </a>
                        <a href="{{ route('admin.seccions.index') }}" class="btn btn-light">
                            <i class="fas fa-th-list me-1"></i> Secciones
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Gestión de Alumnos -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card referentes-card text-dark">
                <div class="card-body text-center p-4">
                    <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                    <h3 class="card-title">Gestión de Alumnos</h3>
                    <p class="card-text">Administra los registros de los estudiantes</p>
                    <a href="{{ route('admin.alumnos.index') }}" class="btn btn-light mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Gestión de Docentes -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card content-card text-dark">
                <div class="card-body text-center p-4">
                    <div class="card-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3 class="card-title">Gestión de Docentes</h3>
                    <p class="card-text">Administra los registros de los docentes</p>
                    <a href="{{ route('admin.docentes.index') }}" class="btn btn-light mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Segunda fila: 2 tarjetas centradas --}}
    <div class="row justify-content-center g-4 mt-2">
        <!-- Tarjeta 4: Gestión de Usuarios -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card users-card text-white">
                <div class="card-body text-center p-4">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <h3 class="card-title">Gestión de Usuarios</h3>
                    <p class="card-text">Administra estudiantes y administradores del sistema</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>

        <!-- Tarjeta 5: Reportes y Estadísticas -->
        <div class="col-12 col-md-4">
            <div class="card dashboard-card reports-card text-dark">
                <div class="card-body text-center p-4">
                    <div class="card-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3 class="card-title">Reportes y Estadísticas</h3>
                    <p class="card-text">Visualiza el progreso y resultados de los estudiantes</p>
                    <a href="{{ route('admin.reportes.dashboard') }}" class="btn btn-dark mt-3">
                        <i class="fas fa-arrow-right me-2"></i> Acceder
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Estilos --}}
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
    .users-card { background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); }
    .content-card { background: linear-gradient(135deg, #a6c0fe 0%, #f68084 100%); }
    .referentes-card { background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); }
    .reports-card { background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); }

    body { background-color: #f8f9fa; }
    .footer {
        background-color: #6f42c1;
        color: white;
        padding: 20px 0;
        margin-top: 30px;
    }
    .btn-light {
        background-color: rgba(255,255,255,0.9);
        border: none;
    }
    .btn-dark {
        background-color: rgba(0,0,0,0.2);
        border: none;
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
