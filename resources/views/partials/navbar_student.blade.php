<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand" href="{{ route('student.dashboard') }}">
            <i class="fas fa-user-graduate"></i> Estudiante
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarStudent" aria-controls="navbarStudent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarStudent">
            <ul class="navbar-nav mb-0 d-flex align-items-center gap-3 flex-row flex-nowrap">
                <li class="nav-item">
                    <a class="nav-link px-2 d-flex align-items-center {{ request()->routeIs('student.matematicas*') ? 'active' : '' }}" href="{{ route('student.matematicas') }}">Matemáticas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 d-flex align-items-center {{ request()->routeIs('student.comunicacion*') ? 'active' : '' }}" href="{{ route('student.comunicacion') }}">Comunicación</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 d-flex align-items-center {{ request()->routeIs('student.videos*') ? 'active' : '' }}" href="{{ route('student.videos') }}">Videos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 d-flex align-items-center" href="{{ route('student.profile.edit') }}" title="Perfil">
                        <i class="fas fa-user-circle profile-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2 d-flex align-items-center" href="#" title="Cerrar sesión" onclick="event.preventDefault(); document.getElementById('logout-form-student').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                    <form id="logout-form-student" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
