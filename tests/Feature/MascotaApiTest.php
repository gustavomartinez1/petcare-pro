<?php

namespace Tests\Feature;

use App\Models\Mascota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

/**
 * Pruebas automatizadas de la API REST de mascotas.
 *
 * Ejecutar con:   php artisan test
 *
 * RefreshDatabase recrea las tablas antes de las pruebas y revierte los
 * cambios de cada prueba, por eso SOLO debe usarse con la base de datos
 * de pruebas (petcare_pro_test, configurada en phpunit.xml).
 */
class MascotaApiTest extends TestCase
{
    use RefreshDatabase;

    /** Datos válidos reutilizados en varias pruebas. */
    private array $datosValidos = [
        'nombre' => 'Rocky',
        'tipo' => 'Perro',
        'raza' => 'Pastor alemán',
        'edad' => 2,
        'propietario' => 'María García',
    ];

    /**
     * Protección: antes de borrar/recrear tablas se verifica que la conexión
     * apunte a la base de datos de pruebas y NO a la principal.
     */
    protected function beforeRefreshingDatabase(): void
    {
        $baseDeDatos = config('database.connections.'.config('database.default').'.database');

        if ($baseDeDatos !== 'petcare_pro_test') {
            throw new RuntimeException(
                "Las pruebas deben ejecutarse sobre 'petcare_pro_test', no sobre '{$baseDeDatos}'."
            );
        }
    }

    /** 1. Consultar todas las mascotas. */
    public function test_consultar_todas_las_mascotas(): void
    {
        Mascota::factory()->count(3)->create();

        $respuesta = $this->getJson('/api/mascotas');

        $respuesta->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'nombre', 'tipo', 'raza', 'edad', 'propietario', 'activo']],
            ]);
    }

    /** 2. Registrar una mascota (201 y "activo" verdadero por defecto). */
    public function test_registrar_una_mascota(): void
    {
        $respuesta = $this->postJson('/api/mascotas', $this->datosValidos);

        $respuesta->assertCreated()
            ->assertJsonPath('message', 'Mascota registrada correctamente')
            ->assertJsonPath('data.nombre', 'Rocky')
            ->assertJsonPath('data.tipo', 'Perro')
            ->assertJsonPath('data.raza', 'Pastor alemán')
            ->assertJsonPath('data.edad', 2)
            ->assertJsonPath('data.propietario', 'María García')
            ->assertJsonPath('data.activo', true);

        $this->assertIsInt($respuesta->json('data.id'));
    }

    /** 3. Consultar una mascota por ID. */
    public function test_consultar_una_mascota_por_id(): void
    {
        $mascota = Mascota::factory()->create(['nombre' => 'Luna', 'tipo' => 'Gato']);

        $this->getJson("/api/mascotas/{$mascota->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $mascota->id)
            ->assertJsonPath('data.nombre', 'Luna')
            ->assertJsonPath('data.tipo', 'Gato');
    }

    /** 4. Actualizar una mascota (PUT: actualización completa). */
    public function test_actualizar_una_mascota(): void
    {
        $mascota = Mascota::factory()->create();

        $nuevosDatos = [
            'nombre' => 'Firulais',
            'tipo' => 'Otro',
            'raza' => null,
            'edad' => 10,
            'propietario' => 'Pedro Pérez',
            'activo' => false,
        ];

        $this->putJson("/api/mascotas/{$mascota->id}", $nuevosDatos)
            ->assertOk()
            ->assertJsonPath('message', 'Mascota actualizada correctamente')
            ->assertJsonPath('data.nombre', 'Firulais')
            ->assertJsonPath('data.raza', null)
            ->assertJsonPath('data.activo', false);

        $this->assertDatabaseHas('mascotas', ['id' => $mascota->id] + $nuevosDatos);
    }

    /** 4b. PUT exige todos los campos obligatorios. */
    public function test_actualizar_con_put_exige_todos_los_campos(): void
    {
        $mascota = Mascota::factory()->create();

        $this->putJson("/api/mascotas/{$mascota->id}", ['edad' => 4])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'tipo', 'propietario']);
    }

    /** 5. Actualizar parcialmente una mascota (PATCH). */
    public function test_actualizar_parcialmente_una_mascota(): void
    {
        $mascota = Mascota::factory()->create([
            'nombre' => 'Michi',
            'tipo' => 'Gato',
            'edad' => 4,
            'activo' => true,
        ]);

        $this->patchJson("/api/mascotas/{$mascota->id}", ['edad' => 5])
            ->assertOk()
            ->assertJsonPath('data.edad', 5)
            ->assertJsonPath('data.nombre', 'Michi')
            ->assertJsonPath('data.tipo', 'Gato')
            ->assertJsonPath('data.activo', true);
    }

    /** 5b. PATCH valida los campos enviados y rechaza peticiones vacías. */
    public function test_actualizar_parcialmente_con_datos_invalidos_o_vacios(): void
    {
        $mascota = Mascota::factory()->create();

        $this->patchJson("/api/mascotas/{$mascota->id}", ['edad' => 80, 'nombre' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['edad', 'nombre']);

        $this->patchJson("/api/mascotas/{$mascota->id}", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['campos']);
    }

    /** 6. Eliminar una mascota (204 sin cuerpo). */
    public function test_eliminar_una_mascota(): void
    {
        $mascota = Mascota::factory()->create();

        $respuesta = $this->deleteJson("/api/mascotas/{$mascota->id}");

        $respuesta->assertNoContent();
        $this->assertSame('', $respuesta->getContent());
        $this->assertDatabaseMissing('mascotas', ['id' => $mascota->id]);
    }

    /** 7. Consultar una mascota inexistente (404 sin detalles internos). */
    public function test_consultar_una_mascota_inexistente(): void
    {
        $respuesta = $this->getJson('/api/mascotas/99999');

        $respuesta->assertNotFound()
            ->assertExactJson(['message' => 'Mascota no encontrada.']);

        $this->putJson('/api/mascotas/99999', $this->datosValidos)->assertNotFound();
        $this->patchJson('/api/mascotas/99999', ['edad' => 1])->assertNotFound();
        $this->deleteJson('/api/mascotas/99999')->assertNotFound();
    }

    /** 8. Registrar información inválida (422 con errores por campo). */
    public function test_registrar_informacion_invalida(): void
    {
        $this->postJson('/api/mascotas', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'tipo', 'edad', 'propietario']);

        $this->postJson('/api/mascotas', [
            'nombre' => str_repeat('a', 101),
            'tipo' => 'Dinosaurio',
            'raza' => str_repeat('b', 101),
            'edad' => 51,
            'propietario' => str_repeat('c', 151),
            'activo' => 'quizá',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'tipo', 'raza', 'edad', 'propietario', 'activo']);

        $this->postJson('/api/mascotas', ['edad' => -1] + $this->datosValidos)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['edad']);

        $this->assertDatabaseCount('mascotas', 0);
    }

    /** 9. Verificar la persistencia en la base de datos. */
    public function test_verificar_la_persistencia_en_la_base_de_datos(): void
    {
        $id = $this->postJson('/api/mascotas', $this->datosValidos)
            ->assertCreated()
            ->json('data.id');

        // El registro existe físicamente en la tabla de MySQL...
        $this->assertDatabaseHas('mascotas', ['id' => $id, 'activo' => true] + $this->datosValidos);

        // ...y una petición posterior e independiente lo devuelve.
        $this->getJson('/api/mascotas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $id);

        $this->assertSame('Rocky', Mascota::findOrFail($id)->nombre);
    }
}
