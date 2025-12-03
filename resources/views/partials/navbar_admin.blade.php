<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-user-cog"></i> Panel Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ (request()->routeIs('admin.grados.*') || request()->routeIs('admin.seccions.*')) ? 'active' : '' }}" href="#" id="gradoSeccionMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Nivel
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="gradoSeccionMenu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('admin.grados.*') ? 'active' : '' }}" href="{{ route('admin.grados.index') }}">Grados</a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('admin.seccions.*') ? 'active' : '' }}" href="{{ route('admin.seccions.index') }}">Secciones</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.alumnos.*') ? 'active' : '' }}" href="{{ route('admin.alumnos.index') }}">Alumnos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.docentes.*') ? 'active' : '' }}" href="{{ route('admin.docentes.index') }}">Docentes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reportes.*') ? 'active' : '' }}" href="{{ route('admin.reportes.dashboard') }}">Estadística</a>
                </li>
            </ul>
                <ul class="navbar-nav ms-3 mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenuAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name ?? 'Usuario' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuAdmin">
                            <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}">Perfil</a></li>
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
