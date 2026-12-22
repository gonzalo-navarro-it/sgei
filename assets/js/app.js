/* =====================================================================
   SGEI – assets/js/app.js
   ---------------------------------------------------------------------
   JavaScript COMÚN a todas las pantallas. Se carga desde footer.php,
   después de Bootstrap. Todo funciona con atributos en el HTML, así
   que las pantallas no necesitan escribir JS para lo básico:

   1. Validación de formularios   → <form class="needs-validation" novalidate>
   2. Filtros de tabla            → <input data-filtro-tabla="#idTabla">
                                    <select data-filtro-tabla="#idTabla" data-filtro-campo="estado">
   3. Tooltips (cartelitos)       → data-bs-toggle="tooltip" title="Texto"
   ===================================================================== */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
  activarValidacion();
  activarFiltrosDeTabla();
  activarTooltips();
});


/* ---------------------------------------------------------------------
   1. VALIDACIÓN DE FORMULARIOS (del lado del cliente)
   - Usa las reglas del propio HTML: required, maxlength, pattern,
     type="email", min, max...
   - Si hay errores: no envía, marca los campos y pone el foco en el
     primero con error.
   - Si está todo bien: envía a PHP (action del form) y deshabilita el
     botón para que no se guarde dos veces.
   IMPORTANTE: esto es solo para ayudar al usuario. PHP SIEMPRE tiene
   que volver a validar, porque el JS se puede saltear.
   --------------------------------------------------------------------- */
function activarValidacion() {
  document.querySelectorAll('form.needs-validation').forEach((form) => {

    form.addEventListener('submit', (evento) => {
      if (!form.checkValidity()) {
        evento.preventDefault();
        evento.stopPropagation();
        form.classList.add('was-validated');
        const primerError = form.querySelector(':invalid');
        if (primerError) primerError.focus();
        return;
      }

      form.classList.add('was-validated');

      // Evita el doble envío: "Guardando…" con ruedita
      const boton = evento.submitter || form.querySelector('[type="submit"]');
      if (boton && !boton.name) { // si el botón tiene name, no se deshabilita (se perdería su valor)
        boton.dataset.textoOriginal = boton.innerHTML;
        boton.disabled = true;
        boton.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Guardando…';
      }
    });

    // Al tocar "Limpiar", se sacan también las marcas de error
    form.addEventListener('reset', () => form.classList.remove('was-validated'));
  });

  // Si el usuario vuelve con el botón "Atrás", se rehabilitan los botones
  window.addEventListener('pageshow', () => {
    document.querySelectorAll('[data-texto-original]').forEach((boton) => {
      boton.innerHTML = boton.dataset.textoOriginal;
      boton.disabled = false;
      delete boton.dataset.textoOriginal;
    });
  });
}


/* ---------------------------------------------------------------------
   2. FILTROS DE TABLA (búsqueda instantánea sin recargar)
   - input con data-filtro-tabla="#tabla": busca el texto en toda la fila
     (sin importar mayúsculas ni tildes).
   - select con data-filtro-campo="estado": compara con el atributo
     data-estado de cada <tr>.
   - Se pueden combinar varios filtros sobre la misma tabla.
   - Opcional: <tr class="fila-sin-resultados" hidden> se muestra si no
     queda ninguna fila, y [data-contador-tabla="#tabla"] muestra cuántas.
   Sirve para listas cortas. Con muchos registros conviene filtrar en
   PHP (con la consulta a la base) y paginar.
   --------------------------------------------------------------------- */
function activarFiltrosDeTabla() {
  const controles = [...document.querySelectorAll('[data-filtro-tabla]')];
  const selectores = [...new Set(controles.map((c) => c.dataset.filtroTabla))];

  selectores.forEach((selector) => {
    const tabla = document.querySelector(selector);
    if (!tabla) return;

    const filtros = controles.filter((c) => c.dataset.filtroTabla === selector);
    const contador = document.querySelector(`[data-contador-tabla="${selector}"]`);
    const filaVacia = tabla.querySelector('.fila-sin-resultados');

    const aplicar = () => {
      let visibles = 0;

      tabla.querySelectorAll('tbody tr:not(.fila-sin-resultados)').forEach((fila) => {
        const coincide = filtros.every((filtro) => {
          const buscado = normalizar(filtro.value);
          if (buscado === '') return true;                 // filtro vacío = no filtra
          const campo = filtro.dataset.filtroCampo;
          return campo
            ? normalizar(fila.dataset[campo] || '') === buscado
            : normalizar(fila.textContent).includes(buscado);
        });
        fila.hidden = !coincide;
        if (coincide) visibles++;
      });

      if (filaVacia) filaVacia.hidden = visibles !== 0;
      if (contador) contador.textContent = visibles;
    };

    filtros.forEach((filtro) => {
      filtro.addEventListener(filtro.tagName === 'SELECT' ? 'change' : 'input', aplicar);
    });
    aplicar();
  });
}

/** Pasa a minúsculas y saca tildes: "Gómez" → "gomez" */
function normalizar(texto) {
  return String(texto)
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .trim();
}


/* ---------------------------------------------------------------------
   3. TOOLTIPS DE BOOTSTRAP (cartelito al pasar el mouse)
   --------------------------------------------------------------------- */
function activarTooltips() {
  if (!window.bootstrap) return; // por si el CDN no cargó
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
    bootstrap.Tooltip.getOrCreateInstance(el);
  });
}
