<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeder principal: se ejecuta con "php artisan db:seed"
     * o "php artisan migrate --seed" y llama a los demás seeders.
     */
    public function run(): void
    {
        $this->call(MascotaSeeder::class);
    }
}
