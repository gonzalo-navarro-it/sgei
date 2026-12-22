<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/preceptor.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * PANEL DEL PRECEPTOR: saludo, 4 números del día (ausentes, docentes
 * que faltan, cumpleaños, salidas de la semana), sus divisiones y
 * accesos a su menú.
 * Preceptora de ejemplo: persona 301, Marcela Ruiz (1A y 1B).
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/dashboard/preceptor.php';

// DATOS DE EJEMPLO
$indicadores = [
    ['numero' => 5, 'texto' => 'Ausentes de hoy',          'icono' => 'bi-person-dash',  'url' => 'views/asistencia/preceptor.php', 'variante' => ''],
    ['numero' => 1, 'texto' => 'Docentes que faltan hoy',  'icono' => 'bi-person-x',     'url' => 'views/docentes/cobertura.php',   'variante' => 'sgei-dato--oscuro'],
    ['numero' => 2, 'texto' => 'Cumpleaños de hoy',        'icono' => 'bi-balloon',      'url' => 'views/cumpleanios/listado.php',  'variante' => 'sgei-dato--blanco'],
    ['numero' => 1, 'texto' => 'Salidas esta semana',      'icono' => 'bi-bus-front',    'url' => 'views/salidas/control.php',      'variante' => 'sgei-dato--blanco'],
];
$divisiones = [
    ['codigo' => '1A', 'turno' => 'Mañana', 'alumnos' => 33, 'presentes' => 30],
    ['codigo' => '1B', 'turno' => 'Tarde',  'alumnos' => 26, 'presentes' => 24],
];
$accesos = [
    ['url' => 'views/asistencia/preceptor.php', 'icono' => 'bi-clipboard-check', 'texto' => 'Asistencia'],
    ['url' => 'views/docentes/cobertura.php',   'icono' => 'bi-person-badge',    'texto' => 'Cobertura de docentes'],
    ['url' => 'views/salidas/control.php',      'icono' => 'bi-bus-front',       'texto' => 'Control de salidas'],
    ['url' => 'views/retiros/registrar.php',    'icono' => 'bi-door-open',       'texto' => 'Registrar retiro'],
    ['url' => 'views/cumpleanios/listado.php',  'icono' => 'bi-balloon',         'texto' => 'Cumpleaños'],
    ['url' => 'views/materiales/entregas.php',  'icono' => 'bi-box-seam',        'texto' => 'Materiales entregados'],
    ['url' => 'views/legajos/control.php',      'icono' => 'bi-folder-check',    'texto' => 'Documentación al día'],
];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Mis divisiones</h1>
    <p class="sgei-bienvenida__texto">Asistencia, retiros, salidas y novedades de 1A y 1B.</p>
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

<h2 class="sgei-subseccion">Hoy en mis divisiones</h2>
<div class="row g-3 mb-4">
    <?php foreach ($divisiones as $d):
        $pct = (int) round($d['presentes'] * 100 / max(1, $d['alumnos']));
        ?>
        <div class="col-12 col-md-6">
            <section class="card h-100" aria-labelledby="div<?= e($d['codigo']) ?>">
                <div class="card-header"><i class="bi bi-people" aria-hidden="true"></i>
                    <h3 id="div<?= e($d['codigo']) ?>">División <?= e($d['codigo']) ?></h3>
                    <span class="badge text-bg-warning ms-auto"><?= e($d['turno']) ?></span></div>
                <div class="card-body">
                    <p class="mb-2"><strong class="fs-4"><?= (int) $d['presentes'] ?></strong> presentes de <?= (int) $d['alumnos'] ?> (<?= $pct ?> %)</p>
                    <div class="progress" role="progressbar" aria-label="Presentes de <?= e($d['codigo']) ?>" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: <?= $pct ?>%"></div></div>
                </div>
                <div class="card-footer"><a href="<?= e(sgei_url('views/asistencia/preceptor.php?division=' . $d['codigo'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Tomar asistencia</a></div>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="sgei-subseccion">Accesos</h2>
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
