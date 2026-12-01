<?php

namespace Database\Factories;

use App\Models\Mascota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory: genera mascotas con datos aleatorios.
 * Se usa principalmente en las pruebas automatizadas:
 *
 *   Mascota::factory()->create();          // una mascota
 *   Mascota::factory()->count(5)->create(); // cinco mascotas
 *
 * @extends Factory<Mascota>
 */
class MascotaFactory extends Factory
{
    protected $model = Mascota::class;

    /**
     * Estado predeterminado del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->firstName(),
            'tipo' => fake()->randomElement(Mascota::TIPOS),
            'raza' => fake()->optional()->randomElement(['Mestizo', 'Labrador', 'Siamés', 'Canario', 'Persa']),
            'edad' => fake()->numberBetween(0, 20),
            'propietario' => fake()->name(),
            'activo' => true,
        ];
    }

    /**
     * Estado alternativo: mascota inactiva.
     */
    public function inactiva(): static
    {
        return $this->state(fn () => ['activo' => false]);
    }
}
