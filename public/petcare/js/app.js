/**
 * =====================================================================
 * PetCare Pro - app.js
 * Capa de INTERFAZ: manipulación del DOM, eventos, validaciones del
 * formulario, filtros y notificaciones.
 *
 * Las peticiones HTTP se importan desde api.js (módulos ES6).
 * Regla de seguridad: los datos escritos por el usuario se insertan
 * SIEMPRE con textContent (nunca con innerHTML) para evitar ataques XSS.
 * =====================================================================
 */
import {
    ApiError,
    obtenerMascotas,
    obtenerMascota,
    registrarMascota,
    actualizarMascota,
    eliminarMascota,
} from './api.js';

/* ----------------------------- Constantes ----------------------------- */
const TIPOS = ['Perro', 'Gato', 'Ave', 'Otro'];
const CAMPOS = ['nombre', 'tipo', 'raza', 'edad', 'propietario', 'activo'];
const ICONOS_TIPO = { Perro: '🐶', Gato: '🐱', Ave: '🐦', Otro: '🐾' };
const FONDOS_TIPO = { Perro: 'bg-perro', Gato: 'bg-gato', Ave: 'bg-ave', Otro: 'bg-otro' };
const ICONOS_TOAST = {
    success: 'bi-check-circle-fill',
    danger: 'bi-x-octagon-fill',
    warning: 'bi-exclamation-triangle-fill',
    info: 'bi-info-circle-fill',
};

/* ------------------------- Estado de la aplicación ------------------------- */
// Arreglo con las mascotas tal como las devolvió la API (fuente: MySQL).
const estado = {
    mascotas: [],
    idEdicion: null,   // null = registrar; número = editar esa mascota
    idEliminar: null,
};

/* --------------------------- Referencias al DOM --------------------------- */
const $ = (id) => document.getElementById(id);
const el = {
    lista: $('listaMascotas'),
    plantilla: $('plantillaTarjeta'),
    cargando: $('cargando'),
    sinResultados: $('sinResultados'),
    sinResultadosTexto: $('sinResultadosTexto'),
    contador: $('contadorResultados'),
    alertaGeneral: $('alertaGeneral'),
    alertaGeneralTexto: $('alertaGeneralTexto'),
    busqueda: $('busqueda'),
    filtroTipo: $('filtroTipo'),
    filtroEstado: $('filtroEstado'),
    ordenamiento: $('ordenamiento'),
    form: $('formMascota'),
    tituloModal: $('modalMascotaTitulo'),
    alertaFormulario: $('alertaFormulario'),
    btnGuardar: $('btnGuardar'),
    spinnerGuardar: $('spinnerGuardar'),
    iconoGuardar: $('iconoGuardar'),
    textoGuardar: $('textoGuardar'),
    nombreEliminar: $('nombreEliminar'),
    btnConfirmarEliminar: $('btnConfirmarEliminar'),
    spinnerEliminar: $('spinnerEliminar'),
    toasts: $('contenedorToasts'),
};

// Componentes de Bootstrap (el objeto global "bootstrap" viene de bootstrap.bundle.js).
const modalMascota = new bootstrap.Modal($('modalMascota'));
const modalEliminar = new bootstrap.Modal($('modalEliminar'));

/* =====================================================================
   CARGA Y RENDERIZADO
   ===================================================================== */

/** Pide las mascotas a la API y actualiza la vista. */
async function cargarMascotas() {
    mostrarCargando(true);
    el.alertaGeneral.classList.add('d-none');

    try {
        estado.mascotas = await obtenerMascotas();
        renderizarMascotas();
        actualizarDashboard();
    } catch (error) {
        el.alertaGeneralTexto.textContent = error.message;
        el.alertaGeneral.classList.replace('d-none', 'd-flex');
        mostrarNotificacion(error.message, 'danger');
    } finally {
        mostrarCargando(false);
    }
}

/** Muestra u oculta el spinner de carga del listado. */
function mostrarCargando(cargando) {
    el.cargando.classList.toggle('d-none', !cargando);
    el.lista.classList.toggle('d-none', cargando);
    if (cargando) {
        el.sinResultados.classList.add('d-none');
    }
}

