
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Crear Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body.bg-light {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            margin: 0;
            background: linear-gradient(135deg, #f8e1f4 0%, #fce4ec 100%);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }
        .background-shapes {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: visible;
        }
        .bottom-waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 35vh;
            min-height: 180px;
            z-index: 0;
            display: block;
        }
        .bubbles {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 60vh;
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
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.18;
            filter: blur(0.5px);
            z-index: 0;
            animation: floatSlow 10s ease-in-out infinite;
            pointer-events: none;
        }
        .shape1 { width: 320px; height:320px; background: #f8bbd0; top: 6%; left: 6%; animation-delay:0s; }
        .shape2 { width: 220px; height:220px; background: #ce93d8; bottom:12%; right:8%; animation-delay:3s; }
        .shape3 { width: 140px; height:140px; background: #ffe0f7; bottom:20%; left:20%; animation-delay:2s; }
        .shape4 { width: 100px; height:100px; background: #f48fb1; top:18%; right:18%; animation-delay:4s; }
        @keyframes floatSlow {
            0%   { transform: translateY(0); }
            50%  { transform: translateY(-22px); }
            100% { transform: translateY(0); }
        }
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
            padding: 1.5rem 1rem;
        }
        h2 {
            color: #b71c59;
            font-family: 'Segoe Script', cursive;
            letter-spacing: 1.2px;
            text-shadow: 0 4px 12px rgba(248,187,208,0.18);
            margin-bottom: 0.15rem;
            font-size: 2rem;
        }
        .subtitle {
            color: #b71c59;
            opacity: 0.85;
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        .form-label {
            color: #7b2a7f;
            font-weight: 600;
            font-size: 0.98rem;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid rgba(248,187,208,0.9);
            padding: 0.5rem 0.8rem;
            font-size: 1rem;
            box-shadow: none;
        }
        .form-control:focus {
            box-shadow: 0 4px 12px rgba(248,187,208,0.12);
            border-color: #f8bbd0;
            outline: none;
        }
        .btn-primary {
            background: linear-gradient(90deg,#d81b60,#ff9a56);
            border: none;
            padding: 0.8rem 1.6rem;
            border-radius: 40px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(216,27,96,0.12);
        }
        .btn-primary:hover { transform: translateY(-2px); }
        .decor-flower {
            width: 72px;
            height: 72px;
            margin: -48px auto 16px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
            pointer-events: none;
        }
        .flower-svg {
            width:72px; height:72px;
            transform-origin: center;
            animation: flowerSpin 6s linear infinite, flowerPulse 2.6s ease-in-out infinite;
            display:block;
        }
        @keyframes flowerSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes flowerPulse {
            0% { transform: scale(1); filter: drop-shadow(0 6px 12px rgba(216,27,96,0.18)); }
            50% { transform: scale(1.06); filter: drop-shadow(0 10px 22px rgba(216,27,96,0.22)); }
            100% { transform: scale(1); }
        }
        @media (max-width: 768px) {
            .bottom-waves { height: 22vh; min-height:120px; }
            .bubbles { height: 28vh; }
            .card-body { padding: 1rem 0.5rem; }
            .decor-flower { margin: -28px auto 8px auto; width: 44px; height: 44px; }
            .flower-svg { width:44px; height:44px; }
            h2 { font-size: 1.3rem; }
            .subtitle { font-size: 0.95rem; }
            .form-label { font-size: 0.92rem; }
            .form-control { font-size: 0.95rem; padding: 0.4rem 0.6rem; }
        }
        .container.register-extra-space {
            padding-top: 72px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="background-shapes" aria-hidden="true">
        <div class="bubbles">
            <div class="bubble b1"></div>
            <div class="bubble b2"></div>
            <div class="bubble b3"></div>
            <div class="bubble b4"></div>
            <div class="bubble b5"></div>
            <div class="bubble b6"></div>
        </div>
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
        <div class="shape shape4"></div>
        <svg class="bottom-waves" viewBox="0 0 1440 320" preserveAspectRatio="none" role="img" aria-hidden="true">
            <defs>
                <linearGradient id="g1" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%"  stop-color="#f8bbd0" stop-opacity="0.95"/>
                    <stop offset="100%" stop-color="#f48fb1" stop-opacity="0.95"/>
                </linearGradient>
                <linearGradient id="g2" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%"  stop-color="#fce4ec" stop-opacity="0.95"/>
                    <stop offset="100%" stop-color="#ffeef6" stop-opacity="0.95"/>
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
    <div class="container register-extra-space py-5" style="position:relative; z-index:2;">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-11">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="decor-flower" aria-hidden="true">
                            <svg class="flower-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
                                <defs>
                                    <radialGradient id="petalGrad" cx="30%" cy="30%">
                                        <stop offset="0%" stop-color="#ffd36b"/>
                                        <stop offset="45%" stop-color="#ff9ab4"/>
                                        <stop offset="100%" stop-color="#e63fa7"/>
                                    </radialGradient>
                                    <radialGradient id="centerGrad">
                                        <stop offset="0%" stop-color="#fff176"/>
                                        <stop offset="100%" stop-color="#ffd54f"/>
                                    </radialGradient>
                                </defs>
                                <g transform="translate(50,44)">
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(0) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(45) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(90) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(135) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(180) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(225) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(270) translate(0,-28)"/>
                                    <ellipse rx="10" ry="22" fill="url(#petalGrad)" transform="rotate(315) translate(0,-28)"/>
                                </g>
                                <circle cx="50" cy="40" r="9" fill="url(#centerGrad)" stroke="#ffb74d" stroke-width="1.2" />
                            </svg>
                        </div>
                        <h2>Crear Cuenta</h2>
                        <div class="subtitle">Por favor completa los datos para registrarte</div>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3 text-start">
                                <label for="name" class="form-label">Nombre Completo</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3 text-start">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3 text-start">
                                <label for="password" class="form-label">Contraseña</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3 text-start">
                                <label for="password-confirm" class="form-label">Confirmar Contraseña</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-primary btn-block">Registrarse</button>
                            </div>
                            <div class="text-center">
                                <a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>