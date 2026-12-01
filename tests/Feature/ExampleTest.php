<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * La raíz del sitio redirige a la interfaz de PetCare Pro.
     */
    public function test_la_raiz_redirige_a_la_interfaz_de_petcare(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/petcare/index.html');
    }
}