/** Dibuja las tarjetas de las mascotas que cumplen los filtros. */
function renderizarMascotas() {
    const visibles = filtrarMascotas();
    const fragmento = document.createDocumentFragment();

    // map() transforma cada objeto en un elemento HTML; forEach() los agrega.
    visibles.map(crearTarjeta).forEach((tarjeta) => fragmento.appendChild(tarjeta));
    el.lista.replaceChildren(fragmento);

    const total = estado.mascotas.length;
    el.contador.textContent = `${visibles.length} de ${total} ${total === 1 ? 'mascota' : 'mascotas'}`;

    el.sinResultados.classList.toggle('d-none', visibles.length > 0);
    el.sinResultadosTexto.textContent = total === 0
        ? 'Aún no hay mascotas registradas. ¡Registra la primera!'
        : 'Ninguna mascota coincide con la búsqueda o los filtros seleccionados.';
}

/**
 * Crea la tarjeta de una mascota clonando el <template> del HTML.
 * Todos los datos se asignan con textContent (seguro contra XSS).
 */
function crearTarjeta(mascota) {
    const columna = el.plantilla.content.firstElementChild.cloneNode(true);
    const campo = (nombre) => columna.querySelector(`[data-campo="${nombre}"]`);

    const avatar = campo('icono');
    avatar.textContent = ICONOS_TIPO[mascota.tipo] ?? ICONOS_TIPO.Otro;
    avatar.classList.add(FONDOS_TIPO[mascota.tipo] ?? 'bg-otro');

    campo('nombre').textContent = mascota.nombre;
    campo('nombre').title = mascota.nombre;
    campo('tipo').textContent = mascota.tipo;
    campo('raza').textContent = mascota.raza || 'Sin especificar';
    campo('edad').textContent = formatearEdad(mascota.edad);
    campo('propietario').textContent = mascota.propietario;

    const estadoBadge = campo('estado');
    estadoBadge.textContent = mascota.activo ? 'Activo' : 'Inactivo';
    estadoBadge.classList.add(mascota.activo ? 'text-bg-success' : 'text-bg-secondary');
    columna.querySelector('.tarjeta-mascota').classList.toggle('inactiva', !mascota.activo);

    columna.querySelectorAll('[data-accion]').forEach((boton) => {
        boton.dataset.id = mascota.id;
        const accion = boton.dataset.accion === 'editar' ? 'Editar' : 'Eliminar';
        boton.setAttribute('aria-label', `${accion} a ${mascota.nombre}`);
    });

    return columna;
}

/** Convierte la edad numérica en texto legible. */
function formatearEdad(edad) {
    if (edad === 0) return 'Menos de 1 año';
    return `${edad} ${edad === 1 ? 'año' : 'años'}`;
}

/** Recalcula los indicadores del dashboard a partir del arreglo de mascotas. */
function actualizarDashboard() {
    const contar = (condicion) => estado.mascotas.filter(condicion).length;

    $('totalMascotas').textContent = estado.mascotas.length;
    $('totalPerros').textContent = contar((m) => m.tipo === 'Perro');
    $('totalGatos').textContent = contar((m) => m.tipo === 'Gato');
    $('totalOtros').textContent = contar((m) => m.tipo !== 'Perro' && m.tipo !== 'Gato');
    $('totalActivas').textContent = contar((m) => m.activo);
}

/* =====================================================================
   BÚSQUEDA, FILTROS Y ORDENAMIENTO
   ===================================================================== */

/** Quita acentos y mayúsculas para comparar textos ("Pérez" == "perez"). */
function normalizar(texto) {
    return String(texto ?? '')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .trim();
}

/**
 * Devuelve un NUEVO arreglo con las mascotas que cumplen la búsqueda y los
 * filtros, ordenado según la opción elegida. No modifica estado.mascotas.
 */
function filtrarMascotas() {
    const texto = normalizar(el.busqueda.value);
    const tipo = el.filtroTipo.value;
    const estadoFiltro = el.filtroEstado.value;
    const [campoOrden, direccion] = el.ordenamiento.value.split('-');
    const factor = direccion === 'desc' ? -1 : 1;

    return estado.mascotas
        .filter((m) => !texto || normalizar(m.nombre).includes(texto) || normalizar(m.propietario).includes(texto))
        .filter((m) => !tipo || m.tipo === tipo)
        .filter((m) => !estadoFiltro || m.activo === (estadoFiltro === 'activo'))
        .sort((a, b) => compararMascotas(a, b, campoOrden) * factor);
}

