<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/preceptor.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * ASISTENCIA DE LA DIVISIÓN: igual que "Pasar asistencia" del docente,
 * pero se elige la división (no la materia) y en cada fila hay un
 * select de materia (materia_id es obligatorio en la tabla).
 * POST: asistencia[matricula_id][estado|materia_id|observacion], fecha.
 *
 * Tablas usadas: asistencias_alumnos, matriculas, personas, materias
 * =====================================================================
 */
$tituloPagina  = 'Asistencia';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/asistencia/preceptor.php';

$estados = ['Presente', 'Ausente', 'Tarde', 'Justificado', 'Licencia'];   // ENUM

// Divisiones del preceptor (divisiones.preceptor_id)
$divisiones = ['1A' => 'División 1A – Mañana', '1B' => 'División 1B – Tarde'];
$division = (string) ($_GET['division'] ?? '');
if (!isset($divisiones[$division])) {
    $division = array_key_first($divisiones);
}
$fecha = $_GET['fecha'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    $fecha = date('Y-m-d');
}

$materias = [1 => 'Matemática', 2 => 'Lengua', 3 => 'Historia', 4 => 'Biología'];
$alumnosPor = [
    '1A' => [
        ['matricula_id' => 1,  'apellido' => 'Gómez',    'nombre' => 'Valentina'],
        ['matricula_id' => 9,  'apellido' => 'López',    'nombre' => 'Mateo'],
        ['matricula_id' => 10, 'apellido' => 'Martínez', 'nombre' => 'Julieta'],
        ['matricula_id' => 11, 'apellido' => 'Paz',      'nombre' => 'Bruno'],
        ['matricula_id' => 12, 'apellido' => 'Torres',   'nombre' => 'Lucía'],
    ],
    '1B' => [
        ['matricula_id' => 3,  'apellido' => 'Fernández', 'nombre' => 'Sofía'],
        ['matricula_id' => 4,  'apellido' => 'Sosa',      'nombre' => 'Martina'],
        ['matricula_id' => 7,  'apellido' => 'Peralta',   'nombre' => 'Camila'],
        ['matricula_id' => 15, 'apellido' => 'Suárez',    'nombre' => 'Ignacio'],
    ],
];
$alumnos = $alumnosPor[$division];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;
$urlPropia = 'views/asistencia/preceptor.php?division=' . $division . '&fecha=' . $fecha;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asistencia</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asistencia de la división</h1>
        <p class="sgei-subtitulo">Planilla diaria. Por defecto todos figuran presentes.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Planilla recibida (demo, no se guardó):</strong> <?= isset($recibido['asistencia']) ? count($recibido['asistencia']) : 0 ?> alumnos.</div></div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir división y fecha">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/asistencia/preceptor.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="division" class="form-label">División</label>
                <select id="division" name="division" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($divisiones as $cod => $texto): ?>
                        <option value="<?= e($cod) ?>" <?= $cod === $division ? 'selected' : '' ?>><?= e($texto) ?></option>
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

<form method="post" action="<?= e(sgei_url($urlPropia)) ?>" class="needs-validation" novalidate>
    <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
    <section class="card" aria-labelledby="tituloPlanilla">
        <div class="card-header">
            <i class="bi bi-clipboard-check" aria-hidden="true"></i>
            <h2 id="tituloPlanilla"><?= e($divisiones[$division]) ?> · <?= e(date('d/m/Y', strtotime($fecha))) ?></h2>
            <span class="badge text-bg-warning ms-auto"><?= count($alumnos) ?> alumnos</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sgei tabla-apilable">
                <caption class="visually-hidden">Planilla de asistencia</caption>
                <thead><tr><th scope="col">Alumno</th><th scope="col">Materia</th><th scope="col">Estado</th><th scope="col">Observación</th></tr></thead>
                <tbody>
                    <?php foreach ($alumnos as $al):
                        $mid = (int) $al['matricula_id'];
                        ?>
                        <tr>
                            <td data-label="Alumno" class="fw-semibold"><?= e($al['apellido'] . ', ' . $al['nombre']) ?></td>
                            <td data-label="Materia">
                                <label for="mat<?= $mid ?>" class="visually-hidden">Materia</label>
                                <select id="mat<?= $mid ?>" name="asistencia[<?= $mid ?>][materia_id]" class="form-select form-select-sm" required>
                                    <?php foreach ($materias as $id => $n): ?><option value="<?= (int) $id ?>"><?= e($n) ?></option><?php endforeach; ?>
                                </select>
                            </td>
                            <td data-label="Estado">
                                <label for="est<?= $mid ?>" class="visually-hidden">Estado</label>
                                <select id="est<?= $mid ?>" name="asistencia[<?= $mid ?>][estado]" class="form-select form-select-sm">
                                    <?php foreach ($estados as $es): ?><option value="<?= e($es) ?>" <?= $es === 'Presente' ? 'selected' : '' ?>><?= e($es) ?></option><?php endforeach; ?>
                                </select>
                            </td>
                            <td data-label="Observación">
                                <label for="obs<?= $mid ?>" class="visually-hidden">Observación</label>
                                <input type="text" id="obs<?= $mid ?>" name="asistencia[<?= $mid ?>][observacion]" class="form-control form-control-sm" maxlength="255">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="sgei-form-acciones mt-0 pt-0 border-0">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar planilla</button>
            </div>
        </div>
    </section>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
