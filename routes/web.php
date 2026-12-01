<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
| La interfaz de PetCare Pro es HTML + JavaScript estático ubicado en
| public/petcare/. Se sirve desde el mismo origen que la API (sin CORS).
| La raíz del sitio redirige a esa interfaz.
*/
Route::redirect('/', '/petcare/index.html');
