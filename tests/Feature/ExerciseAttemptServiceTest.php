<?php

namespace Tests\Feature;

use App\Contracts\ExerciseAttemptServiceContract;
use App\Models\Course;
use App\Models\Ejercicio;
use App\Models\Leccion;
use App\Models\ProgresoLeccion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class ExerciseAttemptServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_intento_y_progreso_en_una_operacion(): void
    {
        [$student, $exercise] = $this->exerciseData();

        $attempt = $this->service()->record($student, $exercise, 'Do - Mi - Sol', true, 12);

        $this->assertTrue($attempt->es_correcta);
        $this->assertSame(20, $attempt->puntaje_obtenido);
        $this->assertSame(12, $attempt->tiempo_segundos);
        $this->assertDatabaseHas('progreso_lecciones', [
            'user_id' => $student->id,
            'leccion_id' => $exercise->leccion_id,
            'estatus' => 'completada',
            'intentos_totales' => 1,
            'intentos_correctos' => 1,
        ]);
    }

    public function test_revierte_el_intento_si_falla_la_actualizacion_del_progreso(): void
    {
        [$student, $exercise] = $this->exerciseData();
        $originalDispatcher = clone ProgresoLeccion::getEventDispatcher();
        ProgresoLeccion::creating(static function (): void {
            throw new RuntimeException('Fallo de progreso simulado.');
        });

        try {
            $this->service()->record($student, $exercise, 'Respuesta', false);
            $this->fail('La excepción esperada no fue lanzada.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Fallo de progreso simulado.', $exception->getMessage());
        } finally {
            ProgresoLeccion::setEventDispatcher($originalDispatcher);
        }

        $this->assertDatabaseMissing('intentos', [
            'user_id' => $student->id,
            'ejercicio_id' => $exercise->id,
        ]);
    }

    private function service(): ExerciseAttemptServiceContract
    {
        return $this->app->make(ExerciseAttemptServiceContract::class);
    }

    /** @return array{User, Ejercicio} */
    private function exerciseData(): array
    {
        $teacher = User::factory()->create(['role' => 'docente']);
        $student = User::factory()->create(['role' => 'estudiante']);
        $course = Course::create([
            'user_id' => $teacher->id,
            'title' => 'Curso transaccional',
            'description' => 'Curso para probar intentos.',
            'level' => 'Principiante',
            'status' => 'Publicado',
        ]);
        $lesson = Leccion::create([
            'course_id' => $course->id,
            'titulo' => 'Tríadas transaccionales',
            'contenido' => 'Contenido de prueba.',
            'habilidad' => 'Tríadas',
        ]);
        $exercise = Ejercicio::create([
            'leccion_id' => $lesson->id,
            'pregunta' => 'Construye Do mayor.',
            'tipo' => 'opcion_multiple',
            'modalidad' => 'clasica',
            'habilidad' => 'Tríadas',
            'dificultad' => 'Fácil',
            'datos_pregunta' => ['opciones' => ['Do - Mi - Sol', 'Do - Mib - Sol']],
            'respuesta_correcta' => 'Do - Mi - Sol',
            'explicacion' => 'Do mayor usa la fórmula [0, 4, 7].',
            'puntos' => 20,
        ]);

        return [$student, $exercise];
    }
}
