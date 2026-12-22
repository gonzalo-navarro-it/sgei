<?php
/**
 * =====================================================================
 * SGEI – views/salidas/control.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * CONTROL DE SALIDAS: se elige una salida y se ve la lista de alumnos
 * de la división con su autorización: Autorizó / No autorizó / Sin
 * respuesta. Filtro por estado e impresión de la lista.
 *
 * Tablas usadas: salidas_educativas, autorizaciones_salida, personas
 * =====================================================================
 */
$tituloPagina  = 'Control de salidas';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/salidas/control.php';

$tono = ['Autorizó' => 'estado-positivo', 'Sin respuesta' => 'estado-atencion', 'No autorizó' => 'estado-negativo'];

// Salidas de sus divisiones
$salidas = [
    13 => ['id' => 13, 'titulo' => 'Recorrido por la Feria del Libro', 'division' => '1B', 'fecha' => '2026-10-15', 'hora_salida' => '13:30', 'hora_regreso' => '17:30', 'lugar' => 'Predio Ferial',    'estado' => 'Programada'],
    15 => ['id' => 15, 'titulo' => 'Visita al Planetario',             'division' => '1A', 'fecha' => '2026-10-20', 'hora_salida' => '09:00', 'hora_regreso' => '12:00', 'lugar' => 'Planetario',       'estado' => 'Programada'],
];
$salidaId = (int) ($_GET['salida'] ?? 0);
if (!isset($salidas[$salidaId])) {
    $salidaId = array_key_first($salidas);
}
$salida = $salidas[$salidaId];

// DATOS DE EJEMPLO: autorizaciones por alumno (null = sin respuesta)
$alumnosPor = [
    13 => [
        ['apellido' => 'Fernández', 'nombre' => 'Sofía',   'adulto' => 'María Fernández',  'autoriza' => null, 'observacion' => ''],
        ['apellido' => 'Sosa',      'nombre' => 'Martina', 'adulto' => 'Claudia Sosa',     'autoriza' => 1,    'observacion' => 'La retira la abuela.'],
        ['apellido' => 'Peralta',   'nombre' => 'Camila',  'adulto' => 'Jorge Peralta',    'autoriza' => 1,    'observacion' => ''],
        ['apellido' => 'Suárez',    'nombre' => 'Ignacio', 'adulto' => 'Laura Suárez',     'autoriza' => 0,    'observacion' => 'Tiene turno médico.'],
    ],
    15 => [
        ['apellido' => 'Gómez',    'nombre' => 'Valentina', 'adulto' => 'Roberto Gómez',   'autoriza' => 1,    'observacion' => ''],
        ['apellido' => 'López',    'nombre' => 'Mateo',     'adulto' => 'Carla Ibáñez',    'autoriza' => null, 'observacion' => ''],
        ['apellido' => 'Martínez', 'nombre' => 'Julieta',   'adulto' => 'Sergio Martínez', 'autoriza' => 1,    'observacion' => ''],
        ['apellido' => 'Paz',      'nombre' => 'Bruno',     'adulto' => 'Andrea Paz',      'autoriza' => null, 'observacion' => ''],
        ['apellido' => 'Torres',   'nombre' => 'Lucía',     'adulto' => 'Marta Torres',    'autoriza' => 1,    'observacion' => ''],
    ],
];
$alumnos = $alumnosPor[$salidaId];
$respuesta = fn($a): string => $a === null ? 'Sin respuesta' : ((int) $a === 1 ? 'Autorizó' : 'No autorizó');
$cuenta = array_fill_keys(array_keys($tono), 0);
foreach ($alumnos as $al) {
    $cuenta[$respuesta($al['autoriza'])]++;
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Control de salidas</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Control de salidas</h1>
        <p class="sgei-subtitulo">Quién está autorizado para cada salida educativa.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir lista</button>
    </div>
</div>

<section class="card mb-4" aria-label="Elegir salida">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/salidas/control.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <label for="salida" class="form-label">Salida</label>
                <select id="salida" name="salida" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($salidas as $s): ?>
                        <option value="<?= (int) $s['id'] ?>" <?= $s['id'] === $salidaId ? 'selected' : '' ?>><?= e($s['titulo']) ?> (<?= e($s['division']) ?> · <?= e(date('d/m', strtotime($s['fecha']))) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><div class="col-auto"><button type="submit" class="btn btn-primary">Ver</button></div></noscript>
        </form>
        <p class="small mb-0 mt-3"><i class="bi bi-calendar-event" aria-hidden="true"></i> <?= e(date('d/m/Y', strtotime($salida['fecha']))) ?>, de <?= e($salida['hora_salida']) ?> a <?= e($salida['hora_regreso']) ?> h · <i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($salida['lugar']) ?></p>
    </div>
</section>

<div class="row g-3 mb-4">
    <?php foreach ($cuenta as $estado => $n): ?>
        <div class="col-12 col-sm-4">
            <div class="sgei-dato <?= $estado === 'Autorizó' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= $estado === 'Autorizó' ? 'bi-check-circle' : ($estado === 'No autorizó' ? 'bi-x-circle' : 'bi-hourglass') ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $n ?></span><span class="sgei-dato__texto"><?= e($estado) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloLista">
    <div class="card-header"><i class="bi bi-list-check" aria-hidden="true"></i><h2 id="tituloLista">Alumnos de <?= e($salida['division']) ?></h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaSalida"><?= count($alumnos) ?></span></span></div>
    <div class="card-body sgei-filtros border-bottom">
        <label for="filtroRespuesta" class="visually-hidden">Filtrar por respuesta</label>
        <select id="filtroRespuesta" class="form-select" data-filtro-tabla="#tablaSalida" data-filtro-campo="respuesta">
            <option value="">Todas las respuestas</option>
            <?php foreach (array_keys($tono) as $r): ?><option value="<?= e($r) ?>"><?= e($r) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaSalida">
            <caption class="visually-hidden">Autorizaciones de la salida</caption>
            <thead><tr><th scope="col">Alumno</th><th scope="col">Adulto responsable</th><th scope="col">Respuesta</th><th scope="col">Observación</th></tr></thead>
            <tbody>
                <?php foreach ($alumnos as $al):
                    $r = $respuesta($al['autoriza']);
                    ?>
                    <tr data-respuesta="<?= e($r) ?>">
                        <td data-label="Alumno" class="fw-semibold"><?= e($al['apellido'] . ', ' . $al['nombre']) ?></td>
                        <td data-label="Adulto responsable"><?= e($al['adulto']) ?></td>
                        <td data-label="Respuesta"><span class="badge-estado <?= e($tono[$r]) ?>"><?= e($r) ?></span></td>
                        <td data-label="Observación"><?= $al['observacion'] !== '' ? e($al['observacion']) : '<span class="text-body-secondary">—</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="4">No hay alumnos con esa respuesta.</td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">El preceptor no autoriza en lugar de la familia: la respuesta la da el padre desde su portal.</small></div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
