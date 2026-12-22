<?php
/**
 * =====================================================================
 * SGEI – views/comunicaciones/padres.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * COMUNICACIÓN CON PADRES: bandeja de mensajes (no leídos primero) y
 * "Nuevo mensaje": se elige un alumno de sus cursos y el mensaje va al
 * padre/tutor vinculado (padre_alumno). POST: receptor_id, asunto, mensaje.
 *
 * Tablas usadas: comunicaciones, padre_alumno, personas
 * =====================================================================
 */
$tituloPagina  = 'Comunicación con padres';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/comunicaciones/padres.php';
$yo = 201;

// Alumnos de sus cursos → padre o tutor que recibe (padre_alumno)
$destinatarios = [
    301 => 'Fernández, Ezequiel (2A) → María Fernández (madre)',
    302 => 'Gómez, Valentina (1A) → Roberto Gómez (padre)',
    304 => 'López, Mateo (1A) → Carla Ibáñez (madre)',
    305 => 'Benítez, Lautaro (2A) → Ramón Benítez (padre)',
];

// DATOS DE EJEMPLO
$mensajes = [
    ['emisor_id' => 302, 'receptor_id' => 201, 'otro' => 'Gómez, Roberto (padre de Valentina)',  'asunto' => 'Consulta por el TP',              'mensaje' => '¿Se puede entregar el lunes? Valentina estuvo enferma.', 'leido' => 0, 'created_at' => '2026-09-28 19:10'],
    ['emisor_id' => 201, 'receptor_id' => 301, 'otro' => 'Fernández, María (madre de Ezequiel)',    'asunto' => 'Recuperatorio del parcial 1',     'mensaje' => 'Ezequiel puede rendir el recuperatorio el martes 6/10.', 'leido' => 1, 'created_at' => '2026-09-28 17:20'],
    ['emisor_id' => 305, 'receptor_id' => 201, 'otro' => 'Benítez, Ramón (padre de Lautaro)',    'asunto' => 'Pase a otra escuela',             'mensaje' => 'Le aviso que Lautaro deja la escuela a fin de mes.',   'leido' => 1, 'created_at' => '2026-09-21 08:45'],
    ['emisor_id' => 201, 'receptor_id' => 304, 'otro' => 'Ibáñez, Carla (madre de Mateo)',       'asunto' => 'Llegadas tarde',                  'mensaje' => 'Mateo llegó tarde 2 veces esta semana.',               'leido' => 0, 'created_at' => '2026-09-19 12:00'],
];
usort($mensajes, fn($a, $b) => [$a['receptor_id'] === $yo ? $a['leido'] : 1, $b['created_at']] <=> [$b['receptor_id'] === $yo ? $b['leido'] : 1, $a['created_at']]);
$noLeidos = count(array_filter($mensajes, fn($m) => $m['receptor_id'] === $yo && !$m['leido']));
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Comunicación con padres</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Comunicación con padres</h1>
        <p class="sgei-subtitulo">Mensajes con las familias de tus alumnos.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNuevo"><i class="bi bi-pencil-square" aria-hidden="true"></i> Nuevo mensaje</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Mensaje recibido (demo, no se envió):</strong> "<?= e($recibido['asunto'] ?? '') ?>"</div></div>
<?php endif; ?>

<section class="card" aria-labelledby="tituloBandeja">
    <div class="card-header"><i class="bi bi-inbox" aria-hidden="true"></i><h2 id="tituloBandeja">Bandeja</h2>
        <span class="badge text-bg-warning ms-auto"><?= $noLeidos ?> sin leer</span></div>
    <div class="list-group list-group-flush">
        <?php foreach ($mensajes as $m):
            $recibidoPorMi = $m['receptor_id'] === $yo;
            ?>
            <article class="list-group-item py-3">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                    <div><i class="bi <?= $recibidoPorMi ? 'bi-arrow-down-left' : 'bi-arrow-up-right' ?> text-primary" aria-hidden="true"></i>
                        <strong><?= $recibidoPorMi ? 'De:' : 'Para:' ?></strong> <?= e($m['otro']) ?></div>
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

<div class="modal fade" id="modalNuevo" tabindex="-1" aria-labelledby="tituloNuevo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/comunicaciones/padres.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloNuevo">Nuevo mensaje</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label for="receptor_id" class="form-label requerido">Alumno y familia</label>
                    <select id="receptor_id" name="receptor_id" class="form-select" required>
                        <option value="">Elegí el alumno…</option>
                        <?php foreach ($destinatarios as $id => $t): ?><option value="<?= (int) $id ?>"><?= e($t) ?></option><?php endforeach; ?>
                    </select><div class="invalid-feedback">Elegí a quién le escribís.</div></div>
                <div class="mb-3"><label for="asunto" class="form-label requerido">Asunto</label>
                    <input type="text" id="asunto" name="asunto" class="form-control" required maxlength="200">
                    <div class="invalid-feedback">Escribí un asunto.</div></div>
                <div><label for="mensaje" class="form-label requerido">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" class="form-control" rows="4" required></textarea>
                    <div class="invalid-feedback">Escribí el mensaje.</div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Enviar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
