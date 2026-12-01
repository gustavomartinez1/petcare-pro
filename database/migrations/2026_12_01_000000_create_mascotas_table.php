<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Migración: tabla "mascotas"
|--------------------------------------------------------------------------
| Una migración es un "control de versiones" de la base de datos.
| En lugar de crear la tabla a mano en MySQL, describimos su estructura
| en PHP y Laravel genera el SQL correspondiente al ejecutar:
|
|     php artisan migrate
|
| El método up() crea la tabla y down() la revierte (php artisan migrate:rollback).
*/
return new class extends Migration
{
    /**
     * Crea la tabla "mascotas".
     */
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            // BIGINT UNSIGNED, llave primaria y autoincremental.
            $table->id();

            // VARCHAR(100) obligatorio (NOT NULL por defecto).
            $table->string('nombre', 100);

            // VARCHAR(30) obligatorio: Perro, Gato, Ave u Otro.
            $table->string('tipo', 30);

            // VARCHAR(100) opcional: nullable() permite valores NULL.
            $table->string('raza', 100)->nullable();

            // INTEGER UNSIGNED obligatorio (no admite números negativos).
            $table->unsignedInteger('edad');

            // VARCHAR(150) obligatorio.
            $table->string('propietario', 150);

            // BOOLEAN (TINYINT(1) en MySQL) con valor predeterminado verdadero.
            $table->boolean('activo')->default(true);

            // Crea created_at y updated_at (TIMESTAMP), administrados por Eloquent.
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración eliminando la tabla.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
