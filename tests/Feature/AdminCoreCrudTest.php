<?php

namespace Tests\Feature;

use App\Contracts\RecomendacionServiceContract;
use App\Models\Course;
use App\Models\Ejercicio;
use App\Models\Leccion;
use App\Models\TipoAcorde;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCoreCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogo_administrativo_no_consulta_intentos_ni_diagnostico(): void
    {
        $docente = User::factory()->create(['role' => 'docente']);
        $recomendacionService = \Mockery::mock(RecomendacionServiceContract::class);
        $recomendacionService->shouldNotReceive('obtenerDiagnostico');
        $this->app->instance(RecomendacionServiceContract::class, $recomendacionService);

        DB::connection()->enableQueryLog();
        DB::connection()->flushQueryLog();

        $response = $this->actingAs($docente)->get(route('admin.ejercicios.index'));

        $response->assertOk();
        $consultasIntentos = collect(DB::connection()->getQueryLog())
            ->pluck('query')
            ->filter(fn (string $sql) => str_contains(strtolower($sql), 'intentos'));

        $this->assertCount(0, $consultasIntentos);
    }

    public function test_admin_puede_editar_y_actualizar_tipo_de_acorde(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tipo = TipoAcorde::create([
            'nombre' => 'Acorde Temporal',
            'simbolo' => 'tmp',
            'categoria' => 'Tríadas',
            'intervalos_semitonos' => '[0, 4, 7]',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tipos-acordes.edit', $tipo))
            ->assertOk()
            ->assertSee('Editar Tipo de Acorde');

        $response = $this->actingAs($admin)
            ->put(route('admin.tipos-acordes.update', $tipo), [
                'nombre' => 'Novena Musical',
                'simbolo' => 'add9',
                'categoria' => 'Extendidos',
                'intervalos_semitonos' => '0, 4, 7, 14',
                'descripcion' => 'Actualizado desde el CRUD administrativo.',
            ]);

        $response->assertRedirect(route('admin.tipos-acordes.index'));
        $this->assertDatabaseHas('tipo_acordes', [
            'id' => $tipo->id,
            'nombre' => 'Novena Musical',
            'intervalos_semitonos' => '[0, 4, 7, 14]',
        ]);
    }

    public function test_admin_puede_editar_y_actualizar_ejercicio(): void
    {
        [$admin, $curso, $leccion, $tipo, $ejercicio] = $this->crearDatosDeEjercicio();

        $this->actingAs($admin)
            ->get(route('admin.ejercicios.edit', $ejercicio))
            ->assertOk()
            ->assertSee('Editar Ejercicio Interactivo');

        $response = $this->actingAs($admin)
            ->put(route('admin.ejercicios.update', $ejercicio), [
                'course_id' => $curso->id,
                'leccion_id' => $leccion->id,
                'tipo_acorde_id' => $tipo->id,
                'pregunta' => 'Pregunta actualizada',
                'tipo' => 'opcion_multiple',
                'habilidad' => 'Tríadas Actualizadas',
                'dificultad' => 'Medio',
                'modalidad' => 'clasica',
                'opcion_1' => 'Do - Mi - Sol',
                'opcion_2' => 'Do - Mib - Sol',
                'opcion_3' => 'Re - Fa - La',
                'opcion_4' => 'Mi - Sol - Si',
                'respuesta_correcta' => 'Do - Mi - Sol',
                'explicacion' => 'Retroalimentación actualizada.',
                'puntos' => 25,
            ]);

        $response->assertRedirect(route('admin.ejercicios.index'));
        $this->assertDatabaseHas('ejercicios', [
            'id' => $ejercicio->id,
            'pregunta' => 'Pregunta actualizada',
            'puntos' => 25,
        ]);
    }

    public function test_actualizacion_rechaza_leccion_que_no_pertenece_al_curso(): void
    {
        [$admin, $curso, , $tipo, $ejercicio] = $this->crearDatosDeEjercicio();
        $otroCurso = Course::create([
            'user_id' => $admin->id,
            'title' => 'Otro curso',
            'description' => 'Curso separado',
            'level' => 'Intermedio',
            'status' => 'Publicado',
        ]);
        $otraLeccion = Leccion::create([
            'course_id' => $otroCurso->id,
            'titulo' => 'Otra lección',
            'contenido' => 'Contenido',
            'habilidad' => 'Otra habilidad',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.ejercicios.update', $ejercicio), [
                'course_id' => $curso->id,
                'leccion_id' => $otraLeccion->id,
                'tipo_acorde_id' => $tipo->id,
                'pregunta' => 'No debe guardarse',
                'tipo' => 'opcion_multiple',
                'habilidad' => 'Prueba',
                'dificultad' => 'Fácil',
                'modalidad' => 'clasica',
                'opcion_1' => 'A',
                'opcion_2' => 'B',
                'opcion_3' => 'C',
                'opcion_4' => 'D',
                'respuesta_correcta' => 'A',
                'puntos' => 10,
            ]);

        $response->assertSessionHasErrors('leccion_id');
        $this->assertDatabaseMissing('ejercicios', [
            'id' => $ejercicio->id,
            'pregunta' => 'No debe guardarse',
        ]);
    }

    public function test_admin_puede_actualizar_ejercicio_con_dos_opciones(): void
    {
        [$admin, $curso, $leccion, $tipo, $ejercicio] = $this->crearDatosDeEjercicio();

        $response = $this->actingAs($admin)
            ->put(route('admin.ejercicios.update', $ejercicio), [
                'course_id' => $curso->id,
                'leccion_id' => $leccion->id,
                'tipo_acorde_id' => $tipo->id,
                'pregunta' => 'Pregunta de dos opciones',
                'tipo' => 'opcion_multiple',
                'habilidad' => 'Tríadas',
                'dificultad' => 'Fácil',
                'modalidad' => 'clasica',
                'opcion_1' => 'Verdadero',
                'opcion_2' => 'Falso',
                'respuesta_correcta' => 'Verdadero',
                'puntos' => 10,
            ]);

        $response->assertRedirect(route('admin.ejercicios.index'));
        $this->assertSame(
            ['Verdadero', 'Falso'],
            $ejercicio->fresh()->datos_pregunta['opciones']
        );
    }

    public function test_creacion_y_edicion_reutilizan_los_campos_del_formulario(): void
    {
        [$admin, , , , $ejercicio] = $this->crearDatosDeEjercicio();

        foreach ([
            route('admin.ejercicios.create'),
            route('admin.ejercicios.edit', $ejercicio),
        ] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertSee('name="course_id"', false)
                ->assertSee('name="leccion_id"', false)
                ->assertSee('name="metadata_contexto"', false)
                ->assertSee('name="metadata_reglas"', false)
                ->assertSee('name="audio_nota_objetivo"', false)
                ->assertSee('async function cargarLecciones', false);
        }
    }

    public function test_edicion_muestra_la_configuracion_avanzada_existente(): void
    {
        [$admin, , , , $ejercicio] = $this->crearDatosDeEjercicio();
        $ejercicio->update([
            'modalidad' => 'progresion_funcional',
            'metadata' => [
                'contexto' => 'Progresión ii-V-I en Do Mayor',
                'reglas' => 'La dominante resuelve a la tónica',
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.ejercicios.edit', $ejercicio))
            ->assertOk()
            ->assertSee('value="Progresión ii-V-I en Do Mayor"', false)
            ->assertSee('value="La dominante resuelve a la tónica"', false)
            ->assertSee("'construccion_visual', 'progresion_funcional'", false);
    }

    private function crearDatosDeEjercicio(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $curso = Course::create([
            'user_id' => $admin->id,
            'title' => 'Armonía básica',
            'description' => 'Curso para pruebas',
            'level' => 'Principiante',
            'status' => 'Publicado',
        ]);
        $leccion = Leccion::create([
            'course_id' => $curso->id,
            'titulo' => 'Tríadas',
            'contenido' => 'Contenido de tríadas',
            'habilidad' => 'Tríadas',
        ]);
        $tipo = TipoAcorde::create([
            'nombre' => 'Mayor de prueba',
            'simbolo' => 'M',
            'categoria' => 'Tríadas',
            'intervalos_semitonos' => '[0, 4, 7]',
        ]);
        $ejercicio = Ejercicio::create([
            'leccion_id' => $leccion->id,
            'tipo_acorde_id' => $tipo->id,
            'pregunta' => 'Pregunta original',
            'tipo' => 'opcion_multiple',
            'habilidad' => 'Tríadas',
            'dificultad' => 'Fácil',
            'modalidad' => 'clasica',
            'datos_pregunta' => ['opciones' => ['A', 'B', 'C', 'D']],
            'respuesta_correcta' => 'A',
            'puntos' => 10,
        ]);

        return [$admin, $curso, $leccion, $tipo, $ejercicio];
    }
}
