@extends('layouts.docente')

@section('title', 'Crear Nuevo Contenido')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Nuevo Contenido</h1>
        <a href="{{ route('docente.contenidos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('docente.contenidos.store') }}" id="contenido-form">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label for="modulo_id" class="form-label">Módulo</label>
                    <select class="form-select" id="modulo_id" name="modulo_id" required>
                        <option value="">Seleccione un módulo</option>
                        @foreach($modulos as $modulo)
                            <option value="{{ $modulo->id }}" {{ old('modulo_id') == $modulo->id ? 'selected' : '' }}>{{ $modulo->titulo }} ({{ $modulo->materia->nombre }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                </div>

                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select class="form-select" id="tipo" name="tipo" required onchange="toggleExamenFields()">
                        <option value="">Seleccione un tipo</option>
                        <option value="teoria" {{ old('tipo') == 'teoria' ? 'selected' : '' }}>Teoría</option>
                        <option value="examen" {{ old('tipo') == 'examen' ? 'selected' : '' }}>Examen</option>
                    </select>
                </div>

                <!-- Campos para teoría -->
                <div class="mb-3" id="teoria-fields">
                    <label for="editor" class="form-label">Contenido</label>

                    <!-- Editor Quill -->
                    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
                    <div id="editor" style="min-height:200px;">{!! old('contenido') !!}</div>
                    <input type="hidden" id="contenido-input" name="contenido" value="{{ old('contenido') }}">
                    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
                    <script src="https://unpkg.com/quill-image-resize-module@3.0.0/image-resize.min.js"></script>
                    <script src="https://unpkg.com/quill-image-uploader@1.2.3/dist/quill.imageUploader.min.js"></script>
                </div>

                <!-- Campos para examen -->
                <div class="mb-3" id="examen-fields" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Preguntas del Examen</h4>
                    </div>

                    <div id="preguntas-container">
                        <!-- Las preguntas se agregarán dinámicamente aquí -->
                    </div>
                </div>

                <div class="mb-3">
                    <label for="orden" class="form-label">Orden</label>
                    <input type="number" class="form-control" id="orden" name="orden" min="1" value="{{ old('orden') }}">
                    <small class="text-muted">Si se deja vacío, el sistema asignará automáticamente el siguiente número de orden para el tipo seleccionado dentro del módulo.</small>
                </div>

                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="visible" {{ old('estado', 'visible') == 'visible' ? 'selected' : '' }}>Visible</option>
                        <option value="oculto" {{ old('estado') == 'oculto' ? 'selected' : '' }}>Oculto</option>
                    </select>
                    <small class="text-muted">El estado controla si el contenido es visible para estudiantes.</small>
                </div>

                <button type="submit" class="btn btn-primary">Crear Contenido</button>
            </form>
        </div>
    </div>

<!-- Plantilla para pregunta -->
<template id="pregunta-template">
            <div class="card mb-3 pregunta-item">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pregunta <span class="pregunta-numero">1</span></h5>
            <button type="button" class="btn btn-sm btn-danger" onclick="eliminarPregunta(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Enunciado</label>
                <div class="enunciado-editor" data-name="preguntas[0][enunciado]" style="min-height:120px;"></div>
                <input type="hidden" class="pregunta-enunciado" name="preguntas[0][enunciado]" value="" required>
            </div>
            
            <!-- removed URL de Imagen field: images are inserted via the editor -->
            
            <div class="mb-3">
                <label class="form-label">Puntos</label>
                <input type="number" class="form-control pregunta-puntos" name="preguntas[0][puntos]" min="1" value="1" required>
            </div>
            
            <h6>Opciones:</h6>
            <div class="opciones-container mb-3">
                <!-- Opciones se agregarán aquí -->
            </div>
            
            <button type="button" class="btn btn-sm btn-secondary" onclick="agregarOpcion(this)">
                <i class="fas fa-plus"></i> Agregar Opción
            </button>
        </div>
</template>
</template>

<!-- Plantilla para opción -->
<template id="opcion-template">
    <div class="opcion-item mb-2 d-flex align-items-center">
        <div class="form-check me-2">
            <!-- Hidden para asegurar valor 0 si no está seleccionada -->
            <input type="hidden" 
                   class="input-correcta-fallback" 
                   name="preguntas[0][opciones][0][correcta]" 
                   value="0">

            <!-- Radio real -->
            <input class="form-check-input" type="radio"
                   name="preguntas[0][opciones][0][correcta]"
                   value="1"
                   onclick="marcarCorrecta(this)">
        </div>

        <input type="text" class="form-control me-2 opcion-texto" 
               name="preguntas[0][opciones][0][texto]" required>

        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarOpcion(this)">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</template>

<style>
    .btn-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    .pregunta-separador {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-top: .5rem;
    }
    .pregunta-separador hr {
        flex: 1 1 auto;
        margin: 0;
        border-top: 1px solid rgba(0,0,0,0.12);
    }
    /* No font selector: dejamos sólo estilos por defecto */
</style>


<script>
    let preguntaCount = 0;
    let preguntaQuills = [];

    function toggleExamenFields() {
        const tipo = document.getElementById('tipo').value;
        document.getElementById('teoria-fields').style.display = tipo === 'teoria' ? 'block' : 'none';
        document.getElementById('examen-fields').style.display = tipo === 'examen' ? 'block' : 'none';

        if (tipo === 'examen' && preguntaCount === 0) {
            agregarPregunta();
        }
    }

    function crearPreguntaClone() {
        const template = document.getElementById('pregunta-template');
        return template.content.cloneNode(true);
    }

    function initPreguntaEditor(preguntaNode, initialContent = '') {
        const editorDiv = preguntaNode.querySelector('.enunciado-editor');
        const hiddenInput = preguntaNode.querySelector('.pregunta-enunciado');
        if (!editorDiv || !hiddenInput) return null;
        try {
            const quill = new Quill(editorDiv, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image']
                    ],
                    imageResize: {},
                    imageUploader: {
                        upload: file => {
                            const form = new FormData();
                            form.append('image', file);
                            return fetch('{{ route('docente.contenidos.upload_image') }}', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: form
                            }).then(r => r.json()).then(result => {
                                console.log('image upload result', result);
                                if (result && result.success) return result.url;
                                throw new Error('Upload failed');
                            });
                        }
                    }
                }
            });
            if (initialContent) quill.root.innerHTML = initialContent;
            preguntaQuills.push({ node: preguntaNode, quill: quill, input: hiddenInput });
            return quill;
        } catch (err) {
            console.warn('No se pudo inicializar editor de enunciado:', err);
            return null;
        }
    }

    function crearSeparadorElement() {
        const div = document.createElement('div');
        div.className = 'pregunta-separador';
        div.innerHTML = '<hr><button type="button" class="btn btn-primary btn-circle" onclick="agregarPreguntaDespues(this)"><i class="fas fa-plus"></i></button><hr>';
        return div;
    }

    function agregarPregunta() {
        const container = document.getElementById('preguntas-container');
        const separator = container.querySelector('.pregunta-separador');
        const frag = crearPreguntaClone();
        const preguntaNode = frag.querySelector('.pregunta-item');
        if (separator) {
            container.insertBefore(frag, separator);
        } else {
            container.appendChild(frag);
            // si no hay separador, añadimos uno al final
            container.appendChild(crearSeparadorElement());
        }

        // Añadir 2 casillas de opción por defecto en la nueva pregunta
        // buscamos el botón de agregar opción dentro de la pregunta insertada
        const addBtn = preguntaNode.querySelector('button[onclick*="agregarOpcion"]');
        if (addBtn) {
            agregarOpcion(addBtn);
            agregarOpcion(addBtn);
        }

        actualizarNumerosPreguntas();

        // Inicializar editor del enunciado en la pregunta recién añadida
        const preguntas = container.querySelectorAll('.pregunta-item');
        const last = preguntas[preguntas.length - 1];
        if (last) initPreguntaEditor(last, '');
    }

    function agregarPreguntaDespues(button) {
        // El separador es único y está al final; al hacer clic añadimos una pregunta antes de él
        agregarPregunta();
    }

    function eliminarPregunta(button) {
        const pregunta = button.closest('.pregunta-item');
        pregunta.remove();
        actualizarNumerosPreguntas();
    }

    function actualizarNumerosPreguntas() {
        const preguntas = document.querySelectorAll('.pregunta-item');
        preguntaCount = preguntas.length;
        preguntas.forEach((pregunta, index) => {
            const preguntaIndex = index;
            pregunta.querySelector('.pregunta-numero').textContent = index + 1;

            // Actualizar todos los nombres dentro de esta pregunta
            const inputs = pregunta.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                let name = input.getAttribute('name');
                if (!name) return;
                name = name
                    .replace(/preguntas\[\d+\]/g, `preguntas[${preguntaIndex}]`)
                    .replace(/opciones\[\d+\]\[\d+\]/g, (match) => {
                        const parts = match.match(/opciones\[(\d+)\]\[(\d+)\]/);
                        return `opciones[${preguntaIndex}][${parts[2]}]`;
                    });
                input.setAttribute('name', name);
            });
        });
    }

    function setupPreguntaEditors() {
        const preguntas = document.querySelectorAll('.pregunta-item');
        preguntas.forEach((pregunta) => {
            if (pregunta.dataset.editorInitialized) return;
            const editorDiv = pregunta.querySelector('.enunciado-editor');
            if (editorDiv) {
                const initial = editorDiv.innerHTML || '';
                initPreguntaEditor(pregunta, initial);
                pregunta.dataset.editorInitialized = '1';
            }
        });
    }

    function agregarOpcion(button) {
        const pregunta = button.closest('.pregunta-item');
        const opcionesContainer = pregunta.querySelector('.opciones-container');
        const template = document.getElementById('opcion-template');
        const clone = template.content.cloneNode(true);

        const preguntaIndex = Array.from(
            pregunta.parentNode.querySelectorAll('.pregunta-item')
        ).indexOf(pregunta);

        const opcionIndex = opcionesContainer.children.length;

        // Actualizar nombres de campos con índices explícitos
        const hiddenInput = clone.querySelector('input[type="hidden"]');
        const radioInput = clone.querySelector('input[type="radio"]');
        const textoInput = clone.querySelector('input[type="text"]');

        const baseName = `preguntas[${preguntaIndex}][opciones][${opcionIndex}]`;
        if (hiddenInput) hiddenInput.setAttribute('name', `${baseName}[correcta]`);
        if (radioInput) radioInput.setAttribute('name', `${baseName}[correcta]`);
        if (textoInput) textoInput.setAttribute('name', `${baseName}[texto]`);

        opcionesContainer.appendChild(clone);
    }

    function eliminarOpcion(button) {
        button.closest('.opcion-item').remove();
        const pregunta = button.closest('.pregunta-item');
        actualizarIndicesOpciones(pregunta);
    }

    function actualizarIndicesOpciones(pregunta) {
        const opcionesContainer = pregunta.querySelector('.opciones-container');
        const opciones = opcionesContainer.querySelectorAll('.opcion-item');

        const preguntaIndex = Array.from(
            pregunta.parentNode.querySelectorAll('.pregunta-item')
        ).indexOf(pregunta);

        opciones.forEach((opcion, index) => {
            const hiddenInput = opcion.querySelector('input[type="hidden"]');
            const radioInput = opcion.querySelector('input[type="radio"]');
            const textoInput = opcion.querySelector('input[type="text"]');
            const baseName = `preguntas[${preguntaIndex}][opciones][${index}]`;
            if (hiddenInput) hiddenInput.setAttribute('name', `${baseName}[correcta]`);
            if (radioInput) radioInput.setAttribute('name', `${baseName}[correcta]`);
            if (textoInput) textoInput.setAttribute('name', `${baseName}[texto]`);
        });
    }

    function marcarCorrecta(radio) {
        const pregunta = radio.closest('.pregunta-item');
        const opciones = pregunta.querySelectorAll('.opcion-item');

        opciones.forEach((opcion) => {
            const radioInput = opcion.querySelector('input[type="radio"]');
            const fallback = opcion.querySelector('input.input-correcta-fallback');
            if (radioInput === radio) {
                radioInput.checked = true;
                if (fallback) fallback.value = "1";
            } else {
                radioInput.checked = false;
                if (fallback) fallback.value = "0";
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleExamenFields();

        // Inicializar Quill con formato de fuente y tamaño, color + image resize + uploader
        try {
            // No registramos selector de tamaño ni de fuente (editor con opciones básicas)

            // Registrar módulos externos (proteger contra registros múltiples)
            if (!window.__quillModulesRegistered) {
                // Evitar registrar imageResize aquí porque algunos builds del módulo
                // ya se auto-registran al cargar el script y provocan el warning
                try {
                    if (window.QuillImageUploader || window.ImageUploader) Quill.register('modules/imageUploader', window.QuillImageUploader || window.ImageUploader);
                } catch(e) { console.warn('imageUploader register ignored', e); }
                window.__quillModulesRegistered = true;
            }

            var quill = new Quill('#editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image']
                    ],
                    imageResize: {},
                    imageUploader: {
                        upload: file => {
                            const form = new FormData();
                            form.append('image', file);
                            return fetch('{{ route('docente.contenidos.upload_image') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: form
                            }).then(response => response.json()).then(result => {
                                console.log('image upload result', result);
                                if (result && result.success) return result.url;
                                throw new Error('Upload failed');
                            }).catch(err => {
                                console.error('image upload error', err);
                                throw err;
                            });
                        }
                    }
                }
            });

            // No es necesario ajustar selectores de tamaño ni de fuente.

            // Establecer contenido inicial (si existe)
            var initial = {!! json_encode(old('contenido') ?? '') !!};
            if (initial) {
                quill.root.innerHTML = initial;
            }

            // Al enviar el formulario, pasamos el HTML al input oculto
            document.getElementById('contenido-form').addEventListener('submit', function(e) {
                const tipo = document.getElementById('tipo').value;
                if (tipo === 'teoria') {
                    document.getElementById('contenido-input').value = quill.root.innerHTML;
                } else {
                    document.getElementById('contenido-input').value = '';
                }
            });

            // Inicializar editores dentro de preguntas ya presentes y sincronizar en submit
            setupPreguntaEditors();
            const form = document.getElementById('contenido-form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    preguntaQuills.forEach(item => {
                        try {
                            if (item && item.quill && item.input) item.input.value = item.quill.root.innerHTML;
                        } catch (err) { console.warn('sync pregunta', err); }
                    });
                });
            }
        } catch (err) {
            console.warn('Quill no pudo inicializarse o no se cargaron módulos externos:', err);
        }
    });
</script>
@endsection