/** Comparador para sort(): por edad (desempate por nombre) o por nombre. */
function compararMascotas(a, b, campo) {
    const porNombre = a.nombre.localeCompare(b.nombre, 'es', { sensitivity: 'base' });
    return campo === 'edad' ? (a.edad - b.edad) || porNombre : porNombre;
}

/** Restablece la búsqueda y los filtros. */
function limpiarFiltros() {
    el.busqueda.value = '';
    el.filtroTipo.value = '';
    el.filtroEstado.value = '';
    el.ordenamiento.value = 'nombre-asc';
    renderizarMascotas();
    el.busqueda.focus();
}

/* =====================================================================
   FORMULARIO: REGISTRAR Y EDITAR
   ===================================================================== */

/** Abre el modal vacío para registrar una mascota nueva. */
function abrirFormularioNuevo() {
    estado.idEdicion = null;
    el.form.reset();
    el.form.activo.checked = true; // valor predeterminado: activo
    limpiarErroresFormulario();
    configurarModal('Registrar mascota', 'bi-plus-circle', 'Registrar');
    modalMascota.show();
}

/** Consulta la mascota en el servidor (GET /api/mascotas/{id}) y abre el modal de edición. */
async function abrirFormularioEdicion(id, boton) {
    marcarBotonCargando(boton, true);

    try {
        const mascota = await obtenerMascota(id);
        estado.idEdicion = mascota.id;
        limpiarErroresFormulario();
        el.form.nombre.value = mascota.nombre;
        el.form.tipo.value = mascota.tipo;
        el.form.raza.value = mascota.raza ?? '';
        el.form.edad.value = mascota.edad;
        el.form.propietario.value = mascota.propietario;
        el.form.activo.checked = mascota.activo;
        configurarModal(`Editar mascota: ${mascota.nombre}`, 'bi-pencil-square', 'Guardar cambios');
        modalMascota.show();
    } catch (error) {
        manejarErrorGeneral(error, id);
    } finally {
        marcarBotonCargando(boton, false);
    }
}

/** Cambia título, icono y texto del botón del modal (sin innerHTML). */
function configurarModal(titulo, icono, textoBoton) {
    const iconoTitulo = document.createElement('i');
    iconoTitulo.className = `bi ${icono} me-2`;
    el.tituloModal.replaceChildren(iconoTitulo, document.createTextNode(titulo));
    el.textoGuardar.textContent = textoBoton;
}

/** Lee los valores del formulario y los convierte al formato de la API. */
function leerFormulario() {
    const f = el.form;
    return {
        nombre: f.nombre.value.trim(),
        tipo: f.tipo.value,
        raza: f.raza.value.trim() || null,
        edad: f.edad.value.trim(),
        propietario: f.propietario.value.trim(),
        activo: f.activo.checked,
    };
}

/**
 * Valida el formulario en el navegador (mismas reglas que el backend).
 * @returns {{valido: boolean, datos: object}}
 */
function validarFormulario() {
    const datos = leerFormulario();
    const errores = {};
    const edad = Number(datos.edad);

    if (!datos.nombre) errores.nombre = 'El nombre es obligatorio.';
    else if (datos.nombre.length > 100) errores.nombre = 'El nombre no debe superar 100 caracteres.';

    if (!TIPOS.includes(datos.tipo)) errores.tipo = 'Selecciona un tipo: Perro, Gato, Ave u Otro.';

    if (datos.raza && datos.raza.length > 100) errores.raza = 'La raza no debe superar 100 caracteres.';

    if (el.form.edad.validity.badInput) errores.edad = 'Ingresa un número entero válido.';
    else if (datos.edad === '') errores.edad = 'La edad es obligatoria.';
    else if (!Number.isInteger(edad)) errores.edad = 'La edad debe ser un número entero.';
    else if (edad < 0 || edad > 50) errores.edad = 'La edad debe estar entre 0 y 50 años.';

    if (!datos.propietario) errores.propietario = 'El propietario es obligatorio.';
    else if (datos.propietario.length > 150) errores.propietario = 'El propietario no debe superar 150 caracteres.';

    mostrarErroresFormulario(errores);

    return { valido: Object.keys(errores).length === 0, datos: { ...datos, edad } };
}

