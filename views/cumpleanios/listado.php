<?php
/**
 * =====================================================================
 * SGEI – views/cumpleanios/listado.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * CUMPLEAÑOS: los de hoy destacados y la lista del mes con la edad que
 * cumple cada alumno. Filtros por división y por mes.
 * (No hay tabla de cumpleaños: sale de personas.fecha_nacimiento.)
 *
 * Tablas usadas: personas, matriculas, divisiones
 *
 * Consulta que armará el profesor:
 *   SELECT p.apellido, p.nombre, p.fecha_nacimiento, d.codigo AS division
 *   FROM personas p
 *   JOIN matriculas m ON m.alumno_persona_id = p.id AND m.estado = 'activa'
 *   JOIN divisiones d ON d.id = m.division_id
 *   WHERE d.preceptor_id = :yo AND MONTH(p.fecha_nacimiento) = :mes
 *   ORDER BY DAY(p.fecha_nacimiento)
 * =====================================================================
 */
$tituloPagina  = 'Cumpleaños';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/cumpleanios/listado.php';

$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$mesActual = (int) date('n');
$diaActual = (int) date('j');

// DATOS DE EJEMPLO (el día y mes de algunos se arman con la fecha de hoy
// para que siempre haya cumpleaños "de hoy" en la demo)
$personas = [
    ['apellido' => 'Gómez',     'nombre' => 'Valentina', 'division' => '1A', 'fecha_nacimiento' => '2013-' . date('m-d')],
    ['apellido' => 'Suárez',    'nombre' => 'Ignacio',   'division' => '1B', 'fecha_nacimiento' => '2012-' . date('m-d')],
    ['apellido' => 'López',     'nombre' => 'Mateo',     'division' => '1A', 'fecha_nacimiento' => '2013-' . date('m') . '-03'],
    ['apellido' => 'Peralta',   'nombre' => 'Camila',    'division' => '1B', 'fecha_nacimiento' => '2012-' . date('m') . '-18'],
    ['apellido' => 'Torres',    'nombre' => 'Lucía',     'division' => '1A', 'fecha_nacimiento' => '2013-' . date('m') . '-27'],
    ['apellido' => 'Fernández', 'nombre' => 'Sofía',     'division' => '1B', 'fecha_nacimiento' => '2013-10-12'],
    ['apellido' => 'Paz',       'nombre' => 'Bruno',     'division' => '1A', 'fecha_nacimiento' => '2012-11-05'],
    ['apellido' => 'Sosa',      'nombre' => 'Martina',   'division' => '1B', 'fecha_nacimiento' => '2013-08-21'],
];

$mes = (int) ($_GET['mes'] ?? $mesActual);
if (!isset($meses[$mes])) {
    $mes = $mesActual;
}
$delMes = array_values(array_filter($personas, fn($p) => (int) date('n', strtotime($p['fecha_nacimiento'])) === $mes));
usort($delMes, fn($a, $b) => (int) date('j', strtotime($a['fecha_nacimiento'])) <=> (int) date('j', strtotime($b['fecha_nacimiento'])));
$hoy = array_filter($personas, fn($p) => date('m-d', strtotime($p['fecha_nacimiento'])) === date('m-d'));
$edad = fn(string $nac): int => (int) date('Y') - (int) date('Y', strtotime($nac));

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cumpleaños</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Cumpleaños</h1>
        <p class="sgei-subtitulo">Alumnos de 1A y 1B que cumplen años.</p>
    </div>
</div>

<?php if ($hoy): ?>
    <h2 class="sgei-subseccion">Hoy</h2>
    <div class="row g-3 mb-4">
        <?php foreach ($hoy as $p): ?>
            <div class="col-12 col-md-6">
                <div class="sgei-dato">
                    <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-balloon"></i></span>
                    <div><span class="sgei-dato__numero"><?= e($p['nombre'] . ' ' . $p['apellido']) ?></span>
                        <span class="sgei-dato__texto">Cumple <?= $edad($p['fecha_nacimiento']) ?> años · <?= e($p['division']) ?></span></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<section class="card" aria-labelledby="tituloMes">
    <div class="card-header"><i class="bi bi-calendar-heart" aria-hidden="true"></i><h2 id="tituloMes">Cumpleaños de <?= e($meses[$mes]) ?></h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaCumples"><?= count($delMes) ?></span></span></div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <form method="get" action="<?= e(sgei_url('views/cumpleanios/listado.php')) ?>" class="col-12 col-sm-6">
                <label for="mes" class="visually-hidden">Mes</label>
                <select id="mes" name="mes" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($meses as $n => $nombre): ?><option value="<?= $n ?>" <?= $n === $mes ? 'selected' : '' ?>><?= e($nombre) ?></option><?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn btn-primary mt-2">Ver</button></noscript>
            </form>
            <div class="col-12 col-sm-6">
                <label for="filtroDivision" class="visually-hidden">División</label>
                <select id="filtroDivision" class="form-select" data-filtro-tabla="#tablaCumples" data-filtro-campo="division">
                    <option value="">Todas las divisiones</option><option value="1A">1A</option><option value="1B">1B</option>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaCumples">
            <caption class="visually-hidden">Cumpleaños del mes</caption>
            <thead><tr><th scope="col">Día</th><th scope="col">Alumno</th><th scope="col">División</th><th scope="col">Cumple</th></tr></thead>
            <tbody>
                <?php foreach ($delMes as $p):
                    $esHoy = date('m-d', strtotime($p['fecha_nacimiento'])) === date('m-d');
                    ?>
                    <tr data-division="<?= e($p['division']) ?>">
                        <td data-label="Día"><?= e(date('d/m', strtotime($p['fecha_nacimiento']))) ?> <?php if ($esHoy): ?><span class="badge-estado estado-atencion ms-1">¡Hoy!</span><?php endif; ?></td>
                        <td data-label="Alumno" class="fw-semibold"><?= e($p['apellido'] . ', ' . $p['nombre']) ?></td>
                        <td data-label="División"><?= e($p['division']) ?></td>
                        <td data-label="Cumple"><?= $edad($p['fecha_nacimiento']) ?> años</td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" <?= $delMes ? 'hidden' : '' ?>><td colspan="4">No hay cumpleaños en este mes.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
