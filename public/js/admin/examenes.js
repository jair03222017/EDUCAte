// Función para agregar nuevas preguntas
function agregarPregunta() {
    const container = document.getElementById('preguntas-container');
    const id = Date.now();
    
    const preguntaHTML = `
        <div class="pregunta bg-white p-4 rounded shadow mb-4 relative" id="pregunta-${id}">
            <button type="button" class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs" onclick="eliminarPregunta(${id})">X</button>
            
            <div class="mb-3">
                <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Enunciado de la pregunta..." required></textarea>
            </div>
            
            <div class="mb-3">
                <select class="tipo-pregunta shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" onchange="cambiarTipoPregunta(${id})">
                    <option value="opcion-multiple">Opción múltiple</option>
                    <option value="verdadero-falso">Verdadero/Falso</option>
                    <option value="respuesta-corta">Respuesta corta</option>
                </select>
            </div>
            
            <div class="opciones space-y-2" id="opciones-${id}">
                <!-- Opciones se generan dinámicamente -->
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', preguntaHTML);
    cambiarTipoPregunta(id);
}

// Cambiar tipo de pregunta
function cambiarTipoPregunta(id) {
    const tipo = document.querySelector(`#pregunta-${id} .tipo-pregunta`).value;
    const opcionesContainer = document.getElementById(`opciones-${id}`);
    
    opcionesContainer.innerHTML = '';
    
    if (tipo === 'opcion-multiple') {
        opcionesContainer.innerHTML = `
            <div class="opcion flex items-center space-x-2">
                <input type="text" class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline flex-grow" placeholder="Opción 1" required>
                <label class="flex items-center">
                    <input type="checkbox" class="form-checkbox">
                    <span class="ml-2 text-sm">Correcta</span>
                </label>
            </div>
            <div class="opcion flex items-center space-x-2">
                <input type="text" class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline flex-grow" placeholder="Opción 2" required>
                <label class="flex items-center">
                    <input type="checkbox" class="form-checkbox">
                    <span class="ml-2 text-sm">Correcta</span>
                </label>
            </div>
            <button type="button" class="mt-2 bg-gray-500 hover:bg-gray-700 text-white text-xs font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline" onclick="agregarOpcion(${id})">
                + Añadir opción
            </button>
        `;
    }
    else if (tipo === 'verdadero-falso') {
        opcionesContainer.innerHTML = `
            <div class="flex items-center space-x-4">
                <label class="flex items-center">
                    <input type="radio" name="vf-${id}" value="true" class="form-radio" checked>
                    <span class="ml-2">Verdadero</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="vf-${id}" value="false" class="form-radio">
                    <span class="ml-2">Falso</span>
                </label>
            </div>
        `;
    }
    else if (tipo === 'respuesta-corta') {
        opcionesContainer.innerHTML = `
            <div class="opcion">
                <label class="block text-gray-700 text-sm font-bold mb-1">Respuesta correcta:</label>
                <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
        `;
    }
}

// Añadir opciones a preguntas múltiples
function agregarOpcion(preguntaId) {
    const container = document.querySelector(`#opciones-${preguntaId}`);
    const count = container.querySelectorAll('.opcion').length + 1;
    
    const opcionHTML = `
        <div class="opcion flex items-center space-x-2">
            <input type="text" class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline flex-grow" placeholder="Opción ${count}" required>
            <label class="flex items-center">
                <input type="checkbox" class="form-checkbox">
                <span class="ml-2 text-sm">Correcta</span>
            </label>
        </div>
    `;
    
    // Insertar antes del botón de añadir
    const addButton = container.querySelector('button');
    if (addButton) {
        addButton.insertAdjacentHTML('beforebegin', opcionHTML);
    } else {
        container.insertAdjacentHTML('beforeend', opcionHTML);
    }
}

// Eliminar pregunta
function eliminarPregunta(id) {
    const pregunta = document.getElementById(`pregunta-${id}`);
    pregunta.remove();
}