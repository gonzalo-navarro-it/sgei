<?php
/**
 * =====================================================================
 * SGEI – views/agenda/actividades.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * AGENDA DE ACTIVIDADES: tareas del equipo de conducción ordenadas por
 * fecha límite, con filtros por estado y prioridad y un modal para
 * crear una tarea nueva.
 *
 * Tablas usadas: tareas_pendientes, personas
 *
 * Consulta que armará el profesor:
 *   SELECT t.id, t.titulo, t.descripcion, t.prioridad, t.estado,
 *          t.fecha_limite, p.apellido AS asignado_apellido,
 *          p.nombre AS asignado_nombre
 *   FROM tareas_pendientes t
 *   LEFT JOIN personas p ON p.id = t.asignado_a
 *   ORDER BY t.fecha_limite
 * =====================================================================
 */
$tituloPagina  = 'Agenda de actividades';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/agenda/actividades.php';

// ENUM de la base
$tonoEstado    = ['Pendiente' => 'estado-atencion', 'En curso' => 'estado-info', 'Completada' => 'estado-positivo', 'Cancelada' => 'estado-neutro'];
$tonoPrioridad = ['Alta' => 'estado-negativo', 'Media' => 'estado-atencion', 'Baja' => 'estado-neutro'];
$personas = [1 => 'Arrieta, Horacio', 2 => 'Castro, Silvia', 3 => 'Medina, Pablo', 4 => 'Ruiz, Marcela'];

