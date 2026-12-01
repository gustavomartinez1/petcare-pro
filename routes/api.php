<?php

use App\Http\Controllers\Api\MascotaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de la API REST
|--------------------------------------------------------------------------
| Todas las rutas de este archivo reciben automáticamente el prefijo "/api"
| (configurado en bootstrap/app.php) y el grupo de middleware "api"
| (sin sesiones ni protección CSRF, ideal para servicios REST).
|
| Route::apiResource() genera en una sola línea los endpoints del CRUD:
|
|   GET     /api/mascotas              -> index    (consultar todas)
|   POST    /api/mascotas              -> store    (registrar)
|   GET     /api/mascotas/{mascota}    -> show     (consultar una)
|   PUT     /api/mascotas/{mascota}    -> update   (actualizar)
|   PATCH   /api/mascotas/{mascota}    -> update   (actualizar parcialmente)
|   DELETE  /api/mascotas/{mascota}    -> destroy  (eliminar)
|
| El parámetro {mascota} coincide con el argumento "Mascota $mascota" del
| controlador: eso activa el Route Model Binding.
|
| Para ver la lista de rutas:  php artisan route:list --path=api
*/

Route::apiResource('mascotas', MascotaController::class);
