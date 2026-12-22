<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/pasar.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * PASAR ASISTENCIA: la docente elige materia y división y la fecha
 * (hoy por defecto). Un alumno por fila con 5 botones de estado
 * (Presente marcado por defecto). "Guardar asistencia" envía por POST
 * asistencia[matricula_id][estado|observacion]. Debajo, el resumen de
 * faltas por alumno en el período.
 *
 * Tablas usadas: asistencias_alumnos, matriculas, personas,
 *                docente_materia_division
 * =====================================================================
 */
$tituloPagina  = 'Pasar asistencia';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/asistencia/pasar.php';

$estados = ['Presente' => 'P', 'Ausente' => 'A', 'Tarde' => 'T', 'Justificado' => 'J', 'Licencia' => 'L'];   // ENUM

$asignaciones = [
    11 => ['id' => 11, 'texto' => 'Matemática – 1A'],
    12 => ['id' => 12, 'texto' => 'Matemática – 2A'],
];
$asignacionId = (int) ($_GET['asignacion'] ?? 0);
if (!isset($asignaciones[$asignacionId])) {
    $asignacionId = array_key_first($asignaciones);
}
$fecha = $_GET['fecha'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    $fecha = date('Y-m-d');
}

// DATOS DE EJEMPLO: alumnos de la división + faltas acumuladas en el período
$alumnosPor = [
    11 => [
        ['matricula_id' => 1,  'apellido' => 'Gómez',    'nombre' => 'Valentina', 'faltas' => 1, 'tardes' => 0],
        ['matricula_id' => 9,  'apellido' => 'López',    'nombre' => 'Mateo',     'faltas' => 3, 'tardes' => 2],
        ['matricula_id' => 10, 'apellido' => 'Martínez', 'nombre' => 'Julieta',   'faltas' => 0, 'tardes' => 1],
        ['matricula_id' => 11, 'apellido' => 'Paz',      'nombre' => 'Bruno',     'faltas' => 6, 'tardes' => 0],
        ['matricula_id' => 12, 'apellido' => 'Torres',   'nombre' => 'Lucía',     'faltas' => 1, 'tardes' => 1],
    ],
    12 => [
        ['matricula_id' => 2,  'apellido' => 'Fernández', 'nombre' => 'Ezequiel',    'faltas' => 2, 'tardes' => 1],
        ['matricula_id' => 5,  'apellido' => 'Benítez',   'nombre' => 'Lautaro',  'faltas' => 4, 'tardes' => 0],
        ['matricula_id' => 13, 'apellido' => 'Díaz',      'nombre' => 'Agustina', 'faltas' => 0, 'tardes' => 0],
        ['matricula_id' => 14, 'apellido' => 'Ruiz',      'nombre' => 'Franco',   'faltas' => 1, 'tardes' => 3],
    ],
];
$alumnos = $alumnosPor[$asignacionId];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
$urlPropia = 'views/asistencia/pasar.php?asignacion=' . $asignacionId . '&fecha=' . $fecha;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pasar asistencia</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Pasar asistencia</h1>
        <p class="sgei-subtitulo">Marcá el estado de cada alumno. Por defecto todos figuran presentes.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Asistencia recibida (demo, no se guardó):</strong> <?= isset($recibido['asistencia']) ? count($recibido['asistencia']) : 0 ?> alumnos.</div></div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir curso y fecha">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/asistencia/pasar.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="asignacion" class="form-label">Materia y división</label>
                <select id="asignacion" name="asignacion" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($asignaciones as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= $a['id'] === $asignacionId ? 'selected' : '' ?>><?= e($a['texto']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" id="fecha" name="fecha" class="form-control" value="<?= e($fecha) ?>" max="<?= date('Y-m-d') ?>" onchange="this.form.submit()">
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<form method="post" action="<?= e(sgei_url($urlPropia)) ?>">
    <input type="hidden" name="docente_materia_division_id" value="<?= (int) $asignacionId ?>">
    <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
    <section class="card mb-4" aria-labelledby="tituloPlanilla">
        <div class="card-header">
            <i class="bi bi-clipboard-check" aria-hidden="true"></i>
            <h2 id="tituloPlanilla"><?= e($asignaciones[$asignacionId]['texto']) ?> · <?= e(date('d/m/Y', strtotime($fecha))) ?></h2>
            <span class="badge text-bg-warning ms-auto"><?= count($alumnos) ?> alumnos</span>
        </div>
        <ul class="list-group list-group-flush">
            <?php foreach ($alumnos as $al):
                $mid = (int) $al['matricula_id'];
                ?>
                <li class="list-group-item py-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-lg-3 fw-semibold"><?= e($al['apellido'] . ', ' . $al['nombre']) ?></div>
                        <div class="col-12 col-lg-6">
                            <div class="btn-group flex-wrap" role="group" aria-label="Estado de <?= e($al['nombre']) ?>">
                                <?php foreach ($estados as $estado => $letra):
                                    $idBoton = 'e' . $mid . $letra;
                                    ?>
                                    <input type="radio" class="btn-check" name="asistencia[<?= $mid ?>][estado]" id="<?= e($idBoton) ?>" value="<?= e($estado) ?>" <?= $estado === 'Presente' ? 'checked' : '' ?>>
                                    <label class="btn btn-outline-primary btn-sm" for="<?= e($idBoton) ?>" data-bs-toggle="tooltip" title="<?= e($estado) ?>"><?= e($estado) ?></label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <label for="obs<?= $mid ?>" class="visually-hidden">Observación</label>
                            <input type="text" id="obs<?= $mid ?>" name="asistencia[<?= $mid ?>][observacion]" class="form-control form-control-sm" maxlength="255" placeholder="Observación (opcional)">
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="card-footer">
            <div class="sgei-form-acciones mt-0 pt-0 border-0">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar asistencia</button>
            </div>
        </div>
    </section>
</form>

<section class="card" aria-labelledby="tituloResumen">
    <div class="card-header card-header-claro"><i class="bi bi-bar-chart" aria-hidden="true"></i><h2 id="tituloResumen">Faltas en el período</h2></div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Resumen de faltas por alumno</caption>
            <thead><tr><th scope="col">Alumno</th><th scope="col">Ausencias</th><th scope="col">Llegadas tarde</th><th scope="col">Situación</th></tr></thead>
            <tbody>
                <?php foreach ($alumnos as $al): ?>
                    <tr>
                        <td data-label="Alumno" class="fw-semibold"><?= e($al['apellido'] . ', ' . $al['nombre']) ?></td>
                        <td data-label="Ausencias"><?= (int) $al['faltas'] ?></td>
                        <td data-label="Llegadas tarde"><?= (int) $al['tardes'] ?></td>
                        <td data-label="Situación"><span class="badge-estado <?= $al['faltas'] >= 5 ? 'estado-negativo' : ($al['faltas'] >= 3 ? 'estado-atencion' : 'estado-positivo') ?>"><?= $al['faltas'] >= 5 ? 'Muchas faltas' : ($al['faltas'] >= 3 ? 'Atención' : 'Regular') ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
