<?php

namespace App\Http\Controllers;

use App\Contracts\ExerciseAttemptServiceContract;
use App\Contracts\RecomendacionServiceContract;
use App\Models\Ejercicio;
use App\Services\ExerciseEvaluatorResolver;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EjercicioController extends Controller
{
    public function __construct(
        protected RecomendacionServiceContract $recomendacionService,
        protected ExerciseEvaluatorResolver $exerciseEvaluatorResolver,
        protected ExerciseAttemptServiceContract $exerciseAttemptService,
    ) {}

    /**
     * Muestra el catálogo de ejercicios interactivos disponibles.
     */
    public function index(Request $request): View
    {
        $habilidadFiltro = $request->input('habilidad');

        $query = Ejercicio::with(['leccion.course', 'tipoAcorde'])->latest();
        if ($habilidadFiltro) {
            $query->where('habilidad', $habilidadFiltro);
        }

        $ejercicios = $query->paginate(9);

        // Habilidades únicas para filtro
        $habilidades = Ejercicio::distinct()->pluck('habilidad');

        // Intentos previos del usuario actual
        $intentosUsuario = auth()->user()->intentos()
            ->latest()
            ->get()
            ->groupBy('ejercicio_id');

        // Diagnóstico rápido de recomendación
        $diagnostico = $this->recomendacionService->obtenerDiagnostico(auth()->user());

        return view('ejercicios.index', [
            'ejercicios' => $ejercicios,
            'habilidades' => $habilidades,
            'habilidadSeleccionada' => $habilidadFiltro,
            'intentosUsuario' => $intentosUsuario,
            'diagnostico' => $diagnostico,
        ]);
    }

    /**
     * Pantalla interactiva para resolver el ejercicio.
     */
    public function show(Ejercicio $ejercicio): View
    {
        $ejercicio->load(['leccion.course', 'tipoAcorde']);

        $ultimosIntentos = auth()->user()->intentos()
            ->where('ejercicio_id', $ejercicio->id)
            ->latest()
            ->take(5)
            ->get();

        return view('ejercicios.show', [
            'ejercicio' => $ejercicio,
            'ultimosIntentos' => $ultimosIntentos,
        ]);
    }

    /**
     * Corrección automática en el Back-End y registro del intento con progreso.
     */
    public function responder(Request $request, Ejercicio $ejercicio)
    {
        $request->validate([
            'respuesta' => ['required', 'string'],
            'tiempo_segundos' => ['nullable', 'integer'],
        ], [
            'respuesta.required' => 'Debes seleccionar o ingresar una respuesta antes de enviar.',
        ]);

        $respuestaUsuario = trim($request->input('respuesta'));
        $respuestaCorrecta = trim($ejercicio->respuesta_correcta);

        $modalidad = $ejercicio->modalidad ?: 'clasica';
        $esCorrecta = $this->exerciseEvaluatorResolver
            ->resolve($modalidad)
            ->evaluate($ejercicio, $respuestaUsuario);

        $intento = $this->exerciseAttemptService->record(
            $request->user(),
            $ejercicio,
            $respuestaUsuario,
            $esCorrecta,
            $request->filled('tiempo_segundos') ? $request->integer('tiempo_segundos') : null,
        );
        $puntos = $intento->puntaje_obtenido;
        $explicacion = $intento->explicacion_resultado;

        // Buscar siguiente ejercicio
        $siguienteEjercicio = Ejercicio::where('id', '>', $ejercicio->id)->first();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'es_correcta' => $esCorrecta,
                'explicacion' => $explicacion,
                'respuesta_correcta' => $respuestaCorrecta,
                'puntos' => $puntos,
                'siguiente_id' => $siguienteEjercicio?->id,
            ]);
        }

        return redirect()->route('ejercicios.show', $ejercicio)
            ->with($esCorrecta ? 'resultado_exito' : 'resultado_error', $explicacion);
    }
}
