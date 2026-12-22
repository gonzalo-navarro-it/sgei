<?php
/**
 * =====================================================================
 * SGEI – views/retiros/avisar.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * AVISAR RETIRO: el padre avisa que va a retirar a su hijo antes de
 * hora (quién lo retira, cuándo y por qué). Debajo, los retiros
 * anteriores del hijo elegido.
 * Nota: el rol padre todavía no tiene permiso de retiros en la base
 * (lo resuelve el profesor).
 *
 * Tablas usadas: retiros_alumnos, matriculas
 *
 * Consulta que armará el profesor:
 *   SELECT r.fecha_hora, r.motivo, r.retira_por, r.documento_retira,
 *          r.autorizado_por_padre
 *   FROM retiros_alumnos r
 *   WHERE r.matricula_id = :matricula_del_hijo
 *   ORDER BY r.fecha_hora DESC
 * =====================================================================
 */
$tituloPagina  = 'Avisar retiro';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/retiros/avisar.php';

// Hijos del padre con su matrícula del ciclo activo
$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A', 'matricula_id' => 2],
    102 => ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B', 'matricula_id' => 3],
];
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!isset($hijos[$hijoId])) {
    $hijoId = array_key_first($hijos);
}
$hijo = $hijos[$hijoId];

// DATOS DE EJEMPLO
$retirosPorHijo = [
    101 => [
        ['fecha_hora' => '2026-09-18 10:30', 'motivo' => 'Turno con el dentista',  'retira_por' => 'María Fernández',  'documento_retira' => '00000001', 'autorizado_por_padre' => 1],
        ['fecha_hora' => '2026-08-27 11:45', 'motivo' => 'Malestar estomacal',      'retira_por' => 'Jorge Fernández',  'documento_retira' => '00000025', 'autorizado_por_padre' => 0],
        ['fecha_hora' => '2026-06-12 09:15', 'motivo' => 'Trámite de DNI',          'retira_por' => 'María Fernández',  'documento_retira' => '00000001', 'autorizado_por_padre' => 1],
    ],
    102 => [
        ['fecha_hora' => '2026-09-02 16:00', 'motivo' => 'Control pediátrico',      'retira_por' => 'Elsa Gutiérrez (abuela)', 'documento_retira' => '00000026', 'autorizado_por_padre' => 1],
    ],
];
$retiros = $retirosPorHijo[$hijoId] ?? [];
$ahora = date('Y-m-d\TH:i');

$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avisar retiro</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Avisar retiro</h1>
        <p class="sgei-subtitulo">Avisá a preceptoría quién va a retirar a <?= e($hijo['nombre']) ?> antes de hora.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Aviso recibido (demo, no se guardó):</strong> retira <?= e($recibido['retira_por'] ?? '') ?>.</div>
    </div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir hijo">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/retiros/avisar.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Avisar el retiro de:</label>
                <select id="hijo" name="hijo" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($hijos as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= $h['id'] === $hijoId ? 'selected' : '' ?>><?= e($h['apellido'] . ', ' . $h['nombre']) ?> (<?= e($h['division']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Elegir</button></div></noscript>
        </form>
    </div>
</section>

<section class="card mb-4" aria-labelledby="tituloAviso">
    <div class="card-header">
        <i class="bi bi-door-open" aria-hidden="true"></i>
        <h2 id="tituloAviso">Nuevo aviso de retiro</h2>
    </div>
    <div class="card-body">
        <form method="post" action="<?= e(sgei_url('views/retiros/avisar.php?hijo=' . $hijoId)) ?>" class="needs-validation" novalidate>
            <input type="hidden" name="matricula_id" value="<?= (int) $hijo['matricula_id'] ?>">
            <input type="hidden" name="autorizado_por_padre" value="1">
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="fecha_hora" class="form-label requerido">Día y hora del retiro</label>
                    <input type="datetime-local" id="fecha_hora" name="fecha_hora" class="form-control" required min="<?= e($ahora) ?>">
                    <div class="invalid-feedback">Elegí un día y hora desde ahora en adelante.</div>
                </div>
                <div class="col-12 col-md-6 col-lg-8">
                    <label for="motivo" class="form-label requerido">Motivo</label>
                    <input type="text" id="motivo" name="motivo" class="form-control" required maxlength="255" placeholder="Ej: turno médico">
                    <div class="invalid-feedback">Contanos el motivo del retiro.</div>
                </div>
                <div class="col-12 col-md-7">
                    <label for="retira_por" class="form-label requerido">Quién lo retira</label>
                    <input type="text" id="retira_por" name="retira_por" class="form-control" required maxlength="150" placeholder="Nombre y apellido">
                    <div class="invalid-feedback">Ingresá el nombre de quien retira.</div>
                </div>
                <div class="col-12 col-md-5">
                    <label for="documento_retira" class="form-label requerido">Documento de quien retira</label>
                    <input type="text" id="documento_retira" name="documento_retira" class="form-control" required
                           maxlength="20" pattern="[0-9]{6,20}" inputmode="numeric" placeholder="Solo números">
                    <div class="invalid-feedback">Solo números, sin puntos.</div>
                </div>
            </div>
            <div class="alert alert-info mt-3 mb-0" role="note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <div>La persona que retira debe presentar su DNI en preceptoría.</div>
            </div>
            <div class="sgei-form-acciones">
                <a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Enviar aviso</button>
            </div>
        </form>
    </div>
</section>

<section class="card" aria-labelledby="tituloAnteriores">
    <div class="card-header">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
        <h2 id="tituloAnteriores">Retiros anteriores</h2>
        <span class="badge text-bg-warning ms-auto"><?= count($retiros) ?></span>
    </div>
    <?php if (!$retiros): ?>
        <div class="card-body text-body-secondary">No hay retiros anteriores de <?= e($hijo['nombre']) ?>.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover table-sgei tabla-apilable">
                <caption class="visually-hidden">Retiros anteriores</caption>
                <thead>
                    <tr><th scope="col">Fecha y hora</th><th scope="col">Motivo</th><th scope="col">Quién retiró</th><th scope="col">Documento</th><th scope="col">Aviso previo</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($retiros as $r): ?>
                        <tr>
                            <td data-label="Fecha y hora"><?= e(date('d/m/Y H:i', strtotime($r['fecha_hora']))) ?></td>
                            <td data-label="Motivo"><?= e($r['motivo']) ?></td>
                            <td data-label="Quién retiró"><?= e($r['retira_por']) ?></td>
                            <td data-label="Documento"><?= e($r['documento_retira']) ?></td>
                            <td data-label="Aviso previo">
                                <span class="badge-estado <?= $r['autorizado_por_padre'] ? 'estado-positivo' : 'estado-neutro' ?>"><?= $r['autorizado_por_padre'] ? 'Sí' : 'No' ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
