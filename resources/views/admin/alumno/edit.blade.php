@extends('layouts.admin')

@section('title', 'Editar Alumno')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Alumno: {{ $alumno->nombres }} {{ $alumno->apellido_paterno }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.alumnos.update', $alumno) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres', $alumno->nombres) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="apellido_paterno" class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno', $alumno->apellido_paterno) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="apellido_materno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno', $alumno->apellido_materno) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni" value="{{ old('dni', $alumno->dni) }}" required pattern="^[0-9]{8}$" maxlength="8" minlength="8" inputmode="numeric" title="El DNI debe tener exactamente 8 dígitos" oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                            <div class="invalid-feedback" id="dniFeedback">El DNI debe tener exactamente 8 dígitos.</div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nivel" class="form-label">Nivel</label>
                                <select class="form-select" id="nivel" name="nivel" required onchange="filtrarGrados()">
                                    <option value="">Seleccione un nivel</option>
                                    <option value="inicial" {{ old('nivel', $alumno->nivel) == 'inicial' ? 'selected' : '' }}>Inicial</option>
                                    <option value="primaria" {{ old('nivel', $alumno->nivel) == 'primaria' ? 'selected' : '' }}>Primaria</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="grado_id" class="form-label">Grado</label>
                                <select class="form-select" id="grado_id" name="grado_id" required onchange="filtrarSecciones()">
                                    <option value="">Seleccione un grado</option>
                                    @foreach($grados as $grado)
                                        <option value="{{ $grado->id }}" data-nivel="{{ $grado->nivel }}" {{ $alumno->grado_id == $grado->id ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="seccion_id" class="form-label">Sección</label>
                                <select class="form-select" id="seccion_id" name="seccion_id" required>
                                    <option value="">Seleccione una sección</option>
                                    @foreach($seccions as $seccion)
                                        <option value="{{ $seccion->id }}" data-grado="{{ $seccion->grado_id }}" {{ $alumno->seccion_id == $seccion->id ? 'selected' : '' }}>{{ $seccion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.alumnos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar
                            </button>
                        </div>
                    </form>
                    <script>
                    (function(){
                        function norm(v){ return (v||'').toString().trim().toLowerCase(); }

                        function filtrarGrados() {
                            var nivel = norm(document.getElementById('nivel').value);
                            var gradoSelect = document.getElementById('grado_id');
                            Array.from(gradoSelect.options).forEach(function(option) {
                                if (!option.value) return; // Omitir placeholder
                                var optNivel = norm(option.getAttribute('data-nivel'));
                                option.style.display = (nivel === '' || optNivel === nivel) ? '' : 'none';
                            });
                            // Si el grado seleccionado ya no corresponde al nivel, limpiar
                            if (gradoSelect.selectedOptions.length && gradoSelect.selectedOptions[0].style.display === 'none') {
                                gradoSelect.value = '';
                            }
                            // Actualizar secciones para que queden ocultas o filtradas acorde
                            filtrarSecciones();
                        }

                        function filtrarSecciones() {
                            var gradoId = document.getElementById('grado_id').value;
                            var seccionSelect = document.getElementById('seccion_id');
                            Array.from(seccionSelect.options).forEach(function(option) {
                                if (!option.value) return; // Omitir el placeholder
                                option.style.display = (gradoId && option.getAttribute('data-grado') === gradoId) ? '' : 'none';
                            });
                            // Si la sección seleccionada no corresponde al grado, limpiar
                            if (seccionSelect.selectedOptions.length && seccionSelect.selectedOptions[0].style.display === 'none') {
                                seccionSelect.value = '';
                            }
                        }

                        document.addEventListener('DOMContentLoaded', function() {
                            // Inicializar filtros según valores actuales (útil en edición)
                            filtrarGrados();
                            filtrarSecciones();

                            // Validación cliente para DNI
                            var dniInput = document.getElementById('dni');
                            var dniFeedback = document.getElementById('dniFeedback');
                            function validarDni() {
                                var val = (dniInput.value || '').toString().trim();
                                var ok = /^[0-9]{8}$/.test(val);
                                if (!ok) {
                                    dniInput.classList.add('is-invalid');
                                    if (dniFeedback) dniFeedback.textContent = 'El DNI debe tener exactamente 8 dígitos (solo números).';
                                } else {
                                    dniInput.classList.remove('is-invalid');
                                }
                                return ok;
                            }
                            dniInput.addEventListener('input', function() { validarDni(); });
                            var form = dniInput.closest('form');
                            if (form) {
                                form.addEventListener('submit', function(e) {
                                    if (!validarDni()) {
                                        e.preventDefault();
                                        dniInput.focus();
                                    }
                                });
                            }
                        });

                        // Exponer funciones en el scope global para los atributos onchange
                        window.filtrarGrados = filtrarGrados;
                        window.filtrarSecciones = filtrarSecciones;
                    })();
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
