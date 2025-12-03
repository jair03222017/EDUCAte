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

<div class="container py-5 position-relative" style="z-index: 1;">
    <div class="text-center mb-5">
        <h1 style="font-size: 2.5rem; color: var(--primary);">Comunicación</h1>
        <p style="font-size: 1.25rem; color: #333;">Descubre temas de comunicación. Selecciona una tarjeta para comenzar a aprender.</p>
    </div>

    <div class="row g-4">
        @forelse($materias as $materia)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow h-100 random-gradient-card">
                    <div class="card-body text-center">
                        @if($materia->imagen)
                            @php
                                $esUrl = filter_var($materia->imagen, FILTER_VALIDATE_URL);
                                $src = $esUrl ? $materia->imagen : asset('storage/' . $materia->imagen);
                            @endphp
                            <img src="{{ $src }}" alt="Imagen de la materia" class="img-fluid rounded mb-3" style="max-height: 160px; object-fit: cover; width: 100%;">
                        @endif
                        <h5 class="card-title" style="font-size: 1.5rem;">{{ $materia->nombre }}</h5>
                        <p class="card-text">{{ $materia->descripcion ?? 'Sin descripción' }}</p>
                        <a href="{{ route('student.comunicacion.material', $materia->id) }}" class="btn btn-outline-dark bg-white">Explorar</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-12 text-center text-gray-500">No hay materias de comunicación registradas.</p>
        @endforelse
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
