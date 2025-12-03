    <!DOCTYPE html>
    <html lang="es">
    <head>
        <style>
            .banner-rosa, .alert, .mensaje-banner {
                width: 100%;
                max-width: 100%;
                white-space: normal;
                word-break: break-word;
                overflow-wrap: break-word;
                box-sizing: border-box;
                text-align: center;
            }
            .banner-rosa span, .alert span, .mensaje-banner span {
                font-size: 1rem;
                white-space: normal;
            }
            @media (max-width: 600px) {
                .banner-rosa, .alert, .mensaje-banner {
                    font-size: 0.95rem;
                    padding-left: 0.3rem;
                    padding-right: 0.3rem;
                }
                .banner-rosa span, .alert span, .mensaje-banner span {
                    font-size: 0.95rem;
                }
            }
        </style>
        <style>
            .container, .card, .card-body, .card-header, .card-title, .card-text, h1, h2, h3, h4, h5, h6, p, span, div {
                max-width: 100%;
                box-sizing: border-box;
                word-break: break-word;
                overflow-wrap: break-word;
            }
            .card {
                width: 100%;
            }
            @media (max-width: 991px) {
                .container {
                    padding-left: 0.3rem;
                    padding-right: 0.3rem;
                }
                .card {
                    width: 100%;
                    margin-left: 0;
                    margin-right: 0;
                }
                .card-body, .card-header, .card-title, .card-text {
                    padding-left: 0.5rem;
                    padding-right: 0.5rem;
                }
            }
        </style>
        <style>
            html, body {
                max-width: 100vw;
                overflow-x: hidden;
            }
            .container {
                max-width: 100vw;
                width: 100%;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            @media (max-width: 991px) {
                .container {
                    padding-left: 0.3rem;
                    padding-right: 0.3rem;
                }
            }
        </style>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'EDUNOVA')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        
        <style>
            :root{
                --primary: #6f42c1;
                --accent: #e83e8c;
                --cyan: #00bcd4;
                --bg1: #e0c3fc;
                --bg2: #8ec5fc;
            }
            body {
                background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
            }
            .navbar {
                background: linear-gradient(90deg, var(--primary) 60%, var(--accent) 100%);
                box-shadow: 0 4px 18px rgba(111,66,193,0.12);
                border-radius: 0 0 24px 24px;
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }
            .navbar-brand {
                font-size: 2rem;
                font-weight: bold;
                letter-spacing: 1px;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                color: #fff !important;
                text-shadow: 0 2px 8px #6f42c1a0;
            }
            .navbar-brand i {
                color: #ffb3d1;
                font-size: 2rem;
                filter: drop-shadow(0 2px 6px #e83e8c80);
            }
            .navbar-toggler {
                border: none;
                background: rgba(255,255,255,0.18);
                border-radius: 12px;
                padding: 0.4rem 0.7rem;
                box-shadow: 0 2px 8px #6f42c1a0;
                transition: background 0.2s;
            }
            .navbar-toggler:focus {
                outline: none;
                background: #e83e8c33;
            }
            .navbar-toggler-icon {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32'%3e%3crect y='7' width='32' height='3' rx='1.5' fill='%23fff'/%3e%3crect y='14' width='32' height='3' rx='1.5' fill='%23fff'/%3e%3crect y='21' width='32' height='3' rx='1.5' fill='%23fff'/%3e%3c/svg%3e");
            }
            .navbar-nav {
                width: 100%;
                justify-content: center;
                margin-top: 0.5rem;
            }
            .navbar-nav .nav-link, .navbar-nav .nav-link:visited {
                color: #fff !important;
                font-size: 1.15rem;
                font-weight: 500;
                text-align: center;
                margin: 0.5rem 0.7rem;
                border-radius: 10px;
                transition: background 0.2s, color 0.2s;
            }
            .navbar-nav .nav-link:hover {
                background: #e83e8c33;
                color: #fff !important;
            }
            .profile-icon {
                color: #ffb3d1;
                font-size: 1.7rem;
                vertical-align: middle;
                margin-right: 0.3rem;
                filter: drop-shadow(0 2px 6px #e83e8c80);
            }
            .footer {
                background: linear-gradient(90deg, #6f42c1 60%, #e83e8c 100%);
                color: white;
                padding: 16px 0 12px 0;
                width: 100vw;
                left: 50%;
                transform: translateX(-50%);
                position: relative;
                box-shadow: 0 -2px 12px #6f42c1a0;
                border-radius: 0;
                margin-top: 30px;
            }
            @media (max-width: 600px) {
                .footer {
                    font-size: 0.95rem;
                    padding: 12px 0 10px 0;
                }
            }
            @media (max-width: 991px) {
                .navbar-nav {
                    margin-top: 1.2rem;
                }
                .navbar-collapse {
                    background: linear-gradient(90deg, #6f42c1 80%, #e83e8c 100%);
                    border-radius: 0 0 18px 18px;
                    box-shadow: 0 4px 18px #6f42c1a0;
                    padding-bottom: 1rem;
                }
                .offcanvas.offcanvas-end {
                    max-width: 85vw;
                    width: 350px;
                    min-width: 260px;
                    background: #f8f6ff;
                    border-top-left-radius: 32px;
                    border-bottom-left-radius: 32px;
                    box-shadow: -4px 0 32px #6f42c1a0;
                    color: #3b2fa0;
                    border-right: 2px solid #e83e8c33;
                }
                .offcanvas-header {
                    background: linear-gradient(90deg, #6f42c1 60%, #e83e8c 100%);
                    color: #fff;
                    border-top-left-radius: 32px;
                }
                .offcanvas-title {
                    font-weight: 600;
                    font-size: 1.3rem;
                    letter-spacing: 1px;
                }
                .offcanvas-body {
                    padding-top: 2.5rem;
                    padding-bottom: 2.5rem;
                }
                .offcanvas .btn {
                    background: #fff7fb;
                    color: #6f42c1;
                    font-weight: 500;
                    font-size: 1.15rem;
                    border-radius: 14px;
                    box-shadow: 0 2px 8px #e83e8c22;
                    transition: background 0.2s, color 0.2s;
                }
                .offcanvas .btn:hover {
                    background: #e83e8c22;
                    color: #e83e8c;
                }
                .profile-icon {
                    color: #e83e8c;
                    font-size: 1.7rem;
                    margin-right: 0.7rem;
                }
            }
        </style>
    </head>
    <body>
        @php
            $user = Auth::user();
            $isStudent = $user && $user->hasRole('student');
        @endphp

        @if($isStudent)
            @include('partials.navbar_student')
        @elseif($user && ($user->hasRole('admin') || $user->hasRole('docente')))
            @include('partials.navbar_admin')
        @else
            <nav class="navbar navbar-expand-lg navbar-dark" style="position:fixed; top:0; left:0; width:100vw; z-index:1050;">
                <div class="container">
                    <a class="navbar-brand" href="{{ route('student.dashboard') }}">
                        <i class="fas ma-male"></i> EDUNOVA
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasUserMenu" aria-controls="offcanvasUserMenu" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="d-none d-lg-flex ms-auto align-items-center">
                        @if($user)
                            <a class="nav-link" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @endif
                    </div>
                </div>
            </nav>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasUserMenu" aria-labelledby="offcanvasUserMenuLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasUserMenuLabel">Menú</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column align-items-center justify-content-start gap-4">
                    @if($user)
                        <a class="btn btn-light w-100 text-start" href="{{ route('login') }}" style="font-size:1.2rem;">
                            <i class="fas fa-user-circle profile-icon me-2"></i> Iniciar sesión
                        </a>
                        <a class="btn btn-light w-100 text-start" href="{{ route('register') }}" style="font-size:1.2rem;">
                            <i class="fas fa-user-plus me-2"></i> Registrarse
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <div class="container py-4" style="margin-top: {{ isset($isStudent) && $isStudent ? '12px' : '80px' }};">
            @yield('content')
        </div>

        <footer class="footer text-center">
            &copy; {{ date('Y') }} EduNova - Todos los derechos reservados
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Auto-dismiss any .alert after 2.5 seconds
            document.addEventListener('DOMContentLoaded', function () {
                const alerts = document.querySelectorAll('.alert');
                if (!alerts.length) return;
                // Delay before starting the hide animation (ms)
                const delay = 2500;
                setTimeout(() => {
                    alerts.forEach(alert => {
                        // Smoothly fade out then remove from DOM
                        alert.style.transition = 'opacity 0.6s ease, max-height 0.6s ease, margin 0.6s ease, padding 0.6s ease';
                        alert.style.opacity = '0';
                        alert.style.maxHeight = '0';
                        alert.style.margin = '0';
                        alert.style.padding = '0 0';
                        setTimeout(() => {
                            if (alert.parentNode) alert.parentNode.removeChild(alert);
                        }, 650);
                    });
                }, delay);
            });
        </script>
        @stack('scripts')
        @yield('offcanvas_modulos')
    </body>