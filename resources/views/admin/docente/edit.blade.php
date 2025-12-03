@extends('layouts.admin')
@section('title', 'Editar Docente')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Editar Docente</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.docentes.update', $docente) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres', $docente->nombres) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="apellido_paterno" class="form-label">Apellido Paterno</label>
                            <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno', $docente->apellido_paterno) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="apellido_materno" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno', $docente->apellido_materno) }}" required oninput="this.value = this.value.toUpperCase();">
                        </div>
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni" value="{{ old('dni', $docente->dni) }}" required pattern="^[0-9]{8}$" maxlength="8" minlength="8" inputmode="numeric" title="El DNI debe tener exactamente 8 dígitos" oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                            <div class="invalid-feedback" id="dniFeedback">El DNI debe tener exactamente 8 dígitos.</div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $docente->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $docente->telefono) }}">
                        </div>
                        <div id="aulas-container">
                            <label class="form-label">Aulas (Grado y Sección)</label>
                            @php
                                $aulas_actuales = array_map(null, $grados_seleccionados, $secciones_seleccionadas);
                            @endphp
                            @foreach($aulas_actuales as $idx => $aula)
                            <div class="row g-2 mb-2 aula-row">
                                <div class="col-6">
                                    <select name="grados[]" class="form-select grado-select" required>
                                        <option value="">Seleccione grado</option>
                                        @foreach($grados as $grado)
                                            <option value="{{ $grado->id }}" {{ $grado->id == $aula[0] ? 'selected' : '' }}>{{ $grado->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <select name="secciones[]" class="form-select seccion-select" required>
                                        <option value="">Seleccione sección</option>
                                        @foreach($seccions as $seccion)
                                            <option value="{{ $seccion->id }}" data-grado="{{ $seccion->grado_id }}" {{ $seccion->id == $aula[1] ? 'selected' : '' }}>{{ $seccion->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-1 d-flex align-items-center">
                                    <button type="button" class="btn btn-danger btn-remove-aula" style="display:{{ $idx == 0 && count($aulas_actuales) == 1 ? 'none' : '' }}"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-success mb-3" id="btn-add-aula"><i class="fas fa-plus"></i> Agregar aula</button>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.docentes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const container = document.getElementById('aulas-container');
                            const btnAdd = document.getElementById('btn-add-aula');
                            btnAdd.addEventListener('click', function() {
                                const rows = container.querySelectorAll('.aula-row');
                                const newRow = rows[0].cloneNode(true);
                                newRow.querySelectorAll('select').forEach(sel => sel.value = '');
                                newRow.querySelector('.btn-remove-aula').style.display = '';
                                container.appendChild(newRow);
                                updateRemoveButtons();
                                updateSeccionOptions();
                            });
                            function updateRemoveButtons() {
                                const rows = container.querySelectorAll('.aula-row');
                                rows.forEach((row, idx) => {
                                    const btn = row.querySelector('.btn-remove-aula');
                                    btn.style.display = rows.length > 1 ? '' : 'none';
                                    btn.onclick = function() {
                                        if (rows.length > 1) row.remove();
                                        updateSeccionOptions();
                                    };
                                });
                            }
                            function updateSeccionOptions() {
                                const rows = container.querySelectorAll('.aula-row');
                                let used = new Set();
                                rows.forEach(row => {
                                    const grado = row.querySelector('.grado-select').value;
                                    const seccion = row.querySelector('.seccion-select').value;
                                    if (grado && seccion) used.add(grado + '-' + seccion);
                                });
                                rows.forEach(row => {
                                    const gradoSel = row.querySelector('.grado-select');
                                    const seccionSel = row.querySelector('.seccion-select');
                                    const currentGrado = gradoSel.value;
                                    const currentSeccion = seccionSel.value;
                                    Array.from(seccionSel.options).forEach(opt => {
                                        if (!opt.value) return opt.style.display = '';
                                        // Mostrar solo secciones del grado seleccionado
                                        opt.style.display = (opt.getAttribute('data-grado') === currentGrado) ? '' : 'none';
                                        // Ocultar si la combinación ya está usada en otra fila
                                        if (used.has(currentGrado + '-' + opt.value) && opt.value !== currentSeccion) {
                                            opt.style.display = 'none';
                                        }
                                    });
                                });
                            }
                            container.addEventListener('change', function(e) {
                                if (e.target.classList.contains('grado-select') || e.target.classList.contains('seccion-select')) {
                                    updateSeccionOptions();
                                }
                            });
                            updateRemoveButtons();
                            updateSeccionOptions();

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
                            if (dniInput) {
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
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
