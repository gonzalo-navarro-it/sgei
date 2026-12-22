<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/estudiante.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * PANEL DEL ESTUDIANTE: saludo, 4 números (promedio, % asistencia,
 * próximas evaluaciones, materias pendientes), las próximas
 * evaluaciones y accesos a su menú. Pensada primero para celular.
 * Todo es del alumno logueado (en el ejemplo: persona 101, 2A).
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/dashboard/estudiante.php';

// DATOS DE EJEMPLO
$resumen = ['promedio' => 7.33, 'asistencia' => 92, 'proximas' => 3, 'pendientes' => 1];
$proximas = [
    ['fecha' => '2026-10-02', 'materia' => 'Matemática', 'titulo' => 'Recuperatorio Parcial 1', 'tipo' => 'Recuperatorio'],
    ['fecha' => '2026-10-06', 'materia' => 'Historia',   'titulo' => 'TP La Revolución de Mayo',  'tipo' => 'Trabajo Práctico'],
    ['fecha' => '2026-10-14', 'materia' => 'Lengua',     'titulo' => 'Examen de lectura',         'tipo' => 'Examen'],
];
$accesos = [
    ['url' => 'views/academico/perfil.php',        'icono' => 'bi-mortarboard',     'texto' => 'Perfil académico'],
    ['url' => 'views/horarios/estudiante.php',     'icono' => 'bi-clock',           'texto' => 'Horarios y avisos'],
    ['url' => 'views/evaluaciones/calendario.php', 'icono' => 'bi-calendar-check',  'texto' => 'TP y exámenes'],
    ['url' => 'views/mesas/inscripcion.php',       'icono' => 'bi-pencil-square',   'texto' => 'Mesas de final'],
    ['url' => 'views/sugerencias/enviar.php',      'icono' => 'bi-chat-left-text',  'texto' => 'Sugerencias y reclamos'],
];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, Ezequiel!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Mi cursada</h1>
    <p class="sgei-bienvenida__texto">2° A · Turno mañana · Ciclo lectivo 2026</p>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <a class="sgei-dato" href="<?= e(sgei_url('views/academico/perfil.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-star"></i></span>
            <div><span class="sgei-dato__numero"><?= e(number_format($resumen['promedio'], 2, ',', '.')) ?></span><span class="sgei-dato__texto">Promedio general</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--blanco" href="<?= e(sgei_url('views/academico/perfil.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-percent"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['asistencia'] ?> %</span><span class="sgei-dato__texto">Asistencia</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--blanco" href="<?= e(sgei_url('views/evaluaciones/calendario.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-calendar-event"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['proximas'] ?></span><span class="sgei-dato__texto">Próximas evaluaciones</span></div>
        </a>
    </div>
    <div class="col-6 col-xl-3">
        <a class="sgei-dato sgei-dato--oscuro" href="<?= e(sgei_url('views/mesas/inscripcion.php')) ?>">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-hourglass-split"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['pendientes'] ?></span><span class="sgei-dato__texto">Materia pendiente</span></div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-6">
        <section class="card h-100" aria-labelledby="tituloProximas">
            <div class="card-header">
                <i class="bi bi-calendar-check" aria-hidden="true"></i>
                <h2 id="tituloProximas">Próximas evaluaciones</h2>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($proximas as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <strong><?= e($p['titulo']) ?></strong><br>
                            <small class="text-body-secondary"><?= e($p['materia']) ?> · <?= e($p['tipo']) ?></small>
                        </div>
                        <span class="badge-estado estado-info"><?= e(date('d/m', strtotime($p['fecha']))) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="card-footer"><a href="<?= e(sgei_url('views/evaluaciones/calendario.php')) ?>">Ver todas</a></div>
        </section>
    </div>
    <div class="col-12 col-xl-6">
        <h2 class="sgei-subseccion">Accesos</h2>
        <div class="row g-3">
            <?php foreach ($accesos as $acceso): ?>
                <div class="col-6">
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
