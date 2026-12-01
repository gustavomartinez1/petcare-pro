<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMascotaRequest;
use App\Http\Requests\UpdateMascotaRequest;
use App\Models\Mascota;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * CONTROLADOR (la "C" de MVC).
 *
 * Recibe las peticiones HTTP de la API REST, usa el MODELO (Mascota) para
 * leer o modificar la base de datos y devuelve respuestas JSON.
 * La VISTA (public/petcare) consume estas respuestas con fetch().
 *
 * ROUTE MODEL BINDING: en show/update/destroy recibimos "Mascota $mascota"
 * en lugar de un id. Laravel toma el {mascota} de la URL, busca el registro
 * y, si no existe, responde automáticamente 404 (ver bootstrap/app.php).
 */
class MascotaController extends Controller
{
    /**
     * GET /api/mascotas — Consultar todas las mascotas (200).
     */
    public function index(): JsonResponse
    {
        $mascotas = Mascota::query()->orderBy('id')->get();

        return response()->json(['data' => $mascotas], Response::HTTP_OK);
    }

    /**
     * GET /api/mascotas/{mascota} — Consultar una mascota por ID (200 / 404).
     */
    public function show(Mascota $mascota): JsonResponse
    {
        return response()->json(['data' => $mascota], Response::HTTP_OK);
    }

    /**
     * POST /api/mascotas — Registrar una mascota (201 / 422).
     *
     * Cuando este método se ejecuta, StoreMascotaRequest ya validó los datos.
     * validated() devuelve solo los campos que pasaron la validación.
     */
    public function store(StoreMascotaRequest $request): JsonResponse
    {
        $mascota = Mascota::create($request->validated());

        return response()->json([
            'message' => 'Mascota registrada correctamente',
            'data' => $mascota->fresh(),
        ], Response::HTTP_CREATED);
    }

    /**
     * PUT/PATCH /api/mascotas/{mascota} — Actualizar una mascota (200 / 404 / 422).
     *
     * PUT exige todos los campos; PATCH solo los enviados (UpdateMascotaRequest).
     */
    public function update(UpdateMascotaRequest $request, Mascota $mascota): JsonResponse
    {
        $mascota->update($request->validated());

        return response()->json([
            'message' => 'Mascota actualizada correctamente',
            'data' => $mascota->fresh(),
        ], Response::HTTP_OK);
    }

    /**
     * DELETE /api/mascotas/{mascota} — Eliminar una mascota (204 / 404).
     *
     * 204 No Content: la operación fue exitosa y la respuesta NO lleva cuerpo.
     */
    public function destroy(Mascota $mascota): Response
    {
        $mascota->delete();

        return response()->noContent();
    }
}
