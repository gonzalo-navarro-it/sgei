<?php
/**
 * =====================================================================
 * SGEI – views/docentes/cobertura.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * COBERTURA DE DOCENTES: para la fecha elegida (hoy por defecto), las
 * clases de sus divisiones con el docente y si vino o no. Las horas
 * libres por ausencia quedan marcadas "a cubrir". El preceptor carga el
 * estado del docente (POST: docente_persona_id, fecha, estado).
 *
 * Tablas usadas: asistencias_docentes, horarios, docente_materia_division,
 *                materias, personas
 * =====================================================================
 */
$tituloPagina  = 'Cobertura de docentes';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/docentes/cobertura.php';

$estados = ['Presente', 'Ausente', 'Tarde', 'Justificado', 'Licencia'];
$tono = ['Presente' => 'estado-positivo', 'Tarde' => 'estado-atencion', 'Ausente' => 'estado-negativo', 'Justificado' => 'estado-info', 'Licencia' => 'estado-neutro', 'Sin cargar' => 'estado-atencion'];
$fecha = $_GET['fecha'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    $fecha = date('Y-m-d');
}

// DATOS DE EJEMPLO: clases del día en 1A y 1B con el estado del docente
$clases = [
    ['hora_inicio' => '08:00', 'hora_fin' => '09:30', 'division' => '1A', 'materia' => 'Matemática', 'docente_id' => 201, 'docente' => 'Giménez, Laura',   'estado' => 'Presente'],
    ['hora_inicio' => '09:45', 'hora_fin' => '11:15', 'division' => '1A', 'materia' => 'Lengua',     'docente_id' => 202, 'docente' => 'Serrano, Pablo',   'estado' => 'Tarde'],
    ['hora_inicio' => '11:30', 'hora_fin' => '12:30', 'division' => '1A', 'materia' => 'Historia',   'docente_id' => 204, 'docente' => 'Quinteros, Jorge', 'estado' => 'Ausente'],
    ['hora_inicio' => '13:00', 'hora_fin' => '14:30', 'division' => '1B', 'materia' => 'Biología',   'docente_id' => 205, 'docente' => 'Vega, Analía',     'estado' => 'Licencia'],
    ['hora_inicio' => '14:45', 'hora_fin' => '16:15', 'division' => '1B', 'materia' => 'Matemática', 'docente_id' => 201, 'docente' => 'Giménez, Laura',   'estado' => 'Sin cargar'],
];
$aCubrir = count(array_filter($clases, fn($c) => in_array($c['estado'], ['Ausente', 'Licencia'], true)));
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cobertura de docentes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Cobertura de docentes</h1>
        <p class="sgei-subtitulo">Qué docentes vinieron hoy y qué horas quedan libres para cubrir.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Asistencia docente recibida (demo, no se guardó):</strong> <?= e($recibido['estado'] ?? '') ?>.</div></div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir fecha">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/docentes/cobertura.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-4">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" id="fecha" name="fecha" class="form-control" value="<?= e($fecha) ?>" onchange="this.form.submit()">
            </div>
            <div class="col-12 col-sm-6 col-md-8">
                <?php if ($aCubrir > 0): ?>
                    <span class="badge-estado estado-negativo"><?= $aCubrir ?> <?= $aCubrir === 1 ? 'hora' : 'horas' ?> a cubrir</span>
                <?php endif; ?>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header"><i class="bi bi-person-badge" aria-hidden="true"></i><h2 id="tituloTabla">Clases del <?= e(date('d/m/Y', strtotime($fecha))) ?></h2></div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Cobertura de docentes del día</caption>
            <thead><tr><th scope="col">Horario</th><th scope="col">División</th><th scope="col">Materia</th><th scope="col">Docente</th><th scope="col">Estado</th><th scope="col">Cargar estado</th></tr></thead>
            <tbody>
                <?php foreach ($clases as $i => $c): ?>
                    <tr>
                        <td data-label="Horario"><?= e($c['hora_inicio']) ?> – <?= e($c['hora_fin']) ?></td>
                        <td data-label="División"><?= e($c['division']) ?></td>
                        <td data-label="Materia"><?= e($c['materia']) ?></td>
                        <td data-label="Docente" class="fw-semibold"><?= e($c['docente']) ?></td>
                        <td data-label="Estado">
                            <span class="badge-estado <?= e($tono[$c['estado']]) ?>"><?= e($c['estado']) ?></span>
                            <?php if (in_array($c['estado'], ['Ausente', 'Licencia'], true)): ?><span class="badge-estado estado-negativo ms-1">A cubrir</span><?php endif; ?>
                        </td>
                        <td data-label="Cargar estado">
                            <form method="post" action="<?= e(sgei_url('views/docentes/cobertura.php?fecha=' . $fecha)) ?>" class="d-flex gap-1">
                                <input type="hidden" name="docente_persona_id" value="<?= (int) $c['docente_id'] ?>">
                                <input type="hidden" name="fecha" value="<?= e($fecha) ?>">
                                <label for="estado<?= $i ?>" class="visually-hidden">Estado de <?= e($c['docente']) ?></label>
                                <select id="estado<?= $i ?>" name="estado" class="form-select form-select-sm">
                                    <?php foreach ($estados as $es): ?><option value="<?= e($es) ?>" <?= $es === $c['estado'] ? 'selected' : '' ?>><?= e($es) ?></option><?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary" aria-label="Guardar estado de <?= e($c['docente']) ?>"><i class="bi bi-check-lg" aria-hidden="true"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
