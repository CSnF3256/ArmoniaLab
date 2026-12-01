<?php

namespace App\Services;

use App\Contracts\ExerciseAttemptServiceContract;
use App\Models\Ejercicio;
use App\Models\Intento;
use App\Models\ProgresoLeccion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class ExerciseAttemptService implements ExerciseAttemptServiceContract
{
    public function record(
        User $user,
        Ejercicio $exercise,
        string $answer,
        bool $isCorrect,
        ?int $timeSeconds = null,
    ): Intento {
        return DB::transaction(function () use ($user, $exercise, $answer, $isCorrect, $timeSeconds): Intento {
            $attempt = Intento::create([
                'user_id' => $user->id,
                'ejercicio_id' => $exercise->id,
                'respuesta_usuario' => $answer,
                'es_correcta' => $isCorrect,
                'puntaje_obtenido' => $isCorrect ? $exercise->puntos : 0,
                'explicacion_resultado' => $this->feedback($exercise, $isCorrect),
                'tiempo_segundos' => $timeSeconds,
                'habilidad' => $exercise->habilidad,
            ]);

            $this->updateProgress($user, $exercise, $isCorrect);

            return $attempt;
        });
    }

    private function updateProgress(User $user, Ejercicio $exercise, bool $isCorrect): void
    {
        if (! $exercise->leccion_id) {
            return;
        }

        $progress = ProgresoLeccion::firstOrCreate(
            [
                'user_id' => $user->id,
                'leccion_id' => $exercise->leccion_id,
            ],
            [
                'estatus' => 'en_progreso',
                'intentos_totales' => 0,
                'intentos_correctos' => 0,
            ],
        );

        $progress->increment('intentos_totales');

        if ($isCorrect) {
            $progress->increment('intentos_correctos');
            $progress->forceFill([
                'estatus' => 'completada',
                'fecha_completado' => now(),
            ])->save();
        }
    }

    private function feedback(Ejercicio $exercise, bool $isCorrect): string
    {
        if ($isCorrect) {
            return '¡Respuesta correcta! '.($exercise->explicacion ?? 'Has aplicado correctamente las reglas armónicas.');
        }

        return 'Respuesta incorrecta. '.($exercise->explicacion ?? "La respuesta esperada era: {$exercise->respuesta_correcta}.");
    }
}
