<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendLayoutTest extends TestCase
{
    public function test_public_layout_contains_semantic_regions_and_seo_metadata(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('<html lang="es">', false)
            ->assertSee('<header class="site-header">', false)
            ->assertSee('<nav class="container nav" aria-label="Navegación principal">', false)
            ->assertSee('<main class="container main-content" id="main-content" tabindex="-1">', false)
            ->assertSee('<footer class="site-footer">', false)
            ->assertSee('class="skip-link" href="#main-content"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="author" content="Camila Silva y Joel Chico"', false)
            ->assertSee('property="og:type" content="website"', false)
            ->assertSee('property="og:site_name" content="ArmoníaLab"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:description"', false)
            ->assertSee('property="og:locale" content="es_EC"', false)
            ->assertSee('property="og:url"', false);
    }

    public function test_layout_marks_the_current_page_and_announces_feedback(): void
    {
        $response = $this->withSession([
            'success' => 'Cambios guardados.',
            'resultado_error' => 'No se pudo guardar.',
        ])->get(route('home'));

        $response->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSee('role="status" aria-live="polite"', false)
            ->assertSee('Cambios guardados.', false)
            ->assertSee('role="alert" aria-live="assertive"', false)
            ->assertSee('No se pudo guardar.', false);
    }
}
