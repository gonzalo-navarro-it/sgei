<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/hijo.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * FALTAS Y ASISTENCIAS DEL HIJO (solo lectura).
 * Selector de hijo arriba; resumen, tabla por materia y detalle diario.
 * El % de asistencia cuenta Presente y Tarde como asistencia.
 *
 * Tablas usadas: asistencias_alumnos, materias, matriculas, padre_alumno
 *
 * Consulta que armará el profesor (filtrada por el hijo elegido, que el
 * backend valida contra padre_alumno):
 *   SELECT a.fecha, a.estado, a.observacion, m.nombre AS materia
 *   FROM asistencias_alumnos a
 *   JOIN matriculas mt ON mt.id = a.matricula_id
 *   JOIN materias m    ON m.id = a.materia_id
 *   WHERE mt.alumno_persona_id = :hijo
 *   ORDER BY a.fecha DESC
 * =====================================================================
 */
$tituloPagina  = 'Faltas y asistencias';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/asistencia/hijo.php';

// Hijos del padre (padre_alumno + personas)
$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A'],
    102 => ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B'],
];
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!isset($hijos[$hijoId])) {
    $hijoId = array_key_first($hijos);
}
$hijo = $hijos[$hijoId];

// DATOS DE EJEMPLO por hijo
$asistenciasPorHijo = [
    101 => [
        ['fecha' => '2026-09-25', 'materia' => 'Matemática', 'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-25', 'materia' => 'Lengua',     'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-24', 'materia' => 'Matemática', 'estado' => 'Tarde',       'observacion' => 'Ingresó 8:25.'],
        ['fecha' => '2026-09-24', 'materia' => 'Historia',   'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-23', 'materia' => 'Lengua',     'estado' => 'Ausente',     'observacion' => ''],
        ['fecha' => '2026-09-22', 'materia' => 'Matemática', 'estado' => 'Justificado', 'observacion' => 'Turno médico.'],
        ['fecha' => '2026-09-22', 'materia' => 'Historia',   'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-19', 'materia' => 'Lengua',     'estado' => 'Licencia',    'observacion' => 'Viaje familiar informado.'],
        ['fecha' => '2026-09-18', 'materia' => 'Historia',   'estado' => 'Presente',    'observacion' => ''],
    ],
    102 => [
        ['fecha' => '2026-09-25', 'materia' => 'Matemática', 'estado' => 'Ausente',     'observacion' => ''],
        ['fecha' => '2026-09-24', 'materia' => 'Lengua',     'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-24', 'materia' => 'Matemática', 'estado' => 'Presente',    'observacion' => ''],
        ['fecha' => '2026-09-23', 'materia' => 'Lengua',     'estado' => 'Tarde',       'observacion' => 'Ingresó 13:20.'],
        ['fecha' => '2026-09-22', 'materia' => 'Matemática', 'estado' => 'Ausente',     'observacion' => 'Sin aviso.'],
        ['fecha' => '2026-09-19', 'materia' => 'Lengua',     'estado' => 'Justificado', 'observacion' => 'Certificado médico.'],
    ],
];
$registros = $asistenciasPorHijo[$hijoId] ?? [];

$tonoEstado = [
    'Presente'    => 'estado-positivo',
    'Tarde'       => 'estado-atencion',
    'Justificado' => 'estado-info',
    'Licencia'    => 'estado-neutro',
    'Ausente'     => 'estado-negativo',
];

// Resumen general y por materia
$cuenta = array_fill_keys(array_keys($tonoEstado), 0);
$porMateria = [];
foreach ($registros as $r) {
    $cuenta[$r['estado']]++;
    $porMateria[$r['materia']] ??= array_fill_keys(array_keys($tonoEstado), 0);
    $porMateria[$r['materia']][$r['estado']]++;
}
$porcentaje = fn(array $c): int => array_sum($c) > 0 ? (int) round(($c['Presente'] + $c['Tarde']) * 100 / array_sum($c)) : 0;
$materias = array_keys($porMateria);
sort($materias);

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Faltas y asistencias</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asistencia de <?= e($hijo['nombre']) ?></h1>
        <p class="sgei-subtitulo">División <?= e($hijo['division']) ?> · Ciclo lectivo 2026 · Solo lectura.</p>
    </div>
</div>

