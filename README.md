# 🐾 PetCare Pro

Aplicación web para la **administración de mascotas de una clínica veterinaria**, desarrollada con
**Laravel 13 + MySQL 8.4 + JavaScript Vanilla**, siguiendo la arquitectura **MVC** y exponiendo una **API REST**.

Proyecto educativo para la materia de **Programación Web**.

---

## Índice

1. [Descripción](#1-descripción)
2. [Requisitos](#2-requisitos)
3. [Instalación paso a paso en Windows](#3-instalación-paso-a-paso-en-windows)
4. [Creación de la base de datos](#4-creación-de-la-base-de-datos)
5. [Configuración del archivo .env](#5-configuración-del-archivo-env)
6. [Migraciones y seeders](#6-migraciones-y-seeders)
7. [Iniciar la aplicación](#7-iniciar-la-aplicación)
8. [Arquitectura MVC](#8-arquitectura-mvc)
9. [Documentación de la API REST](#9-documentación-de-la-api-rest)
10. [Validaciones](#10-validaciones)
11. [Pruebas automatizadas](#11-pruebas-automatizadas)
12. [Colección de Postman](#12-colección-de-postman)
13. [Comandos útiles de Laravel](#13-comandos-útiles-de-laravel)
14. [Solución de errores frecuentes](#14-solución-de-errores-frecuentes)

---

## 1. Descripción

PetCare Pro permite **registrar, consultar, editar y eliminar** mascotas (CRUD). Los datos se guardan en
**MySQL** mediante **Eloquent ORM**, y la interfaz (HTML + Bootstrap + JavaScript) se comunica con Laravel
usando **`fetch()`** y **JSON**, sin recargar la página.

**Funcionalidades**

- Dashboard con indicadores dinámicos: total de mascotas, perros, gatos, otros tipos y mascotas activas.
- Formulario (en un modal) para registrar y editar, con validación en el navegador y en el servidor.
- Listado en tarjetas con icono del tipo de mascota, datos, estado y botones Editar/Eliminar.
- Búsqueda dinámica por nombre o propietario (ignora acentos y mayúsculas).
- Filtros por tipo y por estado, y ordenamiento por nombre o edad.
- Ventana de confirmación antes de eliminar.
- Notificaciones (toasts), alertas, spinner de carga y mensaje cuando no hay resultados.
- Diseño responsivo con paleta verde, blanca y neutra.

**Tecnologías:** Laravel 13 · PHP 8.5 · MySQL 8.4 LTS · Composer 2 · HTML5 · CSS3 · Bootstrap 5.3 ·
Bootstrap Icons · JavaScript ES6+ (Fetch API, módulos) · Eloquent ORM · PHPUnit.

---

## 2. Requisitos

| Herramienta | Versión | Verificar con |
|---|---|---|
| PHP | 8.5 (mínimo 8.3) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL Server | 8.4 LTS | `mysql --version` |
| Visual Studio Code | Cualquiera | — |
| Navegador | Chrome, Edge o Firefox actualizados | — |

**Extensiones de PHP necesarias** (en `C:\php\php.ini` deben estar sin `;` al inicio):

```ini
extension=curl
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=zip
```

Compruébalas con:

```powershell
php -m
```

---

## 3. Instalación paso a paso en Windows

> Todos los comandos se ejecutan en **PowerShell** o en la terminal integrada de VS Code.

**Opción A: crear el proyecto desde cero** (así se generó este proyecto)

```powershell
cd C:\Users\TU_USUARIO\proyectos
composer create-project laravel/laravel petcare-pro "^13.0"
cd petcare-pro
```

**Opción B: usar este repositorio ya construido**

Repositorio: <https://github.com/gustavomartinez1/petcare-pro>

```powershell
git clone https://github.com/gustavomartinez1/petcare-pro.git
cd petcare-pro
composer install
copy .env.example .env
php artisan key:generate
```

Después continúa con los pasos 4, 5 y 6.

---

## 4. Creación de la base de datos

La aplicación usa **dos bases de datos** y un **usuario dedicado** (nunca `root`):

| Base de datos | Uso |
|---|---|
| `petcare_pro` | Datos reales de la aplicación |
| `petcare_pro_test` | Exclusiva para las pruebas automatizadas |

El script [`database/sql/crear_bd.sql`](database/sql/crear_bd.sql) crea ambas con `utf8mb4`, crea el usuario
`petcare_user` y le da permisos **solo** sobre esas dos bases. Usa `IF NOT EXISTS`, así que **no sobrescribe**
bases existentes.

1. Abre `database/sql/crear_bd.sql` y cambia la contraseña de ejemplo `CambiaEstaContrasena_2026!` de `petcare_user`
   por una propia (la misma irá en `DB_PASSWORD` del `.env`).
2. Ejecútalo como administrador de MySQL (te pedirá la contraseña de `root`):

```powershell
mysql -u root -p -e "source C:/ruta/a/petcare-pro/database/sql/crear_bd.sql"
```

3. Verifica:

```powershell
mysql -u root -p -e "SHOW DATABASES LIKE 'petcare_pro%';"
```

> ⚠️ **Las tablas NO se crean a mano.** La tabla `mascotas` la genera Laravel con las migraciones (paso 6).

---

## 5. Configuración del archivo .env

El archivo `.env` guarda la configuración local (no se sube a Git). Ajusta estas variables:

```dotenv
APP_NAME="PetCare Pro"
APP_URL=http://127.0.0.1:8000
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=petcare_pro
DB_USERNAME=petcare_user
DB_PASSWORD="la_contraseña_del_script_sql"
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

> Si la contraseña tiene caracteres especiales (`!`, `#`, espacios…), escríbela **entre comillas dobles**.

Después de modificar `.env`, limpia la caché de configuración y comprueba la conexión:

```powershell
php artisan config:clear
php artisan db:show
```

La base de pruebas se configura en [`phpunit.xml`](phpunit.xml) (`DB_DATABASE=petcare_pro_test`).

---

## 6. Migraciones y seeders

```powershell
# Crea las tablas (incluida "mascotas")
php artisan migrate

# Inserta 12 mascotas ficticias de prueba
php artisan db:seed

# O todo junto, recreando las tablas desde cero (BORRA los datos actuales)
php artisan migrate:fresh --seed
```

Estructura generada por la migración `database/migrations/2026_12_01_000000_create_mascotas_table.php`:

| Campo | Tipo | Restricción |
|---|---|---|
| id | BIGINT UNSIGNED | PK, autoincremental |
| nombre | VARCHAR(100) | Obligatorio |
| tipo | VARCHAR(30) | Obligatorio |
| raza | VARCHAR(100) | Opcional |
| edad | INT UNSIGNED | Obligatorio |
| propietario | VARCHAR(150) | Obligatorio |
| activo | BOOLEAN (TINYINT(1)) | Default: true |
| created_at / updated_at | TIMESTAMP | Laravel |

---

## 7. Iniciar la aplicación

```powershell
php artisan serve
```

Abre en el navegador: **<http://127.0.0.1:8000>** (redirige a `http://127.0.0.1:8000/petcare/index.html`).

La API queda disponible en **<http://127.0.0.1:8000/api/mascotas>**.

Para detener el servidor presiona `Ctrl + C`.

---

## 8. Arquitectura MVC

```text
Navegador (Vista)                Laravel                                    MySQL
┌──────────────────┐  fetch()   ┌───────────────┐   ┌──────────────────┐   ┌──────────┐
│ public/petcare/  │ ─────────► │ routes/api.php│ ► │ MascotaController│ ► │ mascotas │
│ index.html       │   JSON     │ (apiResource) │   │  + Form Requests │   │  (tabla) │
│ js/app.js (DOM)  │ ◄───────── │               │ ◄ │  + Modelo Mascota│ ◄ │          │
│ js/api.js (HTTP) │            └───────────────┘   └──────────────────┘   └──────────┘
└──────────────────┘
```

| Capa | Archivo(s) | Responsabilidad |
|---|---|---|
| **Modelo** | `app/Models/Mascota.php` | Representa la tabla `mascotas` con Eloquent (`$table`, `$fillable`, `casts`). |
| **Vista** | `public/petcare/index.html`, `css/estilos.css`, `js/app.js`, `js/api.js` | Interfaz. `api.js` hace las peticiones; `app.js` manipula el DOM. |
| **Controlador** | `app/Http/Controllers/Api/MascotaController.php` | Recibe peticiones, usa el modelo y responde JSON con el código HTTP correcto. |
| Validación | `app/Http/Requests/StoreMascotaRequest.php`, `UpdateMascotaRequest.php` | Reglas del servidor (Form Requests). |
| Rutas | `routes/api.php`, `routes/web.php` | Endpoints REST y redirección a la interfaz. |
| Datos de prueba | `database/seeders/MascotaSeeder.php`, `database/factories/MascotaFactory.php` | Mascotas ficticias. |
| Errores JSON | `bootstrap/app.php` | Habilita `routes/api.php` y personaliza respuestas 404/500. |

El frontend está en `public/petcare/`, por lo que se sirve **desde el mismo origen** que la API y **no se necesita CORS**.

**Estructura principal:**

```text
petcare-pro/
├── app/
│   ├── Models/Mascota.php
│   └── Http/
│       ├── Controllers/Api/MascotaController.php
│       └── Requests/
│           ├── StoreMascotaRequest.php
│           └── UpdateMascotaRequest.php
├── bootstrap/app.php
├── database/
│   ├── factories/MascotaFactory.php
│   ├── migrations/2026_12_01_000000_create_mascotas_table.php
│   ├── seeders/{DatabaseSeeder.php, MascotaSeeder.php}
│   └── sql/crear_bd.sql
├── lang/es.json
├── postman/PetCare_Pro.postman_collection.json
├── public/petcare/
│   ├── index.html
│   ├── css/estilos.css
│   └── js/{api.js, app.js}
├── routes/{api.php, web.php}
├── tests/Feature/MascotaApiTest.php
├── .env.example
├── composer.json
├── phpunit.xml
└── README.md
```

---

## 9. Documentación de la API REST

Base URL: `http://127.0.0.1:8000/api`

Encabezados recomendados en todas las peticiones:

```http
Accept: application/json
Content-Type: application/json   (solo en POST, PUT y PATCH)
```

| Método | Endpoint | Acción | Éxito | Errores posibles |
|---|---|---|---|---|
| GET | `/api/mascotas` | Consultar todas | 200 | 500 |
| GET | `/api/mascotas/{id}` | Consultar una | 200 | 404 |
| POST | `/api/mascotas` | Registrar | 201 | 422 |
| PUT | `/api/mascotas/{id}` | Actualizar (todos los campos) | 200 | 404, 422 |
| PATCH | `/api/mascotas/{id}` | Actualizar parcialmente | 200 | 404, 422 |
| DELETE | `/api/mascotas/{id}` | Eliminar | 204 (sin cuerpo) | 404 |

Las rutas se generan con `Route::apiResource('mascotas', MascotaController::class)` y usan
**Route Model Binding**: el parámetro `{mascota}` de la URL se convierte automáticamente en un objeto
`Mascota` en el controlador; si no existe, Laravel responde 404.

### GET /api/mascotas — 200 OK

```json
{
    "data": [
        {
            "id": 1,
            "nombre": "Luna",
            "tipo": "Perro",
            "raza": "Labrador",
            "edad": 3,
            "propietario": "Carlos López",
            "activo": true
        }
    ]
}
```

### GET /api/mascotas/1 — 200 OK

```json
{
    "data": {
        "id": 1,
        "nombre": "Luna",
        "tipo": "Perro",
        "raza": "Labrador",
        "edad": 3,
        "propietario": "Carlos López",
        "activo": true
    }
}
```

### POST /api/mascotas — 201 Created

Petición:

```json
{
    "nombre": "Rocky",
    "tipo": "Perro",
    "raza": "Pastor alemán",
    "edad": 2,
    "propietario": "María García"
}
```

Respuesta (si no se envía `activo`, se guarda como `true`):

```json
{
    "message": "Mascota registrada correctamente",
    "data": {
        "id": 13,
        "nombre": "Rocky",
        "tipo": "Perro",
        "raza": "Pastor alemán",
        "edad": 2,
        "propietario": "María García",
        "activo": true
    }
}
```

### PUT /api/mascotas/13 — 200 OK

Exige **todos** los campos obligatorios (`activo` es opcional; si no se envía, conserva su valor):

```json
{
    "nombre": "Rocky Jr.",
    "tipo": "Perro",
    "raza": "Pastor alemán",
    "edad": 3,
    "propietario": "María García",
    "activo": true
}
```

```json
{
    "message": "Mascota actualizada correctamente",
    "data": { "id": 13, "nombre": "Rocky Jr.", "tipo": "Perro", "raza": "Pastor alemán", "edad": 3, "propietario": "María García", "activo": true }
}
```

### PATCH /api/mascotas/13 — 200 OK

Solo se envían los campos que cambian:

```json
{ "activo": false }
```

```json
{
    "message": "Mascota actualizada correctamente",
    "data": { "id": 13, "nombre": "Rocky Jr.", "tipo": "Perro", "raza": "Pastor alemán", "edad": 3, "propietario": "María García", "activo": false }
}
```

### DELETE /api/mascotas/13 — 204 No Content

La respuesta **no tiene cuerpo**. En JavaScript no se debe llamar a `response.json()` con un 204.

### Error 404 — Recurso no encontrado

```json
{ "message": "Mascota no encontrada." }
```

### Error 422 — Validación

```json
{
    "message": "El campo nombre es obligatorio. (y 3 errores más)",
    "errors": {
        "nombre": ["El campo nombre es obligatorio."],
        "tipo": ["El tipo debe ser: Perro, Gato, Ave, Otro."],
        "edad": ["La edad no puede ser mayor que 50."],
        "propietario": ["El campo propietario es obligatorio."]
    }
}
```

### Error 500 — Error interno

Con `APP_DEBUG=false` (producción) **no se muestran detalles internos**:

```json
{ "message": "Ocurrió un error interno inesperado. Intente más tarde." }
```

El detalle completo queda registrado en `storage/logs/laravel.log`.

---

## 10. Validaciones

| Campo | Regla |
|---|---|
| nombre | Obligatorio, texto, máximo 100 caracteres |
| tipo | Obligatorio: `Perro`, `Gato`, `Ave` u `Otro` |
| raza | Opcional, texto, máximo 100 caracteres |
| edad | Obligatoria, número entero entre 0 y 50 |
| propietario | Obligatorio, texto, máximo 150 caracteres |
| activo | Booleano; en el registro vale `true` si no se envía |

- **Creación (POST)** — `StoreMascotaRequest`: todos los obligatorios deben venir.
- **Actualización completa (PUT)** — `UpdateMascotaRequest`: mismas reglas que la creación.
- **Actualización parcial (PATCH)** — `UpdateMascotaRequest`: agrega `sometimes`, así que solo se valida
  lo que se envía. Un PATCH vacío responde 422.
- **Frontend** — `validarFormulario()` en `app.js` aplica las mismas reglas antes de enviar y marca los campos
  con las clases de Bootstrap (`is-invalid`). Si el servidor responde 422, los errores se muestran en el formulario.

---

## 11. Pruebas automatizadas

Las pruebas están en [`tests/Feature/MascotaApiTest.php`](tests/Feature/MascotaApiTest.php) y se ejecutan sobre
la base **`petcare_pro_test`** (configurada en `phpunit.xml`). Si por error la conexión apuntara a otra base,
la prueba se detiene antes de borrar tablas, así que **nunca toca `petcare_pro`**.

```powershell
php artisan test
```

Para ver el detalle de cada prueba:

```powershell
vendor/bin/phpunit --testdox
```

Casos cubiertos:

1. Consultar todas las mascotas.
2. Registrar una mascota.
3. Consultar una mascota por ID.
4. Actualizar una mascota (PUT) y exigir todos los campos.
5. Actualizar parcialmente (PATCH), validar los campos enviados y rechazar un PATCH vacío.
6. Eliminar una mascota (204 sin cuerpo).
7. Consultar, actualizar y eliminar una mascota inexistente (404).
8. Registrar información inválida (422).
9. Verificar la persistencia en la base de datos.

Resultado obtenido:

```text
OK (13 tests, 83 assertions)
```

---

## 12. Colección de Postman

Importa [`postman/PetCare_Pro.postman_collection.json`](postman/PetCare_Pro.postman_collection.json) en Postman
(**Import → File**). Incluye 8 peticiones con pruebas automáticas y dos variables:

- `baseUrl` = `http://127.0.0.1:8000`
- `mascotaId`: se llena sola al ejecutar "2. Registrar mascota".

Con el servidor encendido, ejecútala completa con **Run collection** (en orden).

---

## 13. Comandos útiles de Laravel

| Comando | Descripción |
|---|---|
| `php artisan serve` | Inicia el servidor de desarrollo |
| `php artisan route:list --path=api` | Lista los endpoints de la API |
| `php artisan migrate` | Ejecuta las migraciones pendientes |
| `php artisan migrate:status` | Muestra qué migraciones se ejecutaron |
| `php artisan migrate:rollback` | Revierte el último lote de migraciones |
| `php artisan migrate:fresh --seed` | Recrea todas las tablas e inserta los datos de prueba (borra datos) |
| `php artisan db:seed` | Ejecuta los seeders |
| `php artisan db:show` | Muestra la conexión y las tablas de la base de datos |
| `php artisan config:clear` | Limpia la caché de configuración (después de editar `.env`) |
| `php artisan test` | Ejecuta las pruebas automatizadas |
| `php artisan tinker` | Consola interactiva (ej. `App\Models\Mascota::count()`) |
| `php artisan make:model Nombre -m` | Crea un modelo con su migración |
| `php artisan make:controller Api/NombreController --api` | Crea un controlador para API |
| `php artisan make:request NombreRequest` | Crea un Form Request |

---

## 14. Solución de errores frecuentes

| Error | Causa probable | Solución |
|---|---|---|
| `SQLSTATE[HY000] [1045] Access denied for user` | Usuario o contraseña incorrectos en `.env` | Revisa `DB_USERNAME` y `DB_PASSWORD` (entre comillas si tiene símbolos) y ejecuta `php artisan config:clear`. |
| `SQLSTATE[HY000] [2002] No se puede establecer una conexión` | MySQL está detenido | Inicia el servicio: `Start-Service MySQL84` (PowerShell como administrador) o desde `services.msc`. |
| `SQLSTATE[HY000] [1049] Unknown database 'petcare_pro'` | La base no existe | Ejecuta `database/sql/crear_bd.sql` (paso 4). |
| `could not find driver` | Falta la extensión `pdo_mysql` | Quita el `;` de `extension=pdo_mysql` en `php.ini` y reinicia la terminal. |
| `No application encryption key has been specified` | Falta `APP_KEY` | `php artisan key:generate` |
| `Table 'petcare_pro.mascotas' doesn't exist` | No se ejecutaron las migraciones | `php artisan migrate --seed` |
| `404` en `/api/mascotas` | Las rutas API no están registradas | Verifica que `bootstrap/app.php` tenga `api: __DIR__.'/../routes/api.php'` y ejecuta `php artisan route:clear`. |
| La interfaz muestra "No se pudo conectar con el servidor" | `php artisan serve` no está corriendo | Inicia el servidor y pulsa **Reintentar**. |
| `Failed to listen on 127.0.0.1:8000` | El puerto está ocupado | `php artisan serve --port=8001` |
| `Unexpected end of JSON input` en JavaScript | Se intentó leer JSON de un 204 | Revisa `response.status === 204` antes de `response.json()` (ya resuelto en `api.js`). |
| Acentos raros (`Ã©`, `�`) en la consola de MySQL | La consola de Windows no usa UTF-8 | Es solo visual; los datos están bien en `utf8mb4`. Ejecuta `chcp 65001` antes de `mysql`. |
| Las pruebas fallan con `petcare_pro_test` | La base de pruebas no existe o no hay permisos | Ejecuta de nuevo `crear_bd.sql`. |

---

> Proyecto educativo de uso local. Esta primera versión **no tiene autenticación** y **no debe publicarse en internet**.
