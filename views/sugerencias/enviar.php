<?php
/**
 * =====================================================================
 * SGEI – views/sugerencias/enviar.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * SUGERENCIAS Y RECLAMOS: formulario para enviar una sugerencia,
 * reclamo o petición, y debajo "Mis envíos" con estado y respuesta.
 *
 * Tablas usadas: sugerencias
 *
 * Consulta que armará el profesor:
 *   SELECT id, tipo, asunto, descripcion, estado, respuesta, created_at
 *   FROM sugerencias WHERE autor_id = :yo ORDER BY created_at DESC
 * =====================================================================
 */
$tituloPagina  = 'Sugerencias y reclamos';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/sugerencias/enviar.php';

// ENUM de la base
$tipos = ['Sugerencia', 'Reclamo', 'Petición'];
$tonoEstado = ['Nueva' => 'estado-atencion', 'En proceso' => 'estado-info', 'Resuelta' => 'estado-positivo', 'Descartada' => 'estado-neutro'];

// DATOS DE EJEMPLO
$envios = [
    ['tipo' => 'Reclamo',    'asunto' => 'Bebedero del segundo piso roto', 'descripcion' => 'Hace dos semanas que no anda.', 'estado' => 'En proceso', 'respuesta' => 'Ya pedimos el repuesto. Gracias por avisar.', 'created_at' => '2026-09-22 10:15'],
    ['tipo' => 'Sugerencia', 'asunto' => 'Torneo de ajedrez en recreos',   'descripcion' => 'Podríamos armar un torneo.',     'estado' => 'Resuelta',   'respuesta' => '¡Buena idea! Empieza en octubre.',         'created_at' => '2026-09-01 12:40'],
    ['tipo' => 'Petición',   'asunto' => 'Más horarios de biblioteca',      'descripcion' => 'Abrir también a la tarde.',      'estado' => 'Nueva',      'respuesta' => null,                                       'created_at' => '2026-09-27 09:05'],
    ['tipo' => 'Sugerencia', 'asunto' => 'Cambiar el uniforme',            'descripcion' => 'Usar buzo en invierno.',          'estado' => 'Descartada', 'respuesta' => 'El uniforme lo define el reglamento.',     'created_at' => '2026-08-12 11:00'],
];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/estudiante.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sugerencias y reclamos</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Sugerencias y reclamos</h1>
        <p class="sgei-subtitulo">Contale a la escuela qué mejorar. Te respondemos por acá.</p>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Envío recibido (demo, no se guardó):</strong> <?= e($recibido['asunto'] ?? '') ?></div></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-12 col-xl-5">
        <section class="card" aria-labelledby="tituloForm">
            <div class="card-header"><i class="bi bi-send" aria-hidden="true"></i><h2 id="tituloForm">Nuevo envío</h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(sgei_url('views/sugerencias/enviar.php')) ?>" class="needs-validation" novalidate>
                    <fieldset class="mb-3">
                        <legend class="form-label requerido">Tipo</legend>
                        <?php foreach ($tipos as $i => $t): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="tipo" id="tipo<?= $i ?>" value="<?= e($t) ?>" required <?= $i === 0 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="tipo<?= $i ?>"><?= e($t) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <div class="mb-3">
                        <label for="asunto" class="form-label requerido">Asunto</label>
                        <input type="text" id="asunto" name="asunto" class="form-control" required maxlength="200">
                        <div class="invalid-feedback">Escribí un asunto.</div>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label requerido">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required></textarea>
                        <div class="invalid-feedback">Contanos un poco más.</div>
                    </div>
                    <div class="sgei-form-acciones">
                        <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Enviar</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div class="col-12 col-xl-7">
        <h2 class="sgei-subseccion">Mis envíos</h2>
        <?php foreach ($envios as $s): ?>
            <article class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                        <strong><?= e($s['asunto']) ?></strong>
                        <span class="badge-estado <?= e($tonoEstado[$s['estado']]) ?>"><?= e($s['estado']) ?></span>
                    </div>
                    <small class="text-body-secondary"><?= e($s['tipo']) ?> · <?= e(date('d/m/Y', strtotime($s['created_at']))) ?></small>
                    <p class="mt-2 mb-2"><?= e($s['descripcion']) ?></p>
                    <?php if ($s['respuesta'] !== null): ?>
                        <div class="alert alert-info mb-0 py-2" role="note"><i class="bi bi-reply" aria-hidden="true"></i><div><strong>Respuesta:</strong> <?= e($s['respuesta']) ?></div></div>
                    <?php else: ?>
                        <small class="text-body-secondary"><i class="bi bi-hourglass" aria-hidden="true"></i> Todavía sin respuesta.</small>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
