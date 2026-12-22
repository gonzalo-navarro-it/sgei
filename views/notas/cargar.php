<?php
/**
 * =====================================================================
 * SGEI – views/notas/cargar.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * CARGAR NOTAS: la docente elige materia y división (asignación) y una
 * evaluación; aparece un alumno por fila con nota (0 a 10), presente y
 * observación. "Guardar notas" envía toda la tabla por POST con
 * name="notas[matricula_id][campo]". "Nueva evaluación" abre un modal.
 *
 * Tablas usadas: evaluaciones, notas, matriculas, personas,
 *                docente_materia_division
 * =====================================================================
 */
$tituloPagina  = 'Cargar notas';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/notas/cargar.php';

$tiposEvaluacion = ['Examen', 'TP', 'Trabajo Práctico', 'Parcial', 'Final', 'Recuperatorio'];   // ENUM

// Asignaciones de la docente (docente_materia_division)
$asignaciones = [
    11 => ['id' => 11, 'texto' => 'Matemática – 1A'],
    12 => ['id' => 12, 'texto' => 'Matemática – 2A'],
];
$asignacionId = (int) ($_GET['asignacion'] ?? 0);
if (!isset($asignaciones[$asignacionId])) {
    $asignacionId = array_key_first($asignaciones);
}

// Evaluaciones de cada asignación
$evaluacionesPor = [
    11 => [21 => 'Parcial 1 (15/04)', 22 => 'TP Fracciones (10/06)', 23 => 'Parcial 2 (18/09)'],
    12 => [31 => 'Parcial 1 (15/04)', 32 => 'Parcial 2 (18/09)', 33 => 'Recuperatorio Parcial 1 (02/10)'],
];
$evaluaciones = $evaluacionesPor[$asignacionId];
$evaluacionId = (int) ($_GET['evaluacion'] ?? 0);
if (!isset($evaluaciones[$evaluacionId])) {
    $evaluacionId = array_key_last($evaluaciones);
}

