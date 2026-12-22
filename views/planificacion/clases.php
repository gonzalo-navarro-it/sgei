<?php
/**
 * =====================================================================
 * SGEI – views/planificacion/clases.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * PLANIFICACIÓN DE CLASES: lista de planificaciones de la asignación
 * elegida, ordenada por fecha de clase. "Nueva planificación" y
 * "Reprogramar" (cambia fecha_clase) abren un modal.
 * Nota: no hay permiso de planificación en la base (lo resuelve el profesor).
 *
 * Tablas usadas: planificaciones, docente_materia_division
 * =====================================================================
 */
$tituloPagina  = 'Planificación de clases';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/planificacion/clases.php';

$tipos = ['Clase', 'Unidad', 'Proyecto'];   // ENUM planificaciones.tipo
$tonoTipo = ['Clase' => 'estado-info', 'Unidad' => 'estado-positivo', 'Proyecto' => 'estado-atencion'];

$asignaciones = [
    11 => ['id' => 11, 'texto' => 'Matemática – 1A'],
    12 => ['id' => 12, 'texto' => 'Matemática – 2A'],
];
$asignacionId = (int) ($_GET['asignacion'] ?? 0);
if (!isset($asignaciones[$asignacionId])) {
    $asignacionId = array_key_first($asignaciones);
}

// DATOS DE EJEMPLO
$planificacionesPor = [
    11 => [
        ['id' => 41, 'titulo' => 'Unidad 4: Ecuaciones',         'tipo' => 'Unidad',   'fecha_clase' => '2026-09-01', 'objetivos' => 'Resolver ecuaciones de primer grado.', 'contenido' => 'Igualdad, despeje, verificación.', 'archivo_adjunto' => 'unidad4.pdf'],
        ['id' => 42, 'titulo' => 'Ecuaciones con fracciones',     'tipo' => 'Clase',    'fecha_clase' => '2026-09-30', 'objetivos' => 'Aplicar m.c.m. para despejar.',       'contenido' => 'Ejercicios 1 a 12 de la guía.',   'archivo_adjunto' => null],
        ['id' => 43, 'titulo' => 'Feria de matemática',          'tipo' => 'Proyecto', 'fecha_clase' => '2026-10-10', 'objetivos' => 'Presentar juegos matemáticos.',       'contenido' => 'Grupos de 4, afiches y maquetas.', 'archivo_adjunto' => 'consigna_feria.pdf'],
    ],
    12 => [
        ['id' => 51, 'titulo' => 'Funciones lineales',           'tipo' => 'Unidad',   'fecha_clase' => '2026-09-08', 'objetivos' => 'Graficar y leer funciones.',          'contenido' => 'Pendiente, ordenada, gráficos.',   'archivo_adjunto' => null],
        ['id' => 52, 'titulo' => 'Repaso para el recuperatorio', 'tipo' => 'Clase',    'fecha_clase' => '2026-10-01', 'objetivos' => 'Revisar errores del parcial.',        'contenido' => 'Corrección grupal.',               'archivo_adjunto' => null],
    ],
];
$planificaciones = $planificacionesPor[$asignacionId];
usort($planificaciones, fn($a, $b) => strcmp($a['fecha_clase'], $b['fecha_clase']));
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
$urlPropia = 'views/planificacion/clases.php?asignacion=' . $asignacionId;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Planificación de clases</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Planificación de clases</h1>
        <p class="sgei-subtitulo">Clases, unidades y proyectos de cada curso.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNueva"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva planificación</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó).</strong></div></div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir curso">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/planificacion/clases.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="asignacion" class="form-label">Materia y división</label>
                <select id="asignacion" name="asignacion" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($asignaciones as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= $a['id'] === $asignacionId ? 'selected' : '' ?>><?= e($a['texto']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<?php foreach ($planificaciones as $p): ?>
    <article class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <h2 class="h5 mb-1"><?= e($p['titulo']) ?></h2>
                    <small class="text-body-secondary"><i class="bi bi-calendar-event" aria-hidden="true"></i> <?= e(date('d/m/Y', strtotime($p['fecha_clase']))) ?></small>
                </div>
                <span class="badge-estado <?= e($tonoTipo[$p['tipo']]) ?>"><?= e($p['tipo']) ?></span>
            </div>
            <p class="mb-1"><strong>Objetivos:</strong> <?= e($p['objetivos']) ?></p>
            <p class="mb-2"><strong>Contenido:</strong> <?= e($p['contenido']) ?></p>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($p['archivo_adjunto'] !== null): ?>
                    <a href="<?= e(sgei_url('uploads/planificaciones/' . $p['archivo_adjunto'])) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-paperclip" aria-hidden="true"></i> <?= e($p['archivo_adjunto']) ?>
                    </a>
                <?php endif; ?>
                <button type="button" class="btn btn-sm btn-outline-secondary btn-reprogramar" data-bs-toggle="modal" data-bs-target="#modalReprogramar"
                        data-id="<?= (int) $p['id'] ?>" data-titulo="<?= e($p['titulo']) ?>" data-fecha="<?= e($p['fecha_clase']) ?>">
                    <i class="bi bi-calendar2-week" aria-hidden="true"></i> Reprogramar
                </button>
            </div>
        </div>
    </article>
<?php endforeach; ?>

<div class="modal fade" id="modalNueva" tabindex="-1" aria-labelledby="tituloNueva" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url($urlPropia)) ?>" enctype="multipart/form-data" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloNueva">Nueva planificación · <?= e($asignaciones[$asignacionId]['texto']) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <input type="hidden" name="docente_materia_division_id" value="<?= (int) $asignacionId ?>">
                <div class="row g-3">
                    <div class="col-12 col-md-6"><label for="titulo" class="form-label requerido">Título</label>
                        <input type="text" id="titulo" name="titulo" class="form-control" required maxlength="150">
                        <div class="invalid-feedback">Escribí un título.</div></div>
                    <div class="col-6 col-md-3"><label for="tipo" class="form-label">Tipo</label>
                        <select id="tipo" name="tipo" class="form-select"><?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6 col-md-3"><label for="fecha_clase" class="form-label requerido">Fecha</label>
                        <input type="date" id="fecha_clase" name="fecha_clase" class="form-control" required>
                        <div class="invalid-feedback">Elegí la fecha.</div></div>
                    <div class="col-12"><label for="objetivos" class="form-label">Objetivos</label>
                        <textarea id="objetivos" name="objetivos" class="form-control" rows="2"></textarea></div>
                    <div class="col-12"><label for="contenido" class="form-label">Contenido</label>
                        <textarea id="contenido" name="contenido" class="form-control" rows="3"></textarea></div>
                    <div class="col-12"><label for="archivo_adjunto" class="form-label">Archivo adjunto</label>
                        <input type="file" id="archivo_adjunto" name="archivo_adjunto" class="form-control" accept=".pdf">
                        <div class="form-text">Solo .pdf</div></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalReprogramar" tabindex="-1" aria-labelledby="tituloReprogramar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url($urlPropia)) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloReprogramar">Reprogramar clase</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="reproId">
                <p id="reproTitulo" class="fw-semibold"></p>
                <label for="reproFecha" class="form-label requerido">Nueva fecha</label>
                <input type="date" id="reproFecha" name="fecha_clase" class="form-control" required>
                <div class="invalid-feedback">Elegí la nueva fecha.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Reprogramar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-reprogramar').forEach((b) => b.addEventListener('click', () => {
    document.getElementById('reproId').value = b.dataset.id;
    document.getElementById('reproTitulo').textContent = b.dataset.titulo;
    document.getElementById('reproFecha').value = b.dataset.fecha;
}));
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
