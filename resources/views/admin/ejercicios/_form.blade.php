@php
    $isEditing = $ejercicio !== null;
    $metadata = $isEditing ? ($ejercicio->metadata ?? []) : [];
    $opciones = array_pad($isEditing ? ($ejercicio->datos_pregunta['opciones'] ?? []) : [], 4, '');
    $cursoSeleccionado = old('course_id', $isEditing ? $ejercicio->leccion?->course_id : null);
@endphp

<div class="cascading-section mb-4">
    <div class="form-grid">
        <div>
            <label for="course_id">1. Seleccionar Curso *</label>
            <select id="course_id" name="course_id" required onchange="cargarLecciones(this.value)">
                <option value="">-- Elige un Curso --</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->id }}" @selected($cursoSeleccionado == $curso->id)>{{ $curso->title }} ({{ $curso->level }})</option>
                @endforeach
            </select>
            @error('course_id') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="leccion_id">2. Lección Correspondiente (Dropdown Dependiente) *</label>
            <select id="leccion_id" name="leccion_id" required disabled>
                <option value="">-- Primero elija un curso --</option>
            </select>
            <p class="field-help text-sm text-muted">Cargado dinámicamente según el curso seleccionado.</p>
            @error('leccion_id') <p class="error">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

<div class="form-grid mb-3">
    <div>
        <label for="tipo_acorde_id">Tipo de Acorde Asociado (opcional)</label>
        <select id="tipo_acorde_id" name="tipo_acorde_id">
            <option value="">-- Ninguno / Ejercicio de intervalos --</option>
            @foreach($tiposAcordes as $tipoAcorde)
                <option value="{{ $tipoAcorde->id }}" @selected(old('tipo_acorde_id', $isEditing ? $ejercicio->tipo_acorde_id : null) == $tipoAcorde->id)>
                    {{ $tipoAcorde->nombre }} ({{ $tipoAcorde->simbolo ?: 'M' }})
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="habilidad">Habilidad Musical Evaluada *</label>
        <input id="habilidad" name="habilidad" type="text" value="{{ old('habilidad', $isEditing ? $ejercicio->habilidad : '') }}" placeholder="Ej: Tríadas Mayores" required>
        @error('habilidad') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="form-grid mb-3">
    <div>
        <label for="dificultad">Dificultad *</label>
        <select id="dificultad" name="dificultad" required>
            @foreach(['Fácil', 'Medio', 'Avanzado'] as $dificultad)
                <option value="{{ $dificultad }}" @selected(old('dificultad', $isEditing ? $ejercicio->dificultad : 'Fácil') === $dificultad)>{{ $dificultad }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="tipo">Tipo de Ejercicio *</label>
        <select id="tipo" name="tipo" required>
            @foreach(['opcion_multiple' => 'Opción Múltiple', 'identificar_notas' => 'Identificar Notas', 'construir_acorde' => 'Construcción en Teclado', 'intervalo' => 'Cálculo de Intervalo'] as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(old('tipo', $isEditing ? $ejercicio->tipo : 'opcion_multiple') === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-grid mb-3">
    <div>
        <label for="modalidad">Modalidad de Presentación *</label>
        <select id="modalidad" name="modalidad" required>
            @foreach($modalidades as $valor => $etiqueta)
                <option value="{{ $valor }}" @selected(old('modalidad', $isEditing ? ($ejercicio->modalidad ?? 'clasica') : 'clasica') === $valor)>{{ $etiqueta }}</option>
            @endforeach
        </select>
        <p class="field-help text-sm text-muted">Define cómo se presenta la pregunta al estudiante.</p>
        @error('modalidad') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="metadata_pista">Pista visible (opcional)</label>
        <input id="metadata_pista" name="metadata_pista" type="text" value="{{ old('metadata_pista', $metadata['pista'] ?? '') }}" placeholder="Ej: Recuerda la fórmula [0, 4, 7]">
    </div>
</div>

<div class="form-grid mb-3">
    <div>
        <label for="metadata_tiempo_limite">Tiempo límite en segundos (0 = sin límite)</label>
        <input id="metadata_tiempo_limite" name="metadata_tiempo_limite" type="number" min="0" max="600" value="{{ old('metadata_tiempo_limite', $metadata['tiempo_limite'] ?? 0) }}">
    </div>
    <div></div>
</div>

<div class="options-creation-box p-3 mb-3" style="border-color:#c4b5fd;background:#f5f3ff;">
    <label style="display:flex;align-items:center;gap:.6rem;">
        <input id="audio_captura" name="audio_captura" type="checkbox" value="1" @checked(old('audio_captura', $metadata['audio_captura'] ?? false)) style="width:auto;">
        <strong>🎙️ Activar reconocimiento de nota por micrófono</strong>
    </label>
    <div id="audio-config" class="mt-2">
        <label for="audio_nota_objetivo">Nota objetivo *</label>
        <input id="audio_nota_objetivo" name="audio_nota_objetivo" type="text" value="{{ old('audio_nota_objetivo', $isEditing ? $ejercicio->audioTargetNote() : '') }}" placeholder="Ej: La4">
        <p class="field-help text-sm text-muted">Ingrese una sola nota con octava. Ejemplos: Mi2, Do4, Fa#4 o Sib3.</p>
        @error('audio_nota_objetivo') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<div id="campos-interactivos" class="mb-3" style="display:none;">
    <div class="options-creation-box p-3" style="border-color:#a5b4fc;background:#eef2ff;">
        <h3>⚙️ Configuración avanzada (Drag & Drop / Progresión)</h3>
        <div class="form-grid mt-2">
            <div>
                <label for="metadata_contexto">Contexto armónico (opcional)</label>
                <input id="metadata_contexto" name="metadata_contexto" type="text" value="{{ old('metadata_contexto', $metadata['contexto'] ?? '') }}" placeholder="Ej: Progresión I-IV-V-I en Do Mayor">
            </div>
            <div>
                <label for="metadata_reglas">Regla armónica visible (opcional)</label>
                <input id="metadata_reglas" name="metadata_reglas" type="text" value="{{ old('metadata_reglas', $metadata['reglas'] ?? '') }}" placeholder="Ej: La Dominante resuelve a la Tónica">
            </div>
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="pregunta">Pregunta o Enunciado del Ejercicio *</label>
    <textarea id="pregunta" name="pregunta" rows="3" required>{{ old('pregunta', $isEditing ? $ejercicio->pregunta : '') }}</textarea>
    @error('pregunta') <p class="error">{{ $message }}</p> @enderror
</div>

<div class="options-creation-box p-3 mb-3">
    <h3>Opciones de Respuesta</h3>
    @for($i = 0; $i < 4; $i++)
        <div class="mt-2">
            <label for="opcion_{{ $i + 1 }}">Opción {{ chr(65 + $i) }} {{ $i < 2 ? '*' : '(opcional)' }}</label>
            <input id="opcion_{{ $i + 1 }}" name="opcion_{{ $i + 1 }}" type="text" value="{{ old('opcion_'.($i + 1), $opciones[$i] ?? '') }}" @required($i < 2)>
            @error('opcion_'.($i + 1)) <p class="error">{{ $message }}</p> @enderror
        </div>
    @endfor
</div>

<div class="form-grid mb-3">
    <div>
        <label for="respuesta_correcta">Respuesta Correcta Exacta *</label>
        <input id="respuesta_correcta" name="respuesta_correcta" type="text" value="{{ old('respuesta_correcta', $isEditing ? $ejercicio->respuesta_correcta : '') }}" required>
        @error('respuesta_correcta') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="puntos">Puntos *</label>
        <input id="puntos" name="puntos" type="number" min="1" max="100" value="{{ old('puntos', $isEditing ? $ejercicio->puntos : 10) }}" required>
    </div>
</div>

<div class="mb-4">
    <label for="explicacion">Explicación / Retroalimentación</label>
    <textarea id="explicacion" name="explicacion" rows="3">{{ old('explicacion', $isEditing ? $ejercicio->explicacion : '') }}</textarea>
</div>

<div class="actions">
    <button type="submit" class="button large">{{ $submitLabel }}</button>
    <a href="{{ route('admin.ejercicios.index') }}" class="button secondary">Cancelar</a>
</div>
