<?php
/**
 * =====================================================================
 * SGEI – views/reuniones/gestion.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * REUNIONES CON FAMILIAS: convocatorias con la cantidad de familias que
 * confirmaron sobre las invitadas. "Nueva reunión" abre un modal.
 * (Los padres confirman desde views/reuniones/confirmar.php.)
 *
 * Tablas usadas: reuniones_familiares, asistencia_reunion, divisiones
 *
 * Consulta que armará el profesor:
 *   SELECT r.id, r.titulo, r.fecha, r.modalidad, r.lugar, r.descripcion,
 *          d.codigo AS division,
 *          COUNT(a.padre_persona_id) AS invitados,
 *          SUM(a.confirmo) AS confirmados, SUM(a.asistio) AS asistieron
 *   FROM reuniones_familiares r
 *   LEFT JOIN divisiones d ON d.id = r.division_id
 *   LEFT JOIN asistencia_reunion a ON a.reunion_id = r.id
 *   GROUP BY r.id ORDER BY r.fecha DESC
 * =====================================================================
 */
$tituloPagina  = 'Reuniones con familias';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/reuniones/gestion.php';

$modalidades = ['Presencial', 'Virtual'];   // ENUM reuniones_familiares.modalidad
$divisiones  = [1 => '1A', 2 => '1B', 3 => '2A', 4 => '2B', 5 => '3A'];

// DATOS DE EJEMPLO (division null = reunión general)
$registros = [
    ['id' => 8, 'titulo' => 'Entrega de informes del 3er bimestre', 'division' => '2A', 'fecha' => '2026-10-09 18:00', 'modalidad' => 'Presencial', 'lugar' => 'Aula 5',            'invitados' => 31, 'confirmados' => 18, 'asistieron' => 0],
    ['id' => 7, 'titulo' => 'Viaje de estudios: información',       'division' => '3A', 'fecha' => '2026-10-02 19:00', 'modalidad' => 'Virtual',    'lugar' => 'Enlace por mail',   'invitados' => 27, 'confirmados' => 22, 'asistieron' => 0],
    ['id' => 6, 'titulo' => 'Reunión general de familias',          'division' => null, 'fecha' => '2026-09-12 10:00', 'modalidad' => 'Presencial', 'lugar' => 'Salón de actos',    'invitados' => 150,'confirmados' => 96, 'asistieron' => 88],
    ['id' => 5, 'titulo' => 'Convivencia en el aula',               'division' => '1B', 'fecha' => '2026-08-28 18:30', 'modalidad' => 'Presencial', 'lugar' => 'Aula 12',           'invitados' => 26, 'confirmados' => 15, 'asistieron' => 13],
];
$ahora = date('Y-m-d H:i');
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reuniones con familias</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Reuniones con familias</h1>
        <p class="sgei-subtitulo">Convocatorias por división o generales, con las confirmaciones de las familias.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNueva"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva reunión</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Reunión recibida (demo, no se guardó):</strong> <?= e($recibido['titulo'] ?? '') ?></div></div>
<?php endif; ?>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-calendar-event" aria-hidden="true"></i>
        <h2 id="tituloTabla">Reuniones</h2>
        <span class="badge text-bg-warning ms-auto"><?= count($registros) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Reuniones con familias</caption>
            <thead><tr><th scope="col">Fecha</th><th scope="col">Reunión</th><th scope="col">División</th><th scope="col">Modalidad</th><th scope="col">Confirmados / invitados</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $f):
                    $proxima = $f['fecha'] >= $ahora;
                    $pct = (int) round($f['confirmados'] * 100 / max(1, $f['invitados']));
                    ?>
                    <tr>
                        <td data-label="Fecha"><?= e(date('d/m/Y H:i', strtotime($f['fecha']))) ?></td>
                        <td data-label="Reunión" class="fw-semibold"><?= e($f['titulo']) ?><br><small class="text-body-secondary fw-normal"><?= e($f['lugar']) ?></small></td>
                        <td data-label="División"><?= $f['division'] === null ? 'Toda la escuela' : e($f['division']) ?></td>
                        <td data-label="Modalidad"><?= e($f['modalidad']) ?></td>
                        <td data-label="Confirmados / invitados">
                            <?= (int) $f['confirmados'] ?> / <?= (int) $f['invitados'] ?> (<?= $pct ?> %)
                            <?php if (!$proxima): ?><br><small class="text-body-secondary">Asistieron: <?= (int) $f['asistieron'] ?></small><?php endif; ?>
                        </td>
                        <td data-label="Estado"><span class="badge-estado <?= $proxima ? 'estado-info' : 'estado-neutro' ?>"><?= $proxima ? 'Próxima' : 'Realizada' ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalNueva" tabindex="-1" aria-labelledby="tituloNueva" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/reuniones/gestion.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloNueva">Nueva reunión</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12"><label for="titulo" class="form-label requerido">Título</label>
                        <input type="text" id="titulo" name="titulo" class="form-control" required maxlength="150">
                        <div class="invalid-feedback">Escribí un título.</div></div>
                    <div class="col-12 col-sm-6"><label for="division_id" class="form-label">División</label>
                        <select id="division_id" name="division_id" class="form-select">
                            <option value="">Toda la escuela</option>
                            <?php foreach ($divisiones as $id => $cod): ?><option value="<?= (int) $id ?>"><?= e($cod) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12 col-sm-6"><label for="fecha" class="form-label requerido">Día y hora</label>
                        <input type="datetime-local" id="fecha" name="fecha" class="form-control" required min="<?= e(date('Y-m-d\TH:i')) ?>">
                        <div class="invalid-feedback">Elegí una fecha futura.</div></div>
                    <div class="col-12 col-sm-6"><label for="modalidad" class="form-label requerido">Modalidad</label>
                        <select id="modalidad" name="modalidad" class="form-select" required>
                            <?php foreach ($modalidades as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12 col-sm-6"><label for="lugar" class="form-label">Lugar o enlace</label>
                        <input type="text" id="lugar" name="lugar" class="form-control" maxlength="100"></div>
                    <div class="col-12"><label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="form-control" rows="3"></textarea></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Convocar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
