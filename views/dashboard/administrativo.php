<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/administrativo.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * PANEL DE INICIO del administrativo: saludo, 4 números clave y accesos
 * a todas las pantallas del rol. Sin tablas ni formularios.
 *
 * Tablas de donde salen los números (cuando el profesor conecte la base):
 *   matriculas (estado = 'activa' del ciclo activo)
 *   tramites (estado IN ('Solicitado','En proceso'))
 *   legajos_documentos (estado = 'Vencido')
 *   asistencias_alumnos (fecha = CURDATE() AND estado = 'Ausente')
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/dashboard/administrativo.php';

// DATOS DE EJEMPLO (después salen de las consultas de arriba)
$resumen = [
    'matriculas_activas' => 284,
    'tramites_pend'      => 7,
    'legajos_vencidos'   => 5,
    'ausencias_hoy'      => 12,
];

// Accesos: las mismas pantallas del menú (config/routes.php)
$accesos = [
    ['url' => 'views/alumnos/listado.php',     'icono' => 'bi-people',            'texto' => 'Control de alumnos',        'detalle' => 'Padrón y estado de matrícula'],
    ['url' => 'views/alumnos/alta.php',        'icono' => 'bi-person-plus',       'texto' => 'Alta de alumno',            'detalle' => 'Datos personales, matrícula y tutor'],
    ['url' => 'views/horarios/asignar.php',    'icono' => 'bi-calendar-week',     'texto' => 'Asignación de horarios',    'detalle' => 'Grilla semanal por división'],
    ['url' => 'views/tramites/listado.php',    'icono' => 'bi-file-earmark-text', 'texto' => 'Certificados y constancias','detalle' => 'Trámites solicitados'],
    ['url' => 'views/legajos/listado.php',     'icono' => 'bi-folder2-open',      'texto' => 'Legajos',                   'detalle' => 'Documentación y vencimientos'],
    ['url' => 'views/asistencia/alumnos.php',  'icono' => 'bi-clipboard-check',   'texto' => 'Asistencia de alumnos',     'detalle' => 'Consulta por división y materia'],
    ['url' => 'views/asistencia/docentes.php', 'icono' => 'bi-person-badge',      'texto' => 'Asistencia de docentes',    'detalle' => 'Presentes, tardanzas y licencias'],
];

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ BIENVENIDA ============ -->
<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Panel administrativo</h1>
    <p class="sgei-bienvenida__texto">Padrón de alumnos, matrículas, legajos, trámites y asistencia del ciclo lectivo 2026.</p>
</section>

<!-- ============ NÚMEROS CLAVE (enlazan a su pantalla) ============ -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a class="sgei-dato" href="<?= e(sgei_url('views/alumnos/listado.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-people"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['matriculas_activas'] ?></span><span class="sgei-dato__texto">Matrículas activas</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--blanco" href="<?= e(sgei_url('views/tramites/listado.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-hourglass-split"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['tramites_pend'] ?></span><span class="sgei-dato__texto">Trámites pendientes</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--blanco" href="<?= e(sgei_url('views/legajos/listado.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-folder-x"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['legajos_vencidos'] ?></span><span class="sgei-dato__texto">Legajos vencidos</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--oscuro" href="<?= e(sgei_url('views/asistencia/alumnos.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-person-dash"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['ausencias_hoy'] ?></span><span class="sgei-dato__texto">Ausencias de hoy</span></div>
        </a>
    </div>
</div>

<!-- ============ ACCESOS ============ -->
<h2 class="sgei-subseccion">Accesos rápidos</h2>
<div class="row g-3">
    <?php foreach ($accesos as $acceso): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <a href="<?= e(sgei_url($acceso['url'])) ?>" class="card h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi <?= e($acceso['icono']) ?> fs-3 text-primary" aria-hidden="true"></i>
                    <div>
                        <strong class="d-block"><?= e($acceso['texto']) ?></strong>
                        <small class="text-body-secondary"><?= e($acceso['detalle']) ?></small>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
