<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/directivo.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * PANEL INSTITUCIONAL: saludo, 4 indicadores de la escuela y accesos a
 * todas las pantallas del directivo. Sin tablas ni formularios.
 *
 * De dónde salen los números (cuando el profesor conecte la base):
 *   matriculas (estado = 'activa'), asistencias_alumnos (hoy, 'Ausente'),
 *   tramites (Solicitado / En proceso), informes_desempeno (estado = 'Abierto')
 * =====================================================================
 */
$tituloPagina  = 'Panel institucional';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/dashboard/directivo.php';

// DATOS DE EJEMPLO
$indicadores = [
    ['numero' => 284, 'texto' => 'Matrículas activas',         'icono' => 'bi-people',         'url' => 'views/matricula/gestion.php',      'variante' => ''],
    ['numero' => 12,  'texto' => 'Ausencias de hoy',           'icono' => 'bi-person-dash',    'url' => 'views/asistencia/general.php',     'variante' => 'sgei-dato--blanco'],
    ['numero' => 7,   'texto' => 'Trámites pendientes',        'icono' => 'bi-hourglass-split','url' => 'views/reportes/institucional.php', 'variante' => 'sgei-dato--blanco'],
    ['numero' => 3,   'texto' => 'Informes de desempeño abiertos','icono' => 'bi-clipboard-data','url' => 'views/desempeno/docentes.php',  'variante' => 'sgei-dato--oscuro'],
];
$secciones = [
    'Institución' => [
        ['url' => 'views/integrantes/listado.php', 'icono' => 'bi-people',          'texto' => 'Integrantes',            'detalle' => 'Personas y usuarios del sistema'],
        ['url' => 'views/matricula/gestion.php',   'icono' => 'bi-person-plus',     'texto' => 'Matrícula y carreras',   'detalle' => 'Inscriptos por carrera y división'],
        ['url' => 'views/aulas/situacion.php',     'icono' => 'bi-door-closed',     'texto' => 'Situación de las aulas', 'detalle' => 'Ocupación y preceptores'],
        ['url' => 'views/asistencia/general.php',  'icono' => 'bi-clipboard-check', 'texto' => 'Asistencias',            'detalle' => 'Alumnos y docentes'],
    ],
    'Seguimiento' => [
        ['url' => 'views/desempeno/docentes.php',     'icono' => 'bi-graph-up',       'texto' => 'Desempeño docente',      'detalle' => 'Informes y conflictos'],
        ['url' => 'views/reportes/institucional.php', 'icono' => 'bi-bar-chart',      'texto' => 'Reportes',               'detalle' => 'Números para imprimir'],
        ['url' => 'views/reuniones/gestion.php',      'icono' => 'bi-calendar-event', 'texto' => 'Reuniones con familias', 'detalle' => 'Convocatorias y confirmaciones'],
        ['url' => 'views/agenda/actividades.php',     'icono' => 'bi-calendar3',      'texto' => 'Agenda de actividades',  'detalle' => 'Tareas del equipo'],
    ],
];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Panel institucional</h1>
    <p class="sgei-bienvenida__texto">Un vistazo a la escuela hoy: matrícula, asistencia, trámites y seguimiento docente.</p>
</section>

<div class="row g-3 mb-4">
    <?php foreach ($indicadores as $ind): ?>
        <div class="col-6 col-xl-3">
            <a class="sgei-dato <?= e($ind['variante']) ?>" href="<?= e(sgei_url($ind['url'])) ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($ind['icono']) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $ind['numero'] ?></span><span class="sgei-dato__texto"><?= e($ind['texto']) ?></span></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<?php foreach ($secciones as $titulo => $accesos): ?>
    <h2 class="sgei-subseccion"><?= e($titulo) ?></h2>
    <div class="row g-3 mb-4">
        <?php foreach ($accesos as $acceso): ?>
            <div class="col-12 col-md-6 col-xl-3">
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
<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