// DATOS DE EJEMPLO
$registros = [
    ['titulo' => 'Revisar planificaciones del 4° bimestre', 'descripcion' => 'Controlar que estén todas cargadas.', 'asignado' => 'Arrieta, Horacio', 'prioridad' => 'Alta',  'estado' => 'En curso',   'fecha_limite' => '2026-10-02 18:00'],
    ['titulo' => 'Organizar acto del Día de la Diversidad',  'descripcion' => 'Coordinar con docentes de Historia.', 'asignado' => 'Ruiz, Marcela',  'prioridad' => 'Media', 'estado' => 'Pendiente',  'fecha_limite' => '2026-10-09 12:00'],
    ['titulo' => 'Presentar matrícula a inspección',        'descripcion' => 'Enviar planilla de inscriptos.',      'asignado' => 'Castro, Silvia', 'prioridad' => 'Alta',  'estado' => 'Pendiente',  'fecha_limite' => '2026-10-05 10:00'],
    ['titulo' => 'Actualizar cartelera de avisos',          'descripcion' => '',                                    'asignado' => 'Medina, Pablo',  'prioridad' => 'Baja',  'estado' => 'Completada', 'fecha_limite' => '2026-09-25 12:00'],
    ['titulo' => 'Compra de materiales de laboratorio',     'descripcion' => 'Se posterga al año próximo.',         'asignado' => 'Arrieta, Horacio', 'prioridad' => 'Media', 'estado' => 'Cancelada',  'fecha_limite' => '2026-09-30 12:00'],
    ['titulo' => 'Reunión con cooperadora',                 'descripcion' => 'Definir fondos para el viaje.',       'asignado' => 'Arrieta, Horacio', 'prioridad' => 'Media', 'estado' => 'Pendiente',  'fecha_limite' => '2026-10-14 19:00'],
];
usort($registros, fn($a, $b) => strcmp($a['fecha_limite'], $b['fecha_limite']));
$porEstado = array_fill_keys(array_keys($tonoEstado), 0);
foreach ($registros as $r) {
    $porEstado[$r['estado']]++;
}
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Agenda de actividades</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Agenda de actividades</h1>
        <p class="sgei-subtitulo">Tareas del equipo ordenadas por fecha límite.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNueva"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva tarea</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Tarea recibida (demo, no se guardó):</strong> <?= e($recibido['titulo'] ?? '') ?></div></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php $icono = ['Pendiente' => 'bi-hourglass', 'En curso' => 'bi-play-circle', 'Completada' => 'bi-check2-circle', 'Cancelada' => 'bi-x-circle'];
    foreach ($porEstado as $estado => $cantidad): ?>
        <div class="col-6 col-xl-3">
            <div class="sgei-dato <?= $estado === 'Pendiente' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($icono[$estado]) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $cantidad ?></span><span class="sgei-dato__texto"><?= e($estado) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-calendar3" aria-hidden="true"></i>
        <h2 id="tituloTabla">Tareas</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaTareas"><?= count($registros) ?></span></span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-md-6"><label for="buscar" class="visually-hidden">Buscar</label>
                <input type="search" id="buscar" class="form-control" placeholder="Buscar tarea o responsable…" data-filtro-tabla="#tablaTareas"></div>
            <div class="col-6 col-md-3"><label for="filtroEstado" class="visually-hidden">Estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaTareas" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $es): ?><option value="<?= e($es) ?>"><?= e($es) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-6 col-md-3"><label for="filtroPrioridad" class="visually-hidden">Prioridad</label>
                <select id="filtroPrioridad" class="form-select" data-filtro-tabla="#tablaTareas" data-filtro-campo="prioridad">
                    <option value="">Todas las prioridades</option>
                    <?php foreach (array_keys($tonoPrioridad) as $p): ?><option value="<?= e($p) ?>"><?= e($p) ?></option><?php endforeach; ?>
                </select></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaTareas">
            <caption class="visually-hidden">Tareas del equipo</caption>
            <thead><tr><th scope="col">Fecha límite</th><th scope="col">Tarea</th><th scope="col">Responsable</th><th scope="col">Prioridad</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $f): ?>
                    <tr data-estado="<?= e($f['estado']) ?>" data-prioridad="<?= e($f['prioridad']) ?>">
                        <td data-label="Fecha límite"><?= e(date('d/m/Y H:i', strtotime($f['fecha_limite']))) ?></td>
                        <td data-label="Tarea" class="fw-semibold"><?= e($f['titulo']) ?><?php if ($f['descripcion'] !== ''): ?><br><small class="text-body-secondary fw-normal"><?= e($f['descripcion']) ?></small><?php endif; ?></td>
                        <td data-label="Responsable"><?= e($f['asignado']) ?></td>
                        <td data-label="Prioridad"><span class="badge-estado <?= e($tonoPrioridad[$f['prioridad']]) ?>"><?= e($f['prioridad']) ?></span></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$f['estado']]) ?>"><?= e($f['estado']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="5"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay tareas con esos filtros.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalNueva" tabindex="-1" aria-labelledby="tituloNueva" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/agenda/actividades.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloNueva">Nueva tarea</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label for="titulo" class="form-label requerido">Título</label>
                    <input type="text" id="titulo" name="titulo" class="form-control" required maxlength="200">
                    <div class="invalid-feedback">Escribí la tarea.</div></div>
                <div class="mb-3"><label for="descripcion" class="form-label">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="2"></textarea></div>
                <div class="row g-3">
                    <div class="col-12 col-sm-6"><label for="asignado_a" class="form-label">Responsable</label>
                        <select id="asignado_a" name="asignado_a" class="form-select">
                            <option value="">Sin asignar</option>
                            <?php foreach ($personas as $id => $n): ?><option value="<?= (int) $id ?>"><?= e($n) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12 col-sm-6"><label for="prioridad" class="form-label">Prioridad</label>
                        <select id="prioridad" name="prioridad" class="form-select">
                            <?php foreach (array_keys($tonoPrioridad) as $p): ?><option value="<?= e($p) ?>" <?= $p === 'Media' ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-12"><label for="fecha_limite" class="form-label">Fecha límite</label>
                        <input type="datetime-local" id="fecha_limite" name="fecha_limite" class="form-control" min="<?= e(date('Y-m-d\TH:i')) ?>"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Crear tarea</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
