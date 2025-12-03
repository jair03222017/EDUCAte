@extends('layouts.app')

@section('title', 'Examen - ' . $contenido->titulo)

@section('content')
<style>
    body {
        background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
        font-family: 'Poppins', sans-serif;
        margin: 0;
        position: relative;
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

    .card-exam {
        background: #fff;
        border-radius: 1.5rem;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        padding: 2rem;
        position: relative;
        z-index: 1;
    }

    .question-number {
        background-color: var(--accent);
        color: white;
        font-weight: bold;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 1rem;
    }

    .question-title {
        font-weight: bold;
        color: #333;
    }

    .exam-title {
        font-size: 2rem;
        color: var(--primary);
        font-weight: bold;
    }

    .submit-button {
        background-color: var(--accent);
        color: white;
        font-weight: bold;
        padding: 0.75rem 2rem;
        border-radius: 999px;
        transition: background-color 0.3s ease;
    }

    .submit-button:hover {
        filter: brightness(0.95);
    }

    #timer {
        font-weight: bold;
        color: var(--accent);
    }
</style>

<!-- Burbujas flotantes -->
<div class="bubble bubble1"></div>
<div class="bubble bubble2"></div>
<div class="bubble bubble3"></div>
<div class="bubble bubble4"></div>

<!-- Examen -->
<div class="container py-5 position-relative" style="z-index: 1;">
    <div class="card-exam mx-auto" style="width: 95%; max-width: 2000px;">
        
        <div class="d-flex justify-content-end mb-3">
            <span class="me-2"><i class="bi bi-alarm"></i> <strong>Tiempo restante:</strong></span>
            <span id="timer">30:00</span>
        </div>

        <div class="text-center mb-5">
            <h1 class="exam-title">{{ $contenido->titulo }}</h1>
            <p class="text-muted">Lee cuidadosamente cada pregunta y selecciona la respuesta correcta</p>
        </div>

        <form method="POST" action="{{ route('student.examen.submit', $contenido) }}">
            @csrf

            @foreach($contenido->preguntas as $index => $pregunta)
                <div class="mb-5">
                    <div class="d-flex align-items-start mb-3">
                        <div class="question-number">{{ $index + 1 }}</div>
                        <div>
                            <h5 class="question-title">{!! $pregunta->enunciado !!}</h5>
                            @if($pregunta->imagen)
                                <img src="{{ $pregunta->imagen }}" class="img-fluid rounded mt-2" alt="Imagen de la pregunta">
                            @endif
                        </div>
                    </div>

                    <div class="ms-5">
                        @foreach($pregunta->opciones as $opcion)
                            <div class="form-check mb-2">
                                <input 
                                    class="form-check-input" 
                                    type="radio" 
                                    name="respuestas[{{ $pregunta->id }}]" 
                                    id="opcion-{{ $opcion->id }}" 
                                    value="{{ $opcion->id }}"
                                >
                                <label class="form-check-label" for="opcion-{{ $opcion->id }}">
                                    {!! $opcion->texto !!}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="text-center mt-4">
                <button type="submit" class="submit-button">
                    ✨ Enviar Examen
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Temporizador -->
<script>
    let timeLeft = 30 * 60;
    const timerElement = document.getElementById('timer');

    function updateTimer() {
        const minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        timerElement.textContent = `${minutes}:${seconds}`;

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            alert('¡Tiempo terminado! El examen se enviará automáticamente.');
            document.querySelector('form').submit();
        } else {
            timeLeft--;
        }
    }

    const timerInterval = setInterval(updateTimer, 1000);
</script>
@endsection