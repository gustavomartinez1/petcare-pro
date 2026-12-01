<?php

namespace App\Http\Requests;

use App\Models\Mascota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FORM REQUEST para REGISTRAR una mascota (POST /api/mascotas).
 *
 * Un Form Request concentra las reglas de validación fuera del controlador.
 * Laravel lo ejecuta ANTES de llamar al método store(); si los datos no son
 * válidos responde automáticamente con HTTP 422 y un JSON como este:
 *
 * {
 *   "message": "El campo nombre es obligatorio.",
 *   "errors": { "nombre": ["El campo nombre es obligatorio."] }
 * }
 */
class StoreMascotaRequest extends FormRequest
{
    /**
     * ¿El usuario puede hacer esta petición?
     * Esta versión no tiene autenticación, por lo que siempre se permite.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Antes de validar: si no se envía "activo", se asume verdadero
     * (valor predeterminado solicitado para los registros nuevos).
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('activo')) {
            $this->merge(['activo' => true]);
        }
    }

    /**
     * Reglas de validación para la creación: todos los campos obligatorios
     * deben estar presentes.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'tipo' => ['required', 'string', Rule::in(Mascota::TIPOS)],
            'raza' => ['nullable', 'string', 'max:100'],
            'edad' => ['required', 'integer', 'min:0', 'max:50'],
            'propietario' => ['required', 'string', 'max:150'],
            'activo' => ['boolean'],
        ];
    }

    /**
     * Mensajes de error en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no debe superar :max caracteres.',
            'tipo.in' => 'El tipo debe ser: '.implode(', ', Mascota::TIPOS).'.',
            'edad.integer' => 'La edad debe ser un número entero.',
            'edad.min' => 'La edad no puede ser menor que :min.',
            'edad.max' => 'La edad no puede ser mayor que :max.',
            'boolean' => 'El campo :attribute debe ser verdadero o falso.',
        ];
    }
}
