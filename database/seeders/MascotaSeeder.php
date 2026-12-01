<?php

namespace Database\Seeders;

use App\Models\Mascota;
use Illuminate\Database\Seeder;

/**
 * Seeder: inserta datos ficticios para probar la aplicación.
 *
 * Ejecutar con:
 *   php artisan db:seed --class=MascotaSeeder
 * o junto con las migraciones:
 *   php artisan migrate --seed
 */
class MascotaSeeder extends Seeder
{
    /**
     * Inserta 12 mascotas de distintos tipos, razas y edades.
     */
    public function run(): void
    {
        $mascotas = [
            ['nombre' => 'Luna', 'tipo' => 'Perro', 'raza' => 'Labrador', 'edad' => 3, 'propietario' => 'Carlos López', 'activo' => true],
            ['nombre' => 'Max', 'tipo' => 'Perro', 'raza' => 'Pastor alemán', 'edad' => 5, 'propietario' => 'Ana Martínez', 'activo' => true],
            ['nombre' => 'Rocky', 'tipo' => 'Perro', 'raza' => 'Bulldog francés', 'edad' => 2, 'propietario' => 'María García', 'activo' => true],
            ['nombre' => 'Toby', 'tipo' => 'Perro', 'raza' => null, 'edad' => 11, 'propietario' => 'Jorge Ramírez', 'activo' => false],
            ['nombre' => 'Michi', 'tipo' => 'Gato', 'raza' => 'Siamés', 'edad' => 4, 'propietario' => 'Laura Hernández', 'activo' => true],
            ['nombre' => 'Nala', 'tipo' => 'Gato', 'raza' => 'Persa', 'edad' => 7, 'propietario' => 'Sofía Torres', 'activo' => true],
            ['nombre' => 'Garfield', 'tipo' => 'Gato', 'raza' => 'Maine Coon', 'edad' => 9, 'propietario' => 'Ricardo Flores', 'activo' => false],
            ['nombre' => 'Piolín', 'tipo' => 'Ave', 'raza' => 'Canario', 'edad' => 1, 'propietario' => 'Elena Castillo', 'activo' => true],
            ['nombre' => 'Paco', 'tipo' => 'Ave', 'raza' => 'Perico australiano', 'edad' => 6, 'propietario' => 'Miguel Ángel Ruiz', 'activo' => true],
            ['nombre' => 'Tortuga Manuelita', 'tipo' => 'Otro', 'raza' => 'Tortuga de orejas rojas', 'edad' => 25, 'propietario' => 'Patricia Morales', 'activo' => true],
            ['nombre' => 'Copito', 'tipo' => 'Otro', 'raza' => 'Conejo enano', 'edad' => 2, 'propietario' => 'Daniel Vargas', 'activo' => true],
            ['nombre' => 'Bolita', 'tipo' => 'Otro', 'raza' => 'Hámster sirio', 'edad' => 0, 'propietario' => 'Fernanda Reyes', 'activo' => false],
        ];

        foreach ($mascotas as $datos) {
            // firstOrCreate evita duplicados si el seeder se ejecuta más de una vez.
            Mascota::firstOrCreate(
                ['nombre' => $datos['nombre'], 'propietario' => $datos['propietario']],
                $datos
            );
        }
    }
}
