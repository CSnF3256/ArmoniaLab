@push('scripts')
<script>
const leccionSeleccionada = @json((string) $leccionSeleccionada);

async function cargarLecciones(courseId, preseleccionarId = null) {
    const select = document.getElementById('leccion_id');
    select.disabled = true;
    select.innerHTML = '<option value="">Cargando lecciones...</option>';

    if (!courseId) {
        select.innerHTML = '<option value="">-- Primero elija un curso --</option>';
        return;
    }

    try {
        const response = await fetch(`/api/cursos/${courseId}/lecciones`);
        if (!response.ok) throw new Error('No fue posible cargar las lecciones');
        const lecciones = await response.json();
        select.innerHTML = '<option value="">-- Seleccionar Lección --</option>';

        lecciones.forEach(leccion => {
            const option = document.createElement('option');
            option.value = leccion.id;
            option.textContent = `${leccion.titulo} [Habilidad: ${leccion.habilidad}]`;
            option.selected = String(leccion.id) === String(preseleccionarId);
            select.appendChild(option);
        });
        select.disabled = false;
    } catch (error) {
        select.innerHTML = '<option value="">Error al cargar lecciones</option>';
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const curso = document.getElementById('course_id');
    const modalidad = document.getElementById('modalidad');
    const camposInteractivos = document.getElementById('campos-interactivos');
    const audioCheckbox = document.getElementById('audio_captura');
    const audioConfig = document.getElementById('audio-config');
    const audioNota = document.getElementById('audio_nota_objetivo');

    if (curso?.value) cargarLecciones(curso.value, leccionSeleccionada);

    function toggleCamposInteractivos() {
        const modalidadesAvanzadas = ['construccion_visual', 'progresion_funcional'];
        if (camposInteractivos) {
            camposInteractivos.style.display = modalidadesAvanzadas.includes(modalidad?.value) ? 'block' : 'none';
        }
    }

    function toggleAudioConfig() {
        const activo = Boolean(audioCheckbox?.checked);
        if (audioConfig) audioConfig.style.display = activo ? 'block' : 'none';
        if (audioNota) audioNota.required = activo;
    }

    modalidad?.addEventListener('change', toggleCamposInteractivos);
    audioCheckbox?.addEventListener('change', toggleAudioConfig);
    toggleCamposInteractivos();
    toggleAudioConfig();
});
</script>
@endpush
