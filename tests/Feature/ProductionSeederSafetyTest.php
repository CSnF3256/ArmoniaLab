<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionSeederSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_produccion_no_crea_usuarios_de_demostracion(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        try {
            $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

            $this->assertDatabaseMissing('users', [
                'email' => 'admin@armonialab.test',
            ]);
            $this->assertDatabaseMissing('users', [
                'email' => 'demo@armonialab.test',
            ]);
        } finally {
            $this->app->detectEnvironment(fn (): string => 'testing');
        }
    }

    public function test_entorno_de_pruebas_conserva_datos_de_demostracion(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@armonialab.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'estudiante@armonialab.test',
            'role' => 'estudiante',
        ]);
    }
}
