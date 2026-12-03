<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleDetectionTest extends TestCase
{
    public function test_spanish_browser_language_selects_spanish(): void
    {
        $this->get('/', ['Accept-Language' => 'es-ES,es;q=0.9,en;q=0.8'])
            ->assertOk()
            ->assertHeader('Vary', 'Accept-Language')
            ->assertSee('<html lang="es">', false)
            ->assertSee('Cartas públicas');
    }

    public function test_non_spanish_browser_language_selects_english(): void
    {
        $this->get('/', ['Accept-Language' => 'fr-FR,fr;q=0.9'])
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Public menus');
    }

    public function test_missing_browser_language_defaults_to_english(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en">', false);
    }
}
