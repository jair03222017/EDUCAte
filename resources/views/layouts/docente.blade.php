@extends('layouts.admin')

@section('title', 'Docente - ' . (trim($__env->yieldContent('title')) ?: 'Panel'))

@section('navbar')
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('docente.dashboard') }}">
                <i class="fas fa-chalkboard-teacher"></i> Panel Docente
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDocente" aria-controls="navbarDocente" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarDocente">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ (request()->routeIs('docente.materias.*') || request()->routeIs('docente.modulos.*') || request()->routeIs('docente.contenidos.*')) ? 'active' : '' }}" href="#" id="recursosMenuDocente" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Materias
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="recursosMenuDocente">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('docente.materias.*') ? 'active' : '' }}" href="{{ route('docente.materias.index') }}">Materias</a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('docente.modulos.*') ? 'active' : '' }}" href="{{ route('docente.modulos.index') }}">Módulos</a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('docente.contenidos.*') ? 'active' : '' }}" href="{{ route('docente.contenidos.index') }}">Contenidos</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('docente.base_datos.*') ? 'active' : '' }}" href="{{ route('docente.base_datos.index') }}">Base de datos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('docente.videos.*') ? 'active' : '' }}" href="{{ route('docente.videos.index') }}">Videos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('docente.reportes.*') ? 'active' : '' }}" href="{{ route('docente.reportes.dashboard') }}">Estadística</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenuDocente" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name ?? 'Docente' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuDocente">
                            <li><a class="dropdown-item" href="{{ route('docente.profile.edit') }}">Perfil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
@endsection

@section('content')
    @parent
@endsection
