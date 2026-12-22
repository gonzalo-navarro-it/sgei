<?php
/**
 * =====================================================================
 * SGEI – views/salidas/autorizar.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * SALIDAS EDUCATIVAS: el padre autoriza o no autoriza cada salida de la
 * división de su hijo. Dos secciones: "Pendientes de respuesta" y
 * "Ya respondidas". Cada respuesta pasa por un modal de confirmación.
 * POST: salida_id, alumno_persona_id, autoriza (1 o 0), observacion.
 *
 * Tablas usadas: salidas_educativas, autorizaciones_salida
 *
 * Consulta que armará el profesor:
 *   SELECT s.*, a.autoriza, a.observacion AS respuesta_obs, a.fecha AS respuesta_fecha
 *   FROM salidas_educativas s
 *   LEFT JOIN autorizaciones_salida a
 *          ON a.salida_id = s.id AND a.alumno_persona_id = :hijo
 *   WHERE s.division_id = :division_del_hijo
 *   ORDER BY s.fecha
 * =====================================================================
 */
$tituloPagina  = 'Salidas educativas';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/salidas/autorizar.php';

$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A'],
    102 => ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B'],
];
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!isset($hijos[$hijoId])) {
    $hijoId = array_key_first($hijos);
}
$hijo = $hijos[$hijoId];

// DATOS DE EJEMPLO: autoriza = null → todavía no respondió
$salidasPorHijo = [
    101 => [
        ['id' => 12, 'titulo' => 'Visita al Museo de Ciencias Naturales', 'descripcion' => 'Recorrido guiado por la sala de paleontología.', 'fecha' => '2026-10-08', 'hora_salida' => '08:30', 'hora_regreso' => '12:30', 'lugar' => 'Museo Provincial de Ciencias Naturales', 'requiere_autorizacion' => 1, 'estado' => 'Programada', 'autoriza' => null, 'respuesta_obs' => null],
        ['id' => 14, 'titulo' => 'Jornada deportiva intercolegial',      'descripcion' => 'Torneo de vóley y atletismo.',                  'fecha' => '2026-10-21', 'hora_salida' => '09:00', 'hora_regreso' => '16:00', 'lugar' => 'Polideportivo Municipal',                  'requiere_autorizacion' => 1, 'estado' => 'Programada', 'autoriza' => null, 'respuesta_obs' => null],
        ['id' => 9,  'titulo' => 'Teatro: "El Principito"',               'descripcion' => 'Función para escuelas.',                         'fecha' => '2026-09-12', 'hora_salida' => '14:00', 'hora_regreso' => '17:00', 'lugar' => 'Teatro Real',                              'requiere_autorizacion' => 1, 'estado' => 'Realizada',  'autoriza' => 1,    'respuesta_obs' => 'Lo retiro yo a la salida.'],
        ['id' => 7,  'titulo' => 'Campamento de primavera',              'descripcion' => 'Suspendido por pronóstico de tormenta.',         'fecha' => '2026-09-20', 'hora_salida' => '07:00', 'hora_regreso' => '19:00', 'lugar' => 'Reserva Natural',                          'requiere_autorizacion' => 1, 'estado' => 'Cancelada',  'autoriza' => 0,    'respuesta_obs' => 'Ese día tiene turno médico.'],
    ],
    102 => [
        ['id' => 13, 'titulo' => 'Recorrido por la Feria del Libro',     'descripcion' => 'Actividad de Lengua.',                           'fecha' => '2026-10-15', 'hora_salida' => '13:30', 'hora_regreso' => '17:30', 'lugar' => 'Predio Ferial',                            'requiere_autorizacion' => 1, 'estado' => 'Programada', 'autoriza' => null, 'respuesta_obs' => null],
        ['id' => 10, 'titulo' => 'Granja educativa',                     'descripcion' => 'Actividad de Biología.',                         'fecha' => '2026-09-05', 'hora_salida' => '13:00', 'hora_regreso' => '18:00', 'lugar' => 'Granja La Esperanza',                      'requiere_autorizacion' => 1, 'estado' => 'Autorizada', 'autoriza' => 1,    'respuesta_obs' => ''],
    ],
];
$salidas     = $salidasPorHijo[$hijoId] ?? [];
$pendientes  = array_filter($salidas, fn($s) => $s['autoriza'] === null && $s['estado'] !== 'Cancelada');
$respondidas = array_filter($salidas, fn($s) => !($s['autoriza'] === null && $s['estado'] !== 'Cancelada'));
$tonoEstado  = ['Programada' => 'estado-info', 'Autorizada' => 'estado-positivo', 'Realizada' => 'estado-neutro', 'Cancelada' => 'estado-neutro'];

