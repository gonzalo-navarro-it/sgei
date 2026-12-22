<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/docente.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * PANEL DEL DOCENTE: saludo, sus materias y divisiones (una card por
 * asignación de docente_materia_division), próximas evaluaciones y
 * accesos a su menú.
 * Docente de ejemplo: persona 201, Laura Giménez (Matemática en 1A y 2A).
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/dashboard/docente.php';

// DATOS DE EJEMPLO: docente_materia_division de la docente logueada
$asignaciones = [
    ['id' => 11, 'materia' => 'Matemática', 'division' => '1A', 'turno' => 'Mañana', 'alumnos' => 33, 'hoy' => 'Hoy 08:00 – 09:30 · Aula 12'],
    ['id' => 12, 'materia' => 'Matemática', 'division' => '2A', 'turno' => 'Mañana', 'alumnos' => 31, 'hoy' => 'Hoy 09:45 – 11:15 · Aula 5'],
];
$proximas = [
    ['fecha' => '2026-10-02', 'titulo' => 'Recuperatorio Parcial 1', 'division' => '2A', 'tipo' => 'Recuperatorio'],
    ['fecha' => '2026-10-08', 'titulo' => 'Parcial 3',               'division' => '1A', 'tipo' => 'Parcial'],
];
$accesos = [
    ['url' => 'views/notas/cargar.php',          'icono' => 'bi-journal-plus',    'texto' => 'Cargar notas'],
    ['url' => 'views/asistencia/pasar.php',      'icono' => 'bi-clipboard-check', 'texto' => 'Pasar asistencia'],
    ['url' => 'views/planificacion/clases.php',  'icono' => 'bi-calendar-week',   'texto' => 'Planificación'],
    ['url' => 'views/horarios/docente.php',      'icono' => 'bi-clock',           'texto' => 'Mi horario'],
    ['url' => 'views/comunicaciones/padres.php', 'icono' => 'bi-chat-dots',       'texto' => 'Comunicación con padres'],
];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Mis cursos</h1>
    <p class="sgei-bienvenida__texto">Notas, asistencia y planificación de tus materias del ciclo lectivo 2026.</p>
</section>

<h2 class="sgei-subseccion">Mis materias y divisiones</h2>
<div class="row g-3 mb-4">
    <?php foreach ($asignaciones as $a): ?>
        <div class="col-12 col-md-6">
            <section class="card h-100" aria-labelledby="asig<?= (int) $a['id'] ?>">
                <div class="card-header">
                    <i class="bi bi-easel" aria-hidden="true"></i>
                    <h3 id="asig<?= (int) $a['id'] ?>"><?= e($a['materia']) ?> · <?= e($a['division']) ?></h3>
                    <span class="badge text-bg-warning ms-auto"><?= (int) $a['alumnos'] ?> alumnos</span>
                </div>
                <div class="card-body">
                    <p class="mb-0"><i class="bi bi-clock me-1" aria-hidden="true"></i> <?= e($a['hoy']) ?></p>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    <a href="<?= e(sgei_url('views/asistencia/pasar.php?asignacion=' . (int) $a['id'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Pasar asistencia</a>
                    <a href="<?= e(sgei_url('views/notas/cargar.php?asignacion=' . (int) $a['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-journal-plus" aria-hidden="true"></i> Cargar notas</a>
                </div>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-5">
        <section class="card h-100" aria-labelledby="tituloProximas">
            <div class="card-header"><i class="bi bi-calendar-event" aria-hidden="true"></i><h2 id="tituloProximas">Próximas evaluaciones</h2></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($proximas as $p): ?>
                    <li class="list-group-item d-flex justify-content-between gap-2">
                        <div><strong><?= e($p['titulo']) ?></strong><br><small class="text-body-secondary"><?= e($p['division']) ?> · <?= e($p['tipo']) ?></small></div>
                        <span class="badge-estado estado-info"><?= e(date('d/m', strtotime($p['fecha']))) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
    <div class="col-12 col-xl-7">
        <h2 class="sgei-subseccion">Accesos</h2>
        <div class="row g-3">
            <?php foreach ($accesos as $acceso): ?>
                <div class="col-6 col-md-4">
                    <a href="<?= e(sgei_url($acceso['url'])) ?>" class="card h-100 text-decoration-none">
                        <div class="card-body text-center">
                            <i class="bi <?= e($acceso['icono']) ?> fs-2 text-primary" aria-hidden="true"></i>
                            <strong class="d-block mt-2"><?= e($acceso['texto']) ?></strong>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
