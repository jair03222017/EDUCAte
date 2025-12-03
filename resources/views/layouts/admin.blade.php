<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración - @yield('title')</title>
    
    <!-- Bootstrap y FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(90deg, #6f42c1 60%, #e83e8c 100%);
            box-shadow: 0 4px 18px rgba(111,66,193,0.12);
            border-radius: 0 0 24px 24px;
            padding-top: 1.2rem;
            padding-bottom: 1.2rem;
        }
        .navbar-brand {
            font-size: 2.2rem;
            font-weight: bold;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            color: #fff !important;
            text-shadow: 0 2px 8px #6f42c1a0;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-size: 1.15rem;
            font-weight: 500;
            margin: 0 0.7rem;
            border-radius: 10px;
            transition: background 0.2s, color 0.2s;
        }
        .navbar-nav .nav-link.active, .navbar-nav .nav-link:hover {
            background: #e83e8c33;
            color: #fff !important;
        }
        .main-title {
            font-size: 3rem;
            font-weight: 700;
            color: #22223b;
            margin-top: 2.5rem;
            margin-bottom: 2.5rem;
            text-align: center;
            text-shadow: 0 2px 8px #e0c3fc80;
        }
        .custom-table {
            border-radius: 18px;
            box-shadow: 0 4px 24px #6f42c140;
            overflow: hidden;
        }
        .custom-table th, .custom-table td {
            vertical-align: middle;
        }
        .btn-primary {
            background: linear-gradient(90deg, #6f42c1 60%, #e83e8c 100%);
            border: none;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px #e83e8c22;
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
        }
        .btn-primary:hover {
            background: #e83e8c;
        }
        .card {
            border-radius: 18px;
            box-shadow: 0 4px 24px #6f42c140;
        }
        @media (max-width: 991px) {
            .main-title {
                font-size: 2.1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body style="background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); min-height: 100vh;">
    @hasSection('navbar')
        @yield('navbar')
    @else
        @include('partials.navbar_admin')
    @endif
    <div class="container">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

    <script>
        // Auto-dismiss any .alert after 2.5 seconds
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.alert');
            if (!alerts.length) return;
            const delay = 2500;
            setTimeout(() => {
                alerts.forEach(alert => {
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

    <footer class="footer text-center">
        &copy; {{ date('Y') }} EduNova - Todos los derechos reservados
    </footer>
    <style>
        html, body {
            height: 100%;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            flex: 1 0 auto;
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
            flex-shrink: 0;
        }
        @media (max-width: 600px) {
            .footer {
                font-size: 0.95rem;
                padding: 12px 0 10px 0;
            }
        }
    </style>
</body>
</html>