<section class="card mb-4" aria-label="Elegir hijo">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/asistencia/hijo.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Ver la asistencia de:</label>
                <select id="hijo" name="hijo" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($hijos as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= $h['id'] === $hijoId ? 'selected' : '' ?>><?= e($h['apellido'] . ', ' . $h['nombre']) ?> (<?= e($h['division']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="sgei-dato">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-percent"></i></span>
            <div><span class="sgei-dato__numero"><?= $porcentaje($cuenta) ?> %</span><span class="sgei-dato__texto">Asistencia</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-person-x"></i></span>
            <div><span class="sgei-dato__numero"><?= $cuenta['Ausente'] ?></span><span class="sgei-dato__texto">Ausencias</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-alarm"></i></span>
            <div><span class="sgei-dato__numero"><?= $cuenta['Tarde'] ?></span><span class="sgei-dato__texto">Llegadas tarde</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-file-earmark-medical"></i></span>
            <div><span class="sgei-dato__numero"><?= $cuenta['Justificado'] + $cuenta['Licencia'] ?></span><span class="sgei-dato__texto">Justificadas y licencias</span></div>
        </div>
    </div>
</div>

<!-- ============ RESUMEN POR MATERIA ============ -->
<section class="card mb-4" aria-labelledby="tituloResumen">
    <div class="card-header">
        <i class="bi bi-bar-chart" aria-hidden="true"></i>
        <h2 id="tituloResumen">Resumen por materia</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Asistencia por materia</caption>
            <thead>
                <tr>
                    <th scope="col">Materia</th>
                    <th scope="col">Clases</th>
                    <th scope="col">Presentes</th>
                    <th scope="col">Ausencias</th>
                    <th scope="col">Tardes</th>
                    <th scope="col">Justif. y licencias</th>
                    <th scope="col">Asistencia</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materias as $materia):
                    $c = $porMateria[$materia];
                    $pct = $porcentaje($c);
                    ?>
                    <tr>
                        <td data-label="Materia" class="fw-semibold"><?= e($materia) ?></td>
                        <td data-label="Clases"><?= array_sum($c) ?></td>
                        <td data-label="Presentes"><?= $c['Presente'] ?></td>
                        <td data-label="Ausencias"><?= $c['Ausente'] ?></td>
                        <td data-label="Tardes"><?= $c['Tarde'] ?></td>
                        <td data-label="Justif. y licencias"><?= $c['Justificado'] + $c['Licencia'] ?></td>
                        <td data-label="Asistencia"><span class="badge-estado <?= $pct >= 85 ? 'estado-positivo' : ($pct >= 75 ? 'estado-atencion' : 'estado-negativo') ?>"><?= $pct ?> %</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- ============ DETALLE DÍA POR DÍA ============ -->
<section class="card mb-4" aria-labelledby="tituloDetalle">
    <div class="card-header">
        <i class="bi bi-calendar3" aria-hidden="true"></i>
        <h2 id="tituloDetalle">Detalle día por día</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaDetalle"><?= count($registros) ?></span> registros</span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <label for="filtroMateria" class="visually-hidden">Filtrar por materia</label>
                <select id="filtroMateria" class="form-select" data-filtro-tabla="#tablaDetalle" data-filtro-campo="materia">
                    <option value="">Todas las materias</option>
                    <?php foreach ($materias as $materia): ?>
                        <option value="<?= e($materia) ?>"><?= e($materia) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaDetalle" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaDetalle">
            <caption class="visually-hidden">Asistencia día por día</caption>
            <thead>
                <tr><th scope="col">Fecha</th><th scope="col">Materia</th><th scope="col">Estado</th><th scope="col">Observación</th></tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r): ?>
                    <tr data-materia="<?= e($r['materia']) ?>" data-estado="<?= e($r['estado']) ?>">
                        <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($r['fecha']))) ?></td>
                        <td data-label="Materia"><?= e($r['materia']) ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$r['estado']]) ?>"><?= e($r['estado']) ?></span></td>
                        <td data-label="Observación"><?= $r['observacion'] !== '' ? e($r['observacion']) : '<span class="text-body-secondary">—</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="4"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay registros con esos filtros.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<div class="alert alert-info" role="note">
    <i class="bi bi-info-circle" aria-hidden="true"></i>
    <div>Si una falta está mal cargada o tenés un certificado, presentalo en <strong>preceptoría</strong> para que la justifiquen.</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
