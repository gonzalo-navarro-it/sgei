<?php
/**
 * =====================================================================
 * SGEI – views/retiros/registrar.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * REGISTRAR RETIRO: formulario para anotar que un alumno se retira
 * antes de hora (alumno de sus divisiones, fecha y hora, motivo, quién
 * retira y documento) y tabla con los retiros del día. Si la familia lo
 * avisó antes desde su portal, figura "Aviso del padre: Sí".
 * Nota: no hay permiso de retiros en la base (lo resuelve el profesor).
 *
 * Tablas usadas: retiros_alumnos, matriculas, personas
 * =====================================================================
 */
$tituloPagina  = 'Registrar retiro';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/retiros/registrar.php';

// Alumnos de sus divisiones (matricula_id → texto)
$alumnos = [
    1 => 'Gómez, Valentina (1A)', 9 => 'López, Mateo (1A)', 10 => 'Martínez, Julieta (1A)',
    3 => 'Fernández, Sofía (1B)', 4 => 'Sosa, Martina (1B)', 7 => 'Peralta, Camila (1B)',
];

// DATOS DE EJEMPLO: retiros de hoy
$hoy = date('Y-m-d');
$retiros = [
    ['hora' => '10:15', 'alumno' => 'Gómez, Valentina (1A)', 'motivo' => 'Turno odontológico', 'retira_por' => 'Roberto Gómez',   'documento_retira' => '00000002', 'autorizado_por_padre' => 1],
    ['hora' => '11:40', 'alumno' => 'Paz, Bruno (1A)',       'motivo' => 'Se sintió mal',       'retira_por' => 'Andrea Paz',      'documento_retira' => '00000027', 'autorizado_por_padre' => 0],
    ['hora' => '15:30', 'alumno' => 'Fernández, Sofía (1B)', 'motivo' => 'Control pediátrico',  'retira_por' => 'Elsa Gutiérrez',  'documento_retira' => '00000026', 'autorizado_por_padre' => 1],
];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Registrar retiro</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Registrar retiro</h1>
        <p class="sgei-subtitulo">Anotá cada salida anticipada. Pedí siempre el DNI de quien retira.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Retiro recibido (demo, no se guardó):</strong> retira <?= e($recibido['retira_por'] ?? '') ?>.</div></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-12 col-xl-5">
        <section class="card" aria-labelledby="tituloForm">
            <div class="card-header"><i class="bi bi-door-open" aria-hidden="true"></i><h2 id="tituloForm">Nuevo retiro</h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(sgei_url('views/retiros/registrar.php')) ?>" class="needs-validation" novalidate>
                    <div class="mb-3"><label for="matricula_id" class="form-label requerido">Alumno</label>
                        <select id="matricula_id" name="matricula_id" class="form-select" required>
                            <option value="">Elegí el alumno…</option>
                            <?php foreach ($alumnos as $id => $t): ?><option value="<?= (int) $id ?>"><?= e($t) ?></option><?php endforeach; ?>
                        </select><div class="invalid-feedback">Elegí el alumno.</div></div>
                    <div class="mb-3"><label for="fecha_hora" class="form-label requerido">Fecha y hora</label>
                        <input type="datetime-local" id="fecha_hora" name="fecha_hora" class="form-control" required value="<?= e(date('Y-m-d\TH:i')) ?>">
                        <div class="invalid-feedback">Indicá cuándo se retira.</div></div>
                    <div class="mb-3"><label for="motivo" class="form-label requerido">Motivo</label>
                        <input type="text" id="motivo" name="motivo" class="form-control" required maxlength="255">
                        <div class="invalid-feedback">Escribí el motivo.</div></div>
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-7"><label for="retira_por" class="form-label requerido">Quién retira</label>
                            <input type="text" id="retira_por" name="retira_por" class="form-control" required maxlength="150">
                            <div class="invalid-feedback">Nombre de quien retira.</div></div>
                        <div class="col-12 col-sm-5"><label for="documento_retira" class="form-label requerido">Documento</label>
                            <input type="text" id="documento_retira" name="documento_retira" class="form-control" required maxlength="20" pattern="[0-9]{6,20}" inputmode="numeric">
                            <div class="invalid-feedback">Solo números.</div></div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="autorizado_por_padre" name="autorizado_por_padre" value="1">
                        <label class="form-check-label" for="autorizado_por_padre">La familia avisó el retiro</label>
                    </div>
                    <div class="sgei-form-acciones">
                        <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Registrar</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-7">
        <section class="card" aria-labelledby="tituloHoy">
            <div class="card-header"><i class="bi bi-clock-history" aria-hidden="true"></i><h2 id="tituloHoy">Retiros de hoy</h2>
                <span class="badge text-bg-warning ms-auto"><?= count($retiros) ?></span></div>
            <div class="table-responsive">
                <table class="table table-hover table-sgei tabla-apilable">
                    <caption class="visually-hidden">Retiros del día <?= e(date('d/m/Y', strtotime($hoy))) ?></caption>
                    <thead><tr><th scope="col">Hora</th><th scope="col">Alumno</th><th scope="col">Motivo</th><th scope="col">Retiró</th><th scope="col">Aviso del padre</th></tr></thead>
                    <tbody>
                        <?php foreach ($retiros as $r): ?>
                            <tr>
                                <td data-label="Hora"><?= e($r['hora']) ?></td>
                                <td data-label="Alumno" class="fw-semibold"><?= e($r['alumno']) ?></td>
                                <td data-label="Motivo"><?= e($r['motivo']) ?></td>
                                <td data-label="Retiró"><?= e($r['retira_por']) ?><br><small class="text-body-secondary">DNI <?= e($r['documento_retira']) ?></small></td>
                                <td data-label="Aviso del padre"><span class="badge-estado <?= $r['autorizado_por_padre'] ? 'estado-positivo' : 'estado-atencion' ?>"><?= $r['autorizado_por_padre'] ? 'Sí' : 'No' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
