<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

/**
 * FORM REQUEST para ACTUALIZAR una mascota.
 *
 * Atiende dos tipos de petición que llegan al mismo método update():
 *
 *  - PUT   /api/mascotas/{id}  -> actualización COMPLETA: se deben enviar
 *                                 todos los campos obligatorios.
 *  - PATCH /api/mascotas/{id}  -> actualización PARCIAL: solo se validan
 *                                 los campos que vienen en la petición.
 *
 * Hereda de StoreMascotaRequest para reutilizar reglas y mensajes.
 */
class UpdateMascotaRequest extends StoreMascotaRequest
{
    /**
     * En una actualización NO se asigna "activo = true" automáticamente:
     * si no se envía, la mascota conserva su estado actual.
     */
    protected function prepareForValidation(): void
    {
        //
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $reglas = parent::rules();

        if ($this->isMethod('PATCH')) {
            // "sometimes" = valida el campo solo si está presente en la petición.
            // Si está presente, se aplican las mismas reglas que en la creación
            // (por ejemplo, no se permite enviar "nombre" vacío).
            return array_map(
                fn (array $regla) => ['sometimes', ...$regla],
                $reglas
            );
        }

        // PUT: mismas reglas que la creación ("activo" sigue siendo opcional).
        return $reglas;
    }

    /**
     * Validaciones adicionales después de las reglas.
     * Un PATCH sin ningún campo conocido no tiene sentido: se rechaza con 422.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $campos = array_keys(parent::rules());

                if ($this->isMethod('PATCH') && empty($this->only($campos))) {
                    $validator->errors()->add(
                        'campos',
                        'Debe enviar al menos un campo para actualizar: '.implode(', ', $campos).'.'
                    );
                }
            },
        ];
    }
}
