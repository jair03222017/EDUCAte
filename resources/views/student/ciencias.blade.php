@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
        font-family: 'Roboto', sans-serif;
        position: relative;
        /* overflow: hidden; */
        margin: 0;
    }
    h1, h5 {
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border-radius: 1.5rem;
        transition: transform 0.2s ease;
        color: #fff;
        background-size: 400% 400%;
        animation: gradientBG 8s ease infinite;
    }
    .card:hover {
        transform: scale(1.03);
    }
    .btn-outline-dark {
        border-radius: 1rem;
        font-weight: bold;
    }
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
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
</style>

<!-- Burbujas flotantes personalizadas -->
<div class="bubble bubble1"></div>
<div class="bubble bubble2"></div>
<div class="bubble bubble3"></div>
<div class="bubble bubble4"></div>

<div class="container py-5">
    <div class="text-center">
        <h2 class="mb-3">Página movida</h2>
        <p class="lead">La sección "Ciencias" fue renombrada a <strong>Comunicación</strong>. Serás redirigido a la nueva sección.</p>
        <a href="{{ route('student.comunicacion') }}" class="btn mt-3" style="background:var(--primary); color:#fff; border:none;">Ir a Comunicación</a>
    </div>
</div>

<!-- Script para generar degradado aleatorio conservando animación -->
<script>
    function getRandomColor() {
        const letters = "0123456789ABCDEF";
        let color = "#";
        for (let i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    function applyRandomGradients() {
        const cards = document.querySelectorAll('.random-gradient-card');
        cards.forEach(card => {
            const color1 = getRandomColor();
            const color2 = getRandomColor();
            card.style.background = `linear-gradient(135deg, ${color1}, ${color2})`;
            card.style.backgroundSize = '400% 400%';
            card.style.animation = 'gradientBG 8s ease infinite';
        });
    }

    document.addEventListener('DOMContentLoaded', applyRandomGradients);
</script>
@endsection