@extends('layouts.app')

@section('title', 'Videos')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
        font-family: 'Roboto', sans-serif;
        position: relative;
        margin: 0;
    }

    h2, h5 {
        font-family: 'Poppins', sans-serif;
    }

    .card.random-gradient-card {
        border-radius: 1.5rem;
        transition: transform 0.2s ease;
        color: #fff;
        background-size: 400% 400%;
        animation: gradientBG 8s ease infinite;
        padding: 2rem 1.5rem;
    }

    .card.random-gradient-card:hover {
        transform: scale(1.02);
    }

    .badge.bg-primary {
        font-size: 1rem;
        padding: 0.5rem 1rem;
        border-radius: 1rem;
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

    .video-preview iframe {
        width: 100%;
        height: 100%;
        border-radius: 0.75rem;
    }

    .video-preview {
        border-radius: 0.75rem;
        overflow: hidden;
        margin-top: 1rem;
        width: 100%;
        aspect-ratio: 16 / 9;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
    }

    .card-title {
        text-transform: capitalize;
        font-size: 1.75rem;
        font-weight: bold;
        color: #fff;
    }

    .card-text {
        font-size: 1.05rem;
        color: #f5f5f5;
    }
</style>

<div class="bubble bubble1"></div>
<div class="bubble bubble2"></div>
<div class="bubble bubble3"></div>
<div class="bubble bubble4"></div>

<div class="container py-5 position-relative" style="z-index: 1;">
    <div class="text-center mb-5">
        <h2 style="font-size: 2.5rem; color: var(--accent);">Videos Instructivos</h2>
        <p style="font-size: 1.25rem; color: #333;">Visualiza videos sobre temas de matemáticas y comunicación</p>
    </div>

    <div class="row g-4">
        @forelse($videos as $video)
            @php
                $match = [];
                preg_match('/(?:youtube\.com\/(?:[^\/]+\/\S+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([\w-]{11})/', $video->imagen, $match);
                $youtubeId = $match[1] ?? null;
            @endphp

            <div class="col-md-6 mb-4">
                <div class="card shadow h-100 random-gradient-card position-relative">
                    <div class="card-body text-center d-flex flex-column">
                        <span class="badge bg-primary position-absolute" style="top: 1rem; left: 1rem;">{{ ucfirst($video->area) }}</span>
                        <div class="mb-3"></div>
                        <h5 class="card-title">{{ $video->nombre }}</h5>
                        <p class="card-text">{{ $video->descripcion }}</p>

                        @php
                            $esUrlVideo = filter_var($video->imagen, FILTER_VALIDATE_URL);
                            $videoSrc = $esUrlVideo ? $video->imagen : asset('storage/' . $video->imagen);
                        @endphp

                        @if($youtubeId)
                            <div class="video-preview mt-3">
                                <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0" allowfullscreen></iframe>
                            </div>
                        @else
                            <div class="video-preview mt-3">
                                <video controls playsinline style="width:100%; height:100%; object-fit:cover;">
                                    <source src="{{ $videoSrc }}" type="video/mp4">
                                    Tu navegador no soporta la reproducción de video.
                                </video>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="col-12 text-center text-muted">No hay videos asignados a tu grado y sección.</p>
        @endforelse
    </div>
</div>

<script>
    function getRandomPastelColor() {
        const hue = Math.floor(Math.random() * 360);
        return `hsl(${hue}, 70%, 60%)`;
    }

    function applyRandomGradients() {
        const cards = document.querySelectorAll('.random-gradient-card');
        cards.forEach(card => {
            const color1 = getRandomPastelColor();
            const color2 = getRandomPastelColor();
            card.style.background = `linear-gradient(135deg, ${color1}, ${color2})`;
        });
    }

    document.addEventListener('DOMContentLoaded', applyRandomGradients);
</script>
@endsection
