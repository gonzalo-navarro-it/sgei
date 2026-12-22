<?php
/**
 * =====================================================================
 * SGEI – views/mesas/inscripcion.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * MESAS DE FINAL: materias pendientes o regulares del alumno con sus
 * mesas disponibles. Si la correlativa no está aprobada, la mesa queda
 * bloqueada con el motivo. Debajo, sus inscripciones.
 * "Inscribirme" confirma con un modal y envía por POST mesa_id.
 * Nota: el estudiante no tiene permiso de mesas en la base (lo resuelve
 * el profesor).
 *
 * Tablas usadas: mesas_examen_final, inscripcion_mesas, materias,
 *                materia_alumno
 * =====================================================================
 */
$tituloPagina  = 'Mesas de final';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/mesas/inscripcion.php';

$tonoInscripcion = ['Inscripto' => 'estado-info', 'Presente' => 'estado-atencion', 'Ausente' => 'estado-neutro', 'Aprobado' => 'estado-positivo', 'Desaprobado' => 'estado-negativo'];

// DATOS DE EJEMPLO: mesas de materias pendientes/regulares
$mesas = [
    ['id' => 31, 'materia' => 'Matemática (1°)', 'estado_materia' => 'pendiente', 'fecha' => '2026-12-02', 'hora' => '08:30', 'aula' => 'Aula 12', 'modalidad' => 'Presencial', 'bloqueada' => null],
    ['id' => 32, 'materia' => 'Lengua',          'estado_materia' => 'regular',   'fecha' => '2026-12-04', 'hora' => '08:30', 'aula' => 'Aula 5',  'modalidad' => 'Presencial', 'bloqueada' => null],
    ['id' => 35, 'materia' => 'Matemática',      'estado_materia' => 'regular',   'fecha' => '2026-12-09', 'hora' => '10:00', 'aula' => 'Aula 5',  'modalidad' => 'Presencial', 'bloqueada' => 'Tenés que aprobar antes Matemática (1°), que es correlativa.'],
    ['id' => 36, 'materia' => 'Ed. Tecnológica', 'estado_materia' => 'libre',     'fecha' => '2026-12-11', 'hora' => '14:00', 'aula' => 'Virtual', 'modalidad' => 'Virtual',    'bloqueada' => null],
];
$inscripciones = [
    ['materia' => 'Biología (1°)',   'fecha' => '2026-07-28', 'estado' => 'Aprobado',    'nota' => 7.00],
    ['materia' => 'Matemática (1°)', 'fecha' => '2026-07-30', 'estado' => 'Desaprobado', 'nota' => 4.00],
    ['materia' => 'Geografía (1°)',  'fecha' => '2026-02-20', 'estado' => 'Ausente',     'nota' => null],
    ['materia' => 'Lengua',          'fecha' => '2026-12-04', 'estado' => 'Inscripto',   'nota' => null],
];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/estudiante.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mesas de final</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Mesas de final</h1>
        <p class="sgei-subtitulo">Turno diciembre 2026. Inscribite en las mesas de tus materias pendientes o regulares.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Inscripción recibida (demo, no se guardó):</strong> mesa N° <?= e($recibido['mesa_id'] ?? '') ?>.</div></div>
<?php endif; ?>

<h2 class="sgei-subseccion">Mesas disponibles</h2>
<div class="row g-3 mb-4">
    <?php foreach ($mesas as $m): ?>
        <div class="col-12 col-md-6 col-xl-3">
            <article class="card h-100">
                <div class="card-header card-header-claro">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <h3><?= e($m['materia']) ?></h3>
                </div>
                <div class="card-body">
                    <p class="mb-2"><span class="badge-estado <?= $m['estado_materia'] === 'libre' ? 'estado-negativo' : ($m['estado_materia'] === 'regular' ? 'estado-positivo' : 'estado-atencion') ?>"><?= e(ucfirst($m['estado_materia'])) ?></span></p>
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-calendar-event me-1" aria-hidden="true"></i> <?= e(date('d/m/Y', strtotime($m['fecha']))) ?> · <?= e($m['hora']) ?> h</li>
                        <li><i class="bi bi-geo-alt me-1" aria-hidden="true"></i> <?= e($m['aula']) ?> · <?= e($m['modalidad']) ?></li>
                    </ul>
                    <?php if ($m['bloqueada'] !== null): ?>
                        <p class="small mt-2 mb-0"><i class="bi bi-lock" aria-hidden="true"></i> <?= e($m['bloqueada']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <?php if ($m['bloqueada'] !== null): ?>
                        <button type="button" class="btn btn-outline-secondary w-100" disabled><i class="bi bi-lock" aria-hidden="true"></i> Bloqueada</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-primary w-100 btn-inscribir" data-bs-toggle="modal" data-bs-target="#modalInscribir"
                                data-mesa="<?= (int) $m['id'] ?>" data-materia="<?= e($m['materia']) ?>" data-fecha="<?= e(date('d/m/Y', strtotime($m['fecha']))) ?>">
                            <i class="bi bi-check-lg" aria-hidden="true"></i> Inscribirme
                        </button>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloInscripciones">
    <div class="card-header">
        <i class="bi bi-list-check" aria-hidden="true"></i>
        <h2 id="tituloInscripciones">Mis inscripciones</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Mis inscripciones a mesas</caption>
            <thead><tr><th scope="col">Materia</th><th scope="col">Fecha</th><th scope="col">Estado</th><th scope="col">Nota</th></tr></thead>
            <tbody>
                <?php foreach ($inscripciones as $i): ?>
                    <tr>
                        <td data-label="Materia" class="fw-semibold"><?= e($i['materia']) ?></td>
                        <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($i['fecha']))) ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoInscripcion[$i['estado']]) ?>"><?= e($i['estado']) ?></span></td>
                        <td data-label="Nota"><?= $i['nota'] === null ? '<span class="text-body-secondary">—</span>' : e(number_format($i['nota'], 2, ',', '.')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalInscribir" tabindex="-1" aria-labelledby="tituloInscribir" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="<?= e(sgei_url('views/mesas/inscripcion.php')) ?>">
            <div class="modal-header"><h2 class="modal-title h5" id="tituloInscribir">Confirmar inscripción</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <input type="hidden" name="mesa_id" id="mesaId">
                <p id="mesaTexto" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-inscribir').forEach((b) => b.addEventListener('click', () => {
    document.getElementById('mesaId').value = b.dataset.mesa;
    document.getElementById('mesaTexto').textContent = '¿Te inscribís en la mesa de ' + b.dataset.materia + ' del ' + b.dataset.fecha + '?';
}));
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
