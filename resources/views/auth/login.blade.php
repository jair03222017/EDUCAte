<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>¡Bienvenido!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700&display=swap" rel="stylesheet">

    <style>
        body.bg-light {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            margin: 0;
            background: linear-gradient(135deg, #b3e5fc 0%, #e1bee7 100%);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* -------------------------
           Contenedores de fondo
           - waves (abajo)
           - bubbles (encima de waves)
           - shapes decorativas (opcional)
           ------------------------- */
        .background-shapes {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: visible;
        }

        /* Olas en la parte inferior, full-width.
           preserveAspectRatio="none" en el SVG y CSS height en vh para adaptar. */
        .bottom-waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 30vh;
            min-height: 120px;
            z-index: 0;
            display: block;
        }

        /* Burbujeo: por encima de las olas */
        .bubbles {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 50vh;
            pointer-events: none;
            z-index: 1;
            overflow: visible;
        }

        .bubble {
            position: absolute;
            bottom: 10px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.9), rgba(255,255,255,0.6));
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            opacity: 0.9;
            transform-origin: center;
            animation: rise 12s linear infinite;
            will-change: transform, opacity;
        }
        /* Estrellas flotantes */
        .star {
            position: absolute;
            width: 36px;
            height: 36px;
            z-index: 2;
            opacity: 0.7;
            animation: twinkle 3s infinite alternate;
        }
        .star.s1 { top: 12%; left: 8%; animation-delay: 0s; }
        .star.s2 { top: 22%; right: 10%; animation-delay: 1s; }
        .star.s3 { bottom: 18%; left: 18%; animation-delay: 2s; }
        .star.s4 { bottom: 10%; right: 20%; animation-delay: 1.5s; }
        @keyframes twinkle {
            0% { opacity: 0.7; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.15); }
        }

        /* distintas burbujas con tamaños, offsets y delays */
        .bubble.b1 { width: 120px; height:120px; left: 6%; animation-duration: 16s; animation-delay: 0s; opacity:0.12; }
        .bubble.b2 { width: 90px; height:90px; left: 24%; animation-duration: 14s; animation-delay: 3s; opacity:0.14; }
        .bubble.b3 { width: 70px; height:70px; left: 40%; animation-duration: 12s; animation-delay: 1s; opacity:0.16; }
        .bubble.b4 { width: 100px; height:100px; left: 60%; animation-duration: 18s; animation-delay: 5s; opacity:0.12; }
        .bubble.b5 { width: 80px; height:80px; left: 78%; animation-duration: 13s; animation-delay: 2s; opacity:0.15; }
        .bubble.b6 { width: 50px; height:50px; left: 88%; animation-duration: 11s; animation-delay: 6s; opacity:0.18; }

        @keyframes rise {
            0%   { transform: translateY(0) scale(1); opacity: 1; }
            40%  { opacity: 0.9; }
            80%  { transform: translateY(-70vh) scale(0.85); opacity: 0.3; }
            100% { transform: translateY(-85vh) scale(0.7); opacity: 0; }
        }

        /* Mantener algunas formas grandes flotantes como en tu diseño */
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.18;
            filter: blur(0.5px);
            z-index: 0;
            animation: floatSlow 10s ease-in-out infinite;
            pointer-events: none;
        }
    .shape1 { width: 220px; height:220px; background: #b2ebf2; top: 6%; left: 6%; animation-delay:0s; }
    .shape2 { width: 180px; height:180px; background: #c5e1a5; bottom:12%; right:8%; animation-delay:3s; }
    .shape3 { width: 100px; height:100px; background: #fff59d; bottom:20%; left:20%; animation-delay:2s; }
    .shape4 { width: 80px; height:80px; background: #b39ddb; top:18%; right:18%; animation-delay:4s; }

        @keyframes floatSlow {
            0%   { transform: translateY(0); }
            50%  { transform: translateY(-22px); }
            100% { transform: translateY(0); }
        }

        /* -------------------------
           Tarjeta (card) - encima del fondo
           ------------------------- */
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 18px 50px rgba(16,16,32,0.12);
            animation: fadeInCard 1s cubic-bezier(.2,.9,.3,1);
            position: relative;
            z-index: 2;
            overflow: visible;
        }
        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(20px) scale(0.99); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .card-body {
            background: #fff7fb;
            border-radius: 16px;
            padding: 2.8rem;
        }

        h2 {
            color: #1976d2;
            font-family: 'Baloo 2', cursive, sans-serif;
            letter-spacing: 1.2px;
            text-shadow: 0 4px 12px rgba(33,150,243,0.18);
            margin-bottom: 0.25rem;
            font-size: 2.2rem;
        }

        .subtitle {
            color: #388e3c;
            opacity: 0.85;
            margin-bottom: 1.6rem;
            font-size: 1.1rem;
        }

        .form-label {
            color: #0288d1;
            font-weight: 600;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid rgba(248,187,208,0.9);
            padding: 0.8rem 1rem;
            box-shadow: none;
        }
        .form-control:focus {
            box-shadow: 0 6px 18px rgba(248,187,208,0.18);
            border-color: #f8bbd0;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(90deg,#1976d2,#64b5f6);
            border: none;
            padding: 0.8rem 1.6rem;
            border-radius: 40px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(33,150,243,0.12);
        }
        .btn-primary:hover { transform: translateY(-2px); }

        /* --------------- Ícono divertido (estrella sonriente) --------------- */
        .decor-star {
            width: 72px;
            height: 72px;
            margin: -48px auto 16px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
            pointer-events: none;
        }
        .star-svg {
            width:72px; height:72px;
            transform-origin: center;
            animation: starSpin 7s linear infinite, starPulse 2.8s ease-in-out infinite;
            display:block;
        }
        @keyframes starSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes starPulse {
            0% { transform: scale(1); filter: drop-shadow(0 6px 12px rgba(33,150,243,0.18)); }
            50% { transform: scale(1.08); filter: drop-shadow(0 10px 22px rgba(33,150,243,0.22)); }
            100% { transform: scale(1); }
        }

        /* Small responsive tweaks */
        @media (max-width: 768px) {
            .bottom-waves { height: 22vh; min-height:100px; }
            .bubbles { height: 28vh; }
            .card-body { padding: 1.2rem; }
            .decor-star { margin: -28px auto 8px auto; width: 44px; height: 44px; }
            .star-svg { width:44px; height:44px; }
            h2 { font-size: 1.3rem; }
            .subtitle { font-size: 0.95rem; }
        }
        .container.login-extra-space {
            padding-top: 72px;
        }

    </style>
</head>
<body class="bg-light">
    <!-- Fondo: olas abajo + burbujas + formas + estrellas -->
    <div class="background-shapes" aria-hidden="true">
        <div class="bubbles">
            <div class="bubble b1"></div>
            <div class="bubble b2"></div>
            <div class="bubble b3"></div>
            <div class="bubble b4"></div>
            <div class="bubble b5"></div>
            <div class="bubble b6"></div>
        </div>
        <div class="star s1">
            <svg viewBox="0 0 36 36"><polygon points="18,2 22,14 35,14 24,22 28,34 18,27 8,34 12,22 1,14 14,14" fill="#fffde7" stroke="#ffd600" stroke-width="2"/></svg>
        </div>
        <div class="star s2">
            <svg viewBox="0 0 36 36"><polygon points="18,2 22,14 35,14 24,22 28,34 18,27 8,34 12,22 1,14 14,14" fill="#e1f5fe" stroke="#4fc3f7" stroke-width="2"/></svg>
        </div>
        <div class="star s3">
            <svg viewBox="0 0 36 36"><polygon points="18,2 22,14 35,14 24,22 28,34 18,27 8,34 12,22 1,14 14,14" fill="#f3e5f5" stroke="#ba68c8" stroke-width="2"/></svg>
        </div>
        <div class="star s4">
            <svg viewBox="0 0 36 36"><polygon points="18,2 22,14 35,14 24,22 28,34 18,27 8,34 12,22 1,14 14,14" fill="#e8f5e9" stroke="#81c784" stroke-width="2"/></svg>
        </div>
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
        <svg class="bottom-waves" viewBox="0 0 1440 320" preserveAspectRatio="none" role="img" aria-hidden="true">
            <defs>
                <linearGradient id="g1" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%"  stop-color="#b3e5fc" stop-opacity="0.95"/>
                    <stop offset="100%" stop-color="#b39ddb" stop-opacity="0.95"/>
                </linearGradient>
                <linearGradient id="g2" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%"  stop-color="#e1bee7" stop-opacity="0.95"/>
                    <stop offset="100%" stop-color="#fffde7" stop-opacity="0.95"/>
                </linearGradient>
            </defs>
            <path fill="url(#g1)">
                <animate attributeName="d" dur="8s" repeatCount="indefinite"
                    values="
                        M0,160L80,149.3C160,139,320,117,480,128C640,139,800,181,960,186.7C1120,192,1280,160,1360,144L1440,128L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,192L80,186.7C160,181,320,171,480,154.7C640,139,800,117,960,122.7C1120,128,1280,160,1360,176L1440,192L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,224L80,213.3C160,203,320,181,480,176C640,171,800,181,960,186.7C1120,192,1280,192,1360,192L1440,192L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,160L80,149.3C160,139,320,117,480,128C640,139,800,181,960,186.7C1120,192,1280,160,1360,144L1440,128L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z
                    " />
            </path>
            <path fill="url(#g2)" opacity="0.75">
                <animate attributeName="d" dur="10s" repeatCount="indefinite"
                    values="
                        M0,96L80,122.7C160,149,320,203,480,218.7C640,235,800,213,960,186.7C1120,160,1280,128,1360,112L1440,96L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,128L80,149.3C160,171,320,213,480,218.7C640,224,800,192,960,170.7C1120,149,1280,139,1360,134.7L1440,128L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,160L80,170.7C160,181,320,203,480,202.7C640,203,800,181,960,154.7C1120,128,1280,96,1360,80L1440,64L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z;
                        M0,96L80,122.7C160,149,320,203,480,218.7C640,235,800,213,960,186.7C1120,160,1280,128,1360,112L1440,96L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z
                    " />
            </path>
        </svg>
    </div>


    <!-- Contenido (tarjeta centra) -->
    <div class="container py-5 login-extra-space" style="position:relative; z-index:2;">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-11">
                <div class="card shadow-sm">
                    <div class="card-body text-center">

                        <!-- Ícono divertido: estrella sonriente -->
                        <div class="decor-star" aria-hidden="true">
                            <svg class="star-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                                <polygon points="50,10 61,38 90,38 66,58 75,87 50,70 25,87 34,58 10,38 39,38" fill="#fffde7" stroke="#ffd600" stroke-width="3"/>
                                <circle cx="40" cy="45" r="4" fill="#ffd600"/>
                                <circle cx="60" cy="45" r="4" fill="#ffd600"/>
                                <path d="M42,58 Q50,65 58,58" stroke="#ffd600" stroke-width="2.5" fill="none"/>
                            </svg>
                        </div>

                        <h2>¡Bienvenido!</h2>
                        <div class="subtitle">Ingresa tus datos para comenzar tu aventura 🚀</div>

                        <!-- Mensaje flash si existe -->
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- FORM -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3 text-start">
                                <label for="name" class="form-label">Nombre de usuario</label>
                                <input id="name"
                                       type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       autocomplete="username"
                                       autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3 text-start">
                                <label for="password" class="form-label">Contraseña</label>
                                <input id="password"
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       required
                                       autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
                            </div>
                        </form>
                    </div><!-- .card-body -->
                </div><!-- .card -->
            </div>
        </div>
    </div>

</body>
</html>
