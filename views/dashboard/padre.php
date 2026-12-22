<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/padre.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * PANEL DE INICIO del padre/madre/tutor: una tarjeta por hijo (división,
 * % de asistencia y promedio), aviso de salidas pendientes y accesos.
 * Sin selector de hijo (muestra a todos) y sin formularios.
 *
 * Tablas usadas: padre_alumno, personas, matriculas, divisiones,
 *   asistencias_alumnos, notas, autorizaciones_salida
 * El backend filtra siempre por padre_alumno.padre_persona_id del
 * usuario logueado: el padre solo ve a SUS hijos.
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/dashboard/padre.php';

// DATOS DE EJEMPLO: hijos del padre logueado con su resumen
$hijos = [
    ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A', 'turno' => 'Mañana', 'asistencia' => 92, 'promedio' => 7.33, 'faltas' => 4],
    ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B', 'turno' => 'Tarde',  'asistencia' => 81, 'promedio' => 6.75, 'faltas' => 11],
];
$salidasPendientes = 3;   // autorizaciones_salida sin respuesta de este padre (2 de Ezequiel, 1 de Sofía)

$accesos = [
    ['url' => 'views/asistencia/hijo.php',        'icono' => 'bi-calendar-check', 'texto' => 'Faltas y asistencias'],
    ['url' => 'views/notas/hijo.php',             'icono' => 'bi-journal-text',   'texto' => 'Notas'],
    ['url' => 'views/salidas/autorizar.php',      'icono' => 'bi-bus-front',      'texto' => 'Salidas educativas'],
    ['url' => 'views/retiros/avisar.php',         'icono' => 'bi-door-open',      'texto' => 'Avisar retiro'],
    ['url' => 'views/comunicaciones/avisos.php',  'icono' => 'bi-megaphone',      'texto' => 'Avisos de la escuela'],
    ['url' => 'views/comunicaciones/mensajes.php','icono' => 'bi-chat-dots',      'texto' => 'Mensajes con docentes'],
    ['url' => 'views/reuniones/confirmar.php',    'icono' => 'bi-calendar-event', 'texto' => 'Reuniones'],
];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Portal de familias</h1>
    <p class="sgei-bienvenida__texto">Seguí la asistencia, las notas y las novedades de tus hijos en la escuela.</p>
</section>

<?php if ($salidasPendientes > 0): ?>
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2" role="note">
        <i class="bi bi-bus-front" aria-hidden="true"></i>
        <div class="flex-grow-1">Tenés <strong><?= (int) $salidasPendientes ?> <?= $salidasPendientes === 1 ? 'salida educativa' : 'salidas educativas' ?></strong> esperando tu autorización.</div>
        <a href="<?= e(sgei_url('views/salidas/autorizar.php')) ?>" class="btn btn-sm btn-destacado">Responder ahora</a>
    </div>
<?php endif; ?>

<!-- ============ UNA TARJETA POR HIJO ============ -->
<h2 class="sgei-subseccion">Mis hijos</h2>
<div class="row g-3 mb-4">
    <?php foreach ($hijos as $hijo): ?>
        <div class="col-12 col-lg-6">
            <section class="card h-100" aria-labelledby="hijo<?= (int) $hijo['id'] ?>">
                <div class="card-header">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    <h3 id="hijo<?= (int) $hijo['id'] ?>"><?= e($hijo['nombre'] . ' ' . $hijo['apellido']) ?></h3>
                    <span class="badge text-bg-warning ms-auto"><?= e($hijo['division']) ?> · <?= e($hijo['turno']) ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <span class="d-block fs-3 fw-bold"><?= (int) $hijo['asistencia'] ?> %</span>
                            <small class="text-body-secondary">Asistencia</small>
                        </div>
                        <div class="col-4">
                            <span class="d-block fs-3 fw-bold"><?= e(number_format($hijo['promedio'], 2, ',', '.')) ?></span>
                            <small class="text-body-secondary">Promedio</small>
                        </div>
                        <div class="col-4">
                            <span class="d-block fs-3 fw-bold"><?= (int) $hijo['faltas'] ?></span>
                            <small class="text-body-secondary">Faltas</small>
                        </div>
                    </div>
                    <div class="progress mb-2" role="progressbar" aria-label="Asistencia de <?= e($hijo['nombre']) ?>"
                         aria-valuenow="<?= (int) $hijo['asistencia'] ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: <?= (int) $hijo['asistencia'] ?>%"></div>
                    </div>
                    <?php if ($hijo['asistencia'] < 85): ?>
                        <p class="small mb-0"><span class="badge-estado estado-atencion">Atención</span> La asistencia está por debajo del 85 %.</p>
                    <?php endif; ?>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <a href="<?= e(sgei_url('views/asistencia/hijo.php?hijo=' . (int) $hijo['id'])) ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-calendar-check" aria-hidden="true"></i> Ver asistencia
                    </a>
                    <a href="<?= e(sgei_url('views/notas/hijo.php?hijo=' . (int) $hijo['id'])) ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-journal-text" aria-hidden="true"></i> Ver notas
                    </a>
                </div>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="sgei-subseccion">Accesos rápidos</h2>
<div class="row g-3">
    <?php foreach ($accesos as $acceso): ?>
        <div class="col-6 col-md-4 col-xl-3">
            <a href="<?= e(sgei_url($acceso['url'])) ?>" class="card h-100 text-decoration-none">
                <div class="card-body text-center">
                    <i class="bi <?= e($acceso['icono']) ?> fs-2 text-primary" aria-hidden="true"></i>
                    <strong class="d-block mt-2"><?= e($acceso['texto']) ?></strong>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