/** Marca en rojo los campos con error y escribe el mensaje debajo de cada uno. */
function mostrarErroresFormulario(errores) {
    CAMPOS.forEach((campo) => {
        const entrada = el.form.elements[campo];
        const mensaje = el.form.querySelector(`[data-error="${campo}"]`);
        entrada.classList.toggle('is-invalid', Boolean(errores[campo]));
        mensaje.textContent = errores[campo] ?? '';
    });
}

function limpiarErroresFormulario() {
    mostrarErroresFormulario({});
    el.alertaFormulario.classList.add('d-none');
    el.alertaFormulario.replaceChildren();
}

/** Envía el formulario: POST si es nueva, PUT si se está editando. */
async function guardarMascota(evento) {
    evento.preventDefault(); // evita que el navegador recargue la página
    el.alertaFormulario.classList.add('d-none');

    const { valido, datos } = validarFormulario();
    if (!valido) {
        el.form.querySelector('.is-invalid')?.focus();
        mostrarNotificacion('Revisa los campos marcados en rojo.', 'warning');
        return;
    }

    estadoGuardando(true);
    try {
        const esEdicion = estado.idEdicion !== null;
        const respuesta = esEdicion
            ? await actualizarMascota(estado.idEdicion, datos)
            : await registrarMascota(datos);

        sincronizarMascota(respuesta.data);
        modalMascota.hide();
        mostrarNotificacion(respuesta.message, 'success');
    } catch (error) {
        manejarErrorFormulario(error);
    } finally {
        estadoGuardando(false);
    }
}

/** Inserta o reemplaza una mascota en el arreglo local con la respuesta del servidor. */
function sincronizarMascota(mascota) {
    const indice = estado.mascotas.findIndex((m) => m.id === mascota.id);
    if (indice === -1) {
        estado.mascotas.push(mascota);
    } else {
        estado.mascotas[indice] = mascota;
    }
    renderizarMascotas();
    actualizarDashboard();
}

/** Procesa los errores al guardar (422 = validación del servidor). */
function manejarErrorFormulario(error) {
    if (error instanceof ApiError && error.status === 422) {
        // Laravel envía {campo: ["mensaje", ...]}; tomamos el primer mensaje de cada campo.
        const errores = Object.fromEntries(
            Object.entries(error.errores).map(([campo, mensajes]) => [campo, mensajes[0]])
        );
        mostrarErroresFormulario(errores);
        mostrarAlertaFormulario('El servidor rechazó los datos:', Object.values(errores));
        return;
    }

    if (error instanceof ApiError && error.status === 404) {
        modalMascota.hide();
    }
    manejarErrorGeneral(error, estado.idEdicion);
}

/** Muestra la alerta del formulario con una lista de mensajes. */
function mostrarAlertaFormulario(titulo, mensajes) {
    const encabezado = document.createElement('strong');
    encabezado.textContent = titulo;
    const lista = document.createElement('ul');
    lista.className = 'mb-0 mt-1';
    mensajes.forEach((mensaje) => {
        const item = document.createElement('li');
        item.textContent = mensaje;
        lista.appendChild(item);
    });
    el.alertaFormulario.replaceChildren(encabezado, lista);
    el.alertaFormulario.classList.remove('d-none');
}

function estadoGuardando(guardando) {
    el.btnGuardar.disabled = guardando;
    el.spinnerGuardar.classList.toggle('d-none', !guardando);
    el.iconoGuardar.classList.toggle('d-none', guardando);
}

/* =====================================================================
   ELIMINAR
   ===================================================================== */

/** Abre la ventana de confirmación antes de eliminar. */
function confirmarEliminacion(id) {
    const mascota = estado.mascotas.find((m) => m.id === id);
    if (!mascota) return;

    estado.idEliminar = id;
    el.nombreEliminar.textContent = mascota.nombre;
    modalEliminar.show();
}

/** Elimina la mascota confirmada (DELETE /api/mascotas/{id} -> 204). */
async function ejecutarEliminacion() {
    const id = estado.idEliminar;
    const mascota = estado.mascotas.find((m) => m.id === id);

    el.btnConfirmarEliminar.disabled = true;
    el.spinnerEliminar.classList.remove('d-none');

    try {
        await eliminarMascota(id);
        quitarMascotaLocal(id);
        modalEliminar.hide();
        mostrarNotificacion(`${mascota?.nombre ?? 'La mascota'} fue eliminada correctamente.`, 'success');
    } catch (error) {
        modalEliminar.hide();
        manejarErrorGeneral(error, id);
    } finally {
        el.btnConfirmarEliminar.disabled = false;
        el.spinnerEliminar.classList.add('d-none');
    }
}

