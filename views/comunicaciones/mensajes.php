<?php
/**
 * =====================================================================
 * SGEI – views/comunicaciones/mensajes.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * MENSAJES CON DOCENTES: bandeja de mensajes recibidos y enviados del
 * padre, con los no leídos primero. "Nuevo mensaje" abre un modal para
 * escribirle a un docente de las materias del hijo elegido.
 * POST: receptor_id, asunto, mensaje.
 *
 * Tablas usadas: comunicaciones, docente_materia_division, materias, personas
 *
 * Consulta que armará el profesor:
 *   SELECT c.id, c.asunto, c.mensaje, c.leido, c.created_at,
 *          c.emisor_id, c.receptor_id,
 *          e.apellido AS emisor_apellido, e.nombre AS emisor_nombre,
 *          r.apellido AS receptor_apellido, r.nombre AS receptor_nombre
 *   FROM comunicaciones c
 *   JOIN personas e ON e.id = c.emisor_id
 *   JOIN personas r ON r.id = c.receptor_id
 *   WHERE :yo IN (c.emisor_id, c.receptor_id)
 *   ORDER BY c.leido, c.created_at DESC
 * =====================================================================
 */
$tituloPagina  = 'Mensajes con docentes';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/comunicaciones/mensajes.php';
$yo = 301;   // persona_id del padre logueado (sale de la sesión)

$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A'],
    102 => ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B'],
];
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!isset($hijos[$hijoId])) {
    $hijoId = array_key_first($hijos);
}
$hijo = $hijos[$hijoId];

// Docentes de las materias del hijo: "Materia – Docente" (docente_materia_division)
$docentesPorHijo = [
    101 => [201 => 'Matemática – Laura Giménez', 202 => 'Lengua – Pablo Serrano', 203 => 'Historia – Ana Roldán'],
    102 => [201 => 'Matemática – Laura Giménez', 202 => 'Lengua – Pablo Serrano'],
];
$docentes = $docentesPorHijo[$hijoId] ?? [];

// DATOS DE EJEMPLO
$mensajes = [
    ['id' => 58, 'emisor_id' => 201, 'receptor_id' => 301, 'emisor' => 'Giménez, Laura',  'receptor' => 'Fernández, María', 'asunto' => 'Recuperatorio del parcial 1',   'mensaje' => 'Buenas tardes. Le informo que Ezequiel puede rendir el recuperatorio el martes 6/10.', 'leido' => 0, 'created_at' => '2026-09-28 17:20'],
    ['id' => 55, 'emisor_id' => 202, 'receptor_id' => 301, 'emisor' => 'Serrano, Pablo',  'receptor' => 'Fernández, María', 'asunto' => 'Lectura para el viernes',       'mensaje' => 'Recuerden traer el libro "El Principito" leído hasta el capítulo 10.',             'leido' => 0, 'created_at' => '2026-09-27 12:05'],
    ['id' => 51, 'emisor_id' => 301, 'receptor_id' => 203, 'emisor' => 'Fernández, María','receptor' => 'Roldán, Ana',      'asunto' => 'Consulta por el trabajo práctico','mensaje' => 'Hola profe, ¿el TP se entrega impreso o por mail? Gracias.',                       'leido' => 1, 'created_at' => '2026-09-24 20:40'],
    ['id' => 49, 'emisor_id' => 203, 'receptor_id' => 301, 'emisor' => 'Roldán, Ana',     'receptor' => 'Fernández, María', 'asunto' => 'RE: Consulta por el trabajo práctico','mensaje' => 'Puede ser de las dos formas. ¡Saludos!',                                     'leido' => 1, 'created_at' => '2026-09-25 08:10'],
    ['id' => 44, 'emisor_id' => 201, 'receptor_id' => 301, 'emisor' => 'Giménez, Laura',  'receptor' => 'Fernández, María', 'asunto' => 'Felicitaciones',                'mensaje' => 'Sofía hizo un muy buen trabajo en la feria de ciencias.',                        'leido' => 1, 'created_at' => '2026-09-15 15:30'],
];
// No leídos primero, después por fecha
usort($mensajes, fn($a, $b) => [$a['leido'], $b['created_at']] <=> [$b['leido'], $a['created_at']]);
$noLeidos = count(array_filter($mensajes, fn($m) => !$m['leido'] && $m['receptor_id'] === $yo));

$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mensajes con docentes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Mensajes con docentes</h1>
        <p class="sgei-subtitulo">Comunicación directa con los docentes de tus hijos.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNuevo">
            <i class="bi bi-pencil-square" aria-hidden="true"></i> Nuevo mensaje
        </button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Mensaje recibido (demo, no se envió):</strong> "<?= e($recibido['asunto'] ?? '') ?>"</div>
    </div>
<?php endif; ?>

<section class="card mb-4" aria-label="Elegir hijo">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/comunicaciones/mensajes.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Docentes de:</label>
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

<section class="card" aria-labelledby="tituloBandeja">
    <div class="card-header">
        <i class="bi bi-inbox" aria-hidden="true"></i>
        <h2 id="tituloBandeja">Bandeja</h2>
        <span class="badge text-bg-warning ms-auto"><?= $noLeidos ?> sin leer</span>
    </div>
    <div class="list-group list-group-flush">
        <?php foreach ($mensajes as $m):
            $recibidoPorMi = $m['receptor_id'] === $yo;
            ?>
            <article class="list-group-item py-3">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                    <div>
                        <?php if ($recibidoPorMi): ?>
                            <i class="bi bi-arrow-down-left text-primary" aria-hidden="true"></i> <strong>De:</strong> <?= e($m['emisor']) ?>
                        <?php else: ?>
                            <i class="bi bi-arrow-up-right text-primary" aria-hidden="true"></i> <strong>Para:</strong> <?= e($m['receptor']) ?>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-body-secondary"><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></small>
                        <?php if ($recibidoPorMi): ?>
                            <span class="badge-estado <?= $m['leido'] ? 'estado-neutro' : 'estado-atencion' ?>"><?= $m['leido'] ? 'Leído' : 'No leído' ?></span>
                        <?php else: ?>
                            <span class="badge-estado estado-info">Enviado</span>
                        <?php endif; ?>
                    </div>
                </div>
                <h3 class="h6 mb-1"><?= e($m['asunto']) ?></h3>
                <p class="mb-0 small"><?= e($m['mensaje']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ MODAL: NUEVO MENSAJE ============ -->
<div class="modal fade" id="modalNuevo" tabindex="-1" aria-labelledby="tituloModalNuevo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/comunicaciones/mensajes.php?hijo=' . $hijoId)) ?>" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModalNuevo">Nuevo mensaje</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="receptor_id" class="form-label requerido">Docente</label>
                    <select id="receptor_id" name="receptor_id" class="form-select" required>
                        <option value="">Elegí materia y docente…</option>
                        <?php foreach ($docentes as $did => $texto): ?>
                            <option value="<?= (int) $did ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí a quién le escribís.</div>
                </div>
                <div class="mb-3">
                    <label for="asunto" class="form-label requerido">Asunto</label>
                    <input type="text" id="asunto" name="asunto" class="form-control" required maxlength="200">
                    <div class="invalid-feedback">Escribí un asunto.</div>
                </div>
                <div>
                    <label for="mensaje" class="form-label requerido">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" class="form-control" rows="4" required></textarea>
                    <div class="invalid-feedback">Escribí el mensaje.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Enviar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