$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Salidas educativas</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Salidas educativas</h1>
        <p class="sgei-subtitulo">Autorizá o no las salidas de <?= e($hijo['nombre']) ?> (<?= e($hijo['division']) ?>).</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Respuesta recibida (demo, no se guardó):</strong>
            salida N° <?= e($recibido['salida_id'] ?? '') ?> → <?= ($recibido['autoriza'] ?? '') === '1' ? 'Autorizada' : 'No autorizada' ?>.</div>
    </div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir hijo">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/salidas/autorizar.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Ver las salidas de:</label>
                <select id="hijo" name="hijo" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($hijos as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= $h['id'] === $hijoId ? 'selected' : '' ?>><?= e($h['apellido'] . ', ' . $h['nombre']) ?> (<?= e($h['division']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<!-- ============ PENDIENTES ============ -->
<h2 class="sgei-subseccion">Pendientes de respuesta <small>(<?= count($pendientes) ?>)</small></h2>
<?php if (!$pendientes): ?>
    <p class="text-body-secondary mb-4"><i class="bi bi-check2-all" aria-hidden="true"></i> No hay salidas esperando tu respuesta.</p>
<?php endif; ?>
<div class="row g-3 mb-4">
    <?php foreach ($pendientes as $s): ?>
        <div class="col-12 col-lg-6">
            <article class="card h-100">
                <div class="card-header card-header-claro">
                    <i class="bi bi-bus-front" aria-hidden="true"></i>
                    <h3><?= e($s['titulo']) ?></h3>
                    <span class="badge-estado estado-atencion ms-auto">Pendiente</span>
                </div>
                <div class="card-body">
                    <p><?= e($s['descripcion']) ?></p>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-calendar-event me-1" aria-hidden="true"></i> <?= e(date('d/m/Y', strtotime($s['fecha']))) ?>, de <?= e($s['hora_salida']) ?> a <?= e($s['hora_regreso']) ?> h</li>
                        <li><i class="bi bi-geo-alt me-1" aria-hidden="true"></i> <?= e($s['lugar']) ?></li>
                    </ul>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary btn-responder" data-bs-toggle="modal" data-bs-target="#modalResponder"
                            data-salida="<?= (int) $s['id'] ?>" data-autoriza="1" data-titulo="<?= e($s['titulo']) ?>">
                        <i class="bi bi-check-lg" aria-hidden="true"></i> Autorizar
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-responder" data-bs-toggle="modal" data-bs-target="#modalResponder"
                            data-salida="<?= (int) $s['id'] ?>" data-autoriza="0" data-titulo="<?= e($s['titulo']) ?>">
                        <i class="bi bi-x-lg" aria-hidden="true"></i> No autorizar
                    </button>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<!-- ============ YA RESPONDIDAS ============ -->
<h2 class="sgei-subseccion">Ya respondidas <small>(<?= count($respondidas) ?>)</small></h2>
<div class="row g-3">
    <?php foreach ($respondidas as $s): ?>
        <div class="col-12 col-lg-6">
            <article class="card h-100">
                <div class="card-header card-header-claro">
                    <i class="bi bi-bus-front" aria-hidden="true"></i>
                    <h3><?= e($s['titulo']) ?></h3>
                    <?php if ($s['estado'] === 'Cancelada'): ?>
                        <span class="badge-estado estado-neutro ms-auto">Cancelada</span>
                    <?php elseif ((int) $s['autoriza'] === 1): ?>
                        <span class="badge-estado estado-positivo ms-auto">Autorizada</span>
                    <?php else: ?>
                        <span class="badge-estado estado-negativo ms-auto">No autorizada</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small mb-2">
                        <li><i class="bi bi-calendar-event me-1" aria-hidden="true"></i> <?= e(date('d/m/Y', strtotime($s['fecha']))) ?> · <?= e($s['lugar']) ?></li>
                        <li><i class="bi bi-flag me-1" aria-hidden="true"></i> Estado de la salida: <span class="badge-estado <?= e($tonoEstado[$s['estado']]) ?>"><?= e($s['estado']) ?></span></li>
                    </ul>
                    <?php if (!empty($s['respuesta_obs'])): ?>
                        <p class="small mb-0"><strong>Tu observación:</strong> <?= e($s['respuesta_obs']) ?></p>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<!-- ============ MODAL DE CONFIRMACIÓN ============ -->
<div class="modal fade" id="modalResponder" tabindex="-1" aria-labelledby="tituloModalResponder" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/salidas/autorizar.php?hijo=' . $hijoId)) ?>" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModalResponder">Confirmar respuesta</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="salida_id" id="respSalida" value="">
                <input type="hidden" name="alumno_persona_id" value="<?= (int) $hijoId ?>">
                <input type="hidden" name="autoriza" id="respAutoriza" value="">
                <p id="respTexto" class="fw-semibold"></p>
                <label for="observacion" class="form-label">Observación <small class="text-body-secondary">(opcional)</small></label>
                <textarea id="observacion" name="observacion" class="form-control" rows="2" maxlength="255" placeholder="Ej: lo retiro yo a la salida"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-responder').forEach((boton) => {
    boton.addEventListener('click', () => {
        const autoriza = boton.dataset.autoriza === '1';
        document.getElementById('respSalida').value = boton.dataset.salida;
        document.getElementById('respAutoriza').value = boton.dataset.autoriza;
        document.getElementById('respTexto').textContent =
            (autoriza ? '¿Autorizás' : '¿Confirmás que NO autorizás') + ' la salida "' + boton.dataset.titulo + '"?';
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