function quitarMascotaLocal(id) {
    estado.mascotas = estado.mascotas.filter((m) => m.id !== id);
    renderizarMascotas();
    actualizarDashboard();
}

/** Errores generales: si la mascota ya no existe (404) se quita de la vista. */
function manejarErrorGeneral(error, id) {
    if (error instanceof ApiError && error.status === 404 && id !== null) {
        quitarMascotaLocal(id);
        mostrarNotificacion('La mascota ya no existe; la lista se actualizó.', 'warning');
        return;
    }
    mostrarNotificacion(error.message || 'Ocurrió un error inesperado.', 'danger');
}

/* =====================================================================
   NOTIFICACIONES Y UTILIDADES
   ===================================================================== */

/**
 * Muestra un Toast de Bootstrap.
 * @param {string} mensaje
 * @param {'success'|'danger'|'warning'|'info'} tipo
 */
function mostrarNotificacion(mensaje, tipo = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${tipo} border-0`;
    toast.setAttribute('role', tipo === 'danger' ? 'alert' : 'status');

    const icono = document.createElement('i');
    icono.className = `bi ${ICONOS_TOAST[tipo] ?? ICONOS_TOAST.info}`;
    const texto = document.createElement('span');
    texto.textContent = mensaje;

    const cuerpo = document.createElement('div');
    cuerpo.className = 'toast-body d-flex align-items-center gap-2';
    cuerpo.append(icono, texto);

    const cerrar = document.createElement('button');
    cerrar.type = 'button';
    cerrar.className = `btn-close ${tipo === 'warning' ? '' : 'btn-close-white'} me-2 m-auto`;
    cerrar.dataset.bsDismiss = 'toast';
    cerrar.setAttribute('aria-label', 'Cerrar');

    const fila = document.createElement('div');
    fila.className = 'd-flex';
    fila.append(cuerpo, cerrar);
    toast.appendChild(fila);
    el.toasts.appendChild(toast);

    toast.addEventListener('hidden.bs.toast', () => toast.remove());
    bootstrap.Toast.getOrCreateInstance(toast, { delay: 4000 }).show();
}

/** Muestra un spinner pequeño dentro de un botón mientras espera la API. */
function marcarBotonCargando(boton, cargando) {
    if (!boton) return;
    boton.disabled = cargando;
    boton.querySelector('.spinner-border')?.remove();
    if (cargando) {
        const spinner = document.createElement('span');
        spinner.className = 'spinner-border spinner-border-sm me-1';
        spinner.setAttribute('aria-hidden', 'true');
        boton.prepend(spinner);
    }
}

/* =====================================================================
   EVENTOS
   ===================================================================== */

function registrarEventos() {
    $('btnNuevaMascota').addEventListener('click', abrirFormularioNuevo);
    $('btnNuevaNavbar').addEventListener('click', abrirFormularioNuevo);
    $('btnReintentar').addEventListener('click', cargarMascotas);
    $('btnLimpiarFiltros').addEventListener('click', limpiarFiltros);
    el.btnConfirmarEliminar.addEventListener('click', ejecutarEliminacion);
    el.form.addEventListener('submit', guardarMascota);

    // Búsqueda dinámica: se filtra mientras el usuario escribe.
    el.busqueda.addEventListener('input', renderizarMascotas);
    [el.filtroTipo, el.filtroEstado, el.ordenamiento].forEach((select) => {
        select.addEventListener('change', renderizarMascotas);
    });

    // Al corregir un campo se quita su marca de error.
    el.form.addEventListener('input', (evento) => {
        evento.target.classList.remove('is-invalid');
    });

    // Delegación de eventos: un solo listener para los botones de todas las tarjetas.
    el.lista.addEventListener('click', (evento) => {
        const boton = evento.target.closest('[data-accion]');
        if (!boton) return;
        const id = Number(boton.dataset.id);
        if (boton.dataset.accion === 'editar') abrirFormularioEdicion(id, boton);
        if (boton.dataset.accion === 'eliminar') confirmarEliminacion(id);
    });

    $('modalMascota').addEventListener('shown.bs.modal', () => el.form.nombre.focus());
}

/* ------------------------------- Inicio ------------------------------- */
registrarEventos();
cargarMascotas();
