/**
 * =====================================================================
 * PetCare Pro - api.js
 * Capa de COMUNICACIÓN con la API REST de Laravel.
 *
 * Aquí solo vive el código que habla con el servidor (fetch).
 * La manipulación del DOM está en app.js. Separar responsabilidades
 * facilita leer, probar y mantener el código.
 * =====================================================================
 */

/** URL base de la API. Es relativa porque el frontend y Laravel
 *  comparten el mismo origen (http://127.0.0.1:8000), así no hay CORS. */
const API_URL = '/api/mascotas';

/**
 * Error personalizado que conserva el código HTTP y los errores de
 * validación (422) que devuelve Laravel en la propiedad "errors".
 */
export class ApiError extends Error {
    constructor(mensaje, status = 0, errores = {}) {
        super(mensaje);
        this.name = 'ApiError';
        this.status = status;
        this.errores = errores;
    }
}

/** Mensajes en español para los códigos HTTP más comunes. */
const MENSAJES_HTTP = {
    404: 'La mascota no existe o ya fue eliminada.',
    422: 'Los datos enviados no son válidos.',
    500: 'Ocurrió un error interno en el servidor.',
};

/**
 * Función genérica para hacer peticiones a la API.
 *
 * - Envía siempre "Accept: application/json" para que Laravel responda en JSON.
 * - Envía "Content-Type: application/json" solo cuando hay cuerpo.
 * - Verifica response.ok y lanza ApiError si el servidor respondió con error.
 * - No intenta leer JSON de una respuesta 204 (No Content).
 *
 * @param {string} url
 * @param {{method?: string, datos?: object}} opciones
 * @returns {Promise<object|null>}
 */
async function peticion(url, { method = 'GET', datos = null } = {}) {
    const configuracion = {
        method,
        headers: { Accept: 'application/json' },
    };

    if (datos !== null) {
        configuracion.headers['Content-Type'] = 'application/json';
        configuracion.body = JSON.stringify(datos); // Objeto JS -> texto JSON
    }

    let respuesta;
    try {
        respuesta = await fetch(url, configuracion);
    } catch (error) {
        // fetch solo falla aquí si no hubo respuesta (servidor apagado, sin red...).
        throw new ApiError('No se pudo conectar con el servidor. Verifica que Laravel esté en ejecución.');
    }

    // 204 No Content: éxito sin cuerpo. Llamar a .json() provocaría un error.
    if (respuesta.status === 204) {
        return null;
    }

    // Solo interpretamos como JSON si el servidor dice que es JSON.
    const tipoContenido = respuesta.headers.get('Content-Type') ?? '';
    const cuerpo = tipoContenido.includes('application/json') ? await respuesta.json() : null;

    if (!respuesta.ok) {
        const mensaje = cuerpo?.message || MENSAJES_HTTP[respuesta.status] || `Error HTTP ${respuesta.status}`;
        throw new ApiError(mensaje, respuesta.status, cuerpo?.errors ?? {});
    }

    return cuerpo;
}

/**
 * GET /api/mascotas — Consulta todas las mascotas.
 * @returns {Promise<Array<object>>}
 */
export async function obtenerMascotas() {
    const respuesta = await peticion(API_URL);
    return respuesta.data;
}

/**
 * GET /api/mascotas/{id} — Consulta una mascota por su ID.
 * @param {number} id
 * @returns {Promise<object>}
 */
export async function obtenerMascota(id) {
    const respuesta = await peticion(`${API_URL}/${id}`);
    return respuesta.data;
}

/**
 * POST /api/mascotas — Registra una mascota nueva.
 * @param {object} mascota Datos validados del formulario.
 * @returns {Promise<{message: string, data: object}>}
 */
export async function registrarMascota(mascota) {
    return peticion(API_URL, { method: 'POST', datos: mascota });
}

/**
 * PUT /api/mascotas/{id} — Actualiza todos los datos de una mascota.
 * @param {number} id
 * @param {object} mascota
 * @returns {Promise<{message: string, data: object}>}
 */
export async function actualizarMascota(id, mascota) {
    return peticion(`${API_URL}/${id}`, { method: 'PUT', datos: mascota });
}

/**
 * DELETE /api/mascotas/{id} — Elimina una mascota (respuesta 204 sin cuerpo).
 * @param {number} id
 * @returns {Promise<null>}
 */
export async function eliminarMascota(id) {
    return peticion(`${API_URL}/${id}`, { method: 'DELETE' });
}
