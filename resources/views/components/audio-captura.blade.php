<div class="card audio-captura-card mt-4" id="audio-captura-panel">
    <div class="audio-captura-top">
        <div class="audio-title-group">
            <div class="audio-mic-icon">🎙️</div>
            <div>
                <h3 style="margin:0;font-size:1.1rem;color:#1e1b4b;">Entrada de micrófono en tiempo real</h3>
                <p style="margin:0;font-size:.88rem;color:#6b7280;">Comprueba tu interpretación instrumental o vocal mientras resuelves el ejercicio.</p>
            </div>
        </div>
        <span class="audio-device-badge" id="audio-device-status">
            ⚪ Sin dispositivo activo
        </span>
    </div>

    <div class="audio-controls-row">
        <button type="button" class="btn-mic-primary" id="audio-start-btn">
            🎤 Activar micrófono
        </button>
        <button type="button" class="btn-mic-stop" id="audio-stop-btn">
            ⏹ Detener captura
        </button>
        <button type="button" class="btn-audio-calibrate" id="audio-calibrate-btn">
            🎚️ Recalibrar ruido
        </button>
    </div>

    <div class="audio-error-alert" id="audio-error-msg" role="alert"></div>

    <div class="audio-meter-wrapper">
        <div class="audio-meter-header">
            <span>Nivel de entrada (VU · ArmoníaLab)</span>
            <span id="audio-db-label">0%</span>
        </div>
        <div class="audio-meter-bar-bg">
            <div class="audio-meter-bar-fill" id="audio-level-bar"></div>
        </div>
        <canvas id="audio-visualizer" class="audio-canvas-box" width="600" height="70"></canvas>
    </div>

    @if($ejercicio->audioTargetNote())
    <div class="audio-recognition" id="audio-recognition-panel">
        <div class="audio-recognition-grid">
            <div class="audio-recognition-item">
                <span class="audio-recognition-label">Nota esperada</span>
                <strong id="audio-target-note">{{ $ejercicio->audioTargetNote() }}</strong>
            </div>
            <div class="audio-recognition-item">
                <span class="audio-recognition-label">Nota detectada</span>
                <strong class="audio-tuner-note" id="audio-detected-note" aria-live="polite">—</strong>
            </div>
            <div class="audio-recognition-item">
                <span class="audio-recognition-label">Frecuencia detectada</span>
                <strong id="audio-frequency">— Hz</strong>
            </div>
            <div class="audio-recognition-item">
                <span class="audio-recognition-label">Desviación</span>
                <strong id="audio-deviation">— cents</strong>
            </div>
        </div>
        <div class="audio-recognition-result" id="audio-recognition-result" aria-live="polite">
            Activa el micrófono y toca una sola nota.
        </div>
        <p style="margin:.6rem 0 0;color:#6b7280;font-size:.8rem;">Una desviación positiva indica que la nota está aguda; una negativa, grave.</p>
        <p style="margin:.6rem 0 0;color:#6b7280;font-size:.8rem;">
            El análisis se realiza en este navegador. ArmoníaLab no graba ni envía tu audio al servidor.
        </p>
    </div>
    @endif
</div>

@push('scripts')
<script>
window.audioTargetNote = @json($ejercicio->audioTargetNote());
</script>
<script src="{{ asset('js/audio-captura.js') }}"></script>
@endpush
