<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
        /**
     * La página principal muestra los integrantes del equipo.
     */
    public function test_la_pagina_principal_muestra_los_integrantes(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Chávez Rodríguez Cédric Ulises')
            ->assertSee('Solano Reveles Ángel Cédric')
            ->assertSee('Soriano Aguilar José Ángel');
    }
}