// Alumnos de la división con la nota ya cargada (si hay)
$alumnosPor = [
    11 => [
        ['matricula_id' => 1,  'apellido' => 'Gómez',    'nombre' => 'Valentina', 'nota' => 8.50, 'presente' => 1, 'observacion' => ''],
        ['matricula_id' => 9,  'apellido' => 'López',    'nombre' => 'Mateo',     'nota' => 6.00, 'presente' => 1, 'observacion' => ''],
        ['matricula_id' => 10, 'apellido' => 'Martínez', 'nombre' => 'Julieta',   'nota' => 4.50, 'presente' => 1, 'observacion' => 'Recupera el 02/10'],
        ['matricula_id' => 11, 'apellido' => 'Paz',      'nombre' => 'Bruno',     'nota' => null, 'presente' => 0, 'observacion' => 'Ausente con certificado'],
        ['matricula_id' => 12, 'apellido' => 'Torres',   'nombre' => 'Lucía',     'nota' => 9.00, 'presente' => 1, 'observacion' => ''],
    ],
    12 => [
        ['matricula_id' => 2,  'apellido' => 'Fernández', 'nombre' => 'Ezequiel',   'nota' => 7.50, 'presente' => 1, 'observacion' => ''],
        ['matricula_id' => 5,  'apellido' => 'Benítez',   'nombre' => 'Lautaro', 'nota' => null, 'presente' => 1, 'observacion' => ''],
        ['matricula_id' => 13, 'apellido' => 'Díaz',      'nombre' => 'Agustina','nota' => 5.00, 'presente' => 1, 'observacion' => ''],
        ['matricula_id' => 14, 'apellido' => 'Ruiz',      'nombre' => 'Franco',  'nota' => 6.50, 'presente' => 1, 'observacion' => ''],
    ],
];
$alumnos = $alumnosPor[$asignacionId];
$notaMinima = 6.00;
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
$urlPropia = 'views/notas/cargar.php?asignacion=' . $asignacionId . '&evaluacion=' . $evaluacionId;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cargar notas</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Cargar notas</h1>
        <p class="sgei-subtitulo">Elegí la materia, la división y la evaluación. Las notas van de 0 a 10.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalEvaluacion"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva evaluación</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó).</strong>
            <?= isset($recibido['notas']) ? count($recibido['notas']) . ' alumnos.' : 'Nueva evaluación: ' . e($recibido['titulo'] ?? '') ?></div></div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir curso y evaluación">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/notas/cargar.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="asignacion" class="form-label">Materia y división</label>
                <select id="asignacion" name="asignacion" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($asignaciones as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= $a['id'] === $asignacionId ? 'selected' : '' ?>><?= e($a['texto']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label for="evaluacion" class="form-label">Evaluación</label>
                <select id="evaluacion" name="evaluacion" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($evaluaciones as $id => $texto): ?>
                        <option value="<?= (int) $id ?>" <?= $id === $evaluacionId ? 'selected' : '' ?>><?= e($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<form method="post" action="<?= e(sgei_url($urlPropia)) ?>" class="needs-validation" novalidate>
    <input type="hidden" name="evaluacion_id" value="<?= (int) $evaluacionId ?>">
    <section class="card" aria-labelledby="tituloPlanilla">
        <div class="card-header">
            <i class="bi bi-journal-plus" aria-hidden="true"></i>
            <h2 id="tituloPlanilla"><?= e($asignaciones[$asignacionId]['texto']) ?> · <?= e($evaluaciones[$evaluacionId]) ?></h2>
            <span class="badge text-bg-warning ms-auto"><?= count($alumnos) ?> alumnos</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sgei tabla-apilable">
                <caption class="visually-hidden">Planilla de notas</caption>
                <thead><tr><th scope="col">Alumno</th><th scope="col">Nota</th><th scope="col">Presente</th><th scope="col">Observación</th></tr></thead>
                <tbody>
                    <?php foreach ($alumnos as $al):
                        $mid = (int) $al['matricula_id'];
                        ?>
                        <tr>
                            <td data-label="Alumno" class="fw-semibold">
                                <?= e($al['apellido'] . ', ' . $al['nombre']) ?>
                                <?php if ($al['nota'] !== null && $al['nota'] < $notaMinima): ?><span class="badge-estado estado-negativo ms-1">Bajo 6</span><?php endif; ?>
                            </td>
                            <td data-label="Nota">
                                <label for="nota<?= $mid ?>" class="visually-hidden">Nota de <?= e($al['nombre']) ?></label>
                                <input type="number" id="nota<?= $mid ?>" name="notas[<?= $mid ?>][nota]" class="form-control" min="0" max="10" step="0.01"
                                       value="<?= $al['nota'] === null ? '' : e(number_format($al['nota'], 2, '.', '')) ?>">
                                <div class="invalid-feedback">Entre 0 y 10.</div>
                            </td>
                            <td data-label="Presente">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="presente<?= $mid ?>" name="notas[<?= $mid ?>][presente]" value="1" <?= $al['presente'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="presente<?= $mid ?>">Presente</label>
                                </div>
                            </td>
                            <td data-label="Observación">
                                <label for="obs<?= $mid ?>" class="visually-hidden">Observación</label>
                                <input type="text" id="obs<?= $mid ?>" name="notas[<?= $mid ?>][observacion]" class="form-control" maxlength="255" value="<?= e($al['observacion']) ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="sgei-form-acciones mt-0 pt-0 border-0">
                <a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar notas</button>
            </div>
        </div>
    </section>
</form>

<div class="modal fade" id="modalEvaluacion" tabindex="-1" aria-labelledby="tituloEvaluacion" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url($urlPropia)) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloEvaluacion">Nueva evaluación · <?= e($asignaciones[$asignacionId]['texto']) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <input type="hidden" name="docente_materia_division_id" value="<?= (int) $asignacionId ?>">
                <div class="mb-3"><label for="titulo" class="form-label requerido">Título</label>
                    <input type="text" id="titulo" name="titulo" class="form-control" required maxlength="150">
                    <div class="invalid-feedback">Escribí un título.</div></div>
                <div class="row g-3">
                    <div class="col-12 col-sm-6"><label for="tipo" class="form-label requerido">Tipo</label>
                        <select id="tipo" name="tipo" class="form-select" required>
                            <option value="">Elegí…</option>
                            <?php foreach ($tiposEvaluacion as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
                        </select><div class="invalid-feedback">Elegí el tipo.</div></div>
                    <div class="col-12 col-sm-6"><label for="fecha_programada" class="form-label">Fecha</label>
                        <input type="date" id="fecha_programada" name="fecha_programada" class="form-control"></div>
                    <div class="col-12 col-sm-6"><label for="ponderacion" class="form-label">Ponderación (%)</label>
                        <input type="number" id="ponderacion" name="ponderacion" class="form-control" min="0" max="100" step="0.01" value="100">
                        <div class="invalid-feedback">Entre 0 y 100.</div></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear evaluación</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
