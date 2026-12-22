<?php
/**
 * =====================================================================
 * SGEI – views/aulas/situacion.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * SITUACIÓN DE LAS AULAS: una tarjeta por división con turno, aula,
 * preceptor, inscriptos / capacidad y barra de ocupación.
 * Tonos: hasta 80 % positivo · 81 a 100 % atención · más de 100 % negativo.
 *
 * Tablas usadas: divisiones, matriculas, personas (preceptor)
 *
 * Consulta que armará el profesor:
 *   SELECT d.id, d.codigo, d.nombre, d.anio, d.turno, d.aula_fisica,
 *          d.capacidad, p.apellido AS preceptor_apellido,
 *          p.nombre AS preceptor_nombre,
 *          COUNT(m.id) AS inscriptos
 *   FROM divisiones d
 *   LEFT JOIN personas p   ON p.id = d.preceptor_id
 *   LEFT JOIN matriculas m ON m.division_id = d.id AND m.estado = 'activa'
 *   WHERE d.activo = 1
 *   GROUP BY d.id ORDER BY d.codigo
 * =====================================================================
 */
$tituloPagina  = 'Situación de las aulas';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/aulas/situacion.php';

$turnos = ['Mañana', 'Tarde', 'Noche', 'Doble'];   // ENUM divisiones.turno

// DATOS DE EJEMPLO
$divisiones = [
    ['codigo' => '1A', 'nombre' => 'Primer año A',  'turno' => 'Mañana', 'aula_fisica' => 'Aula 12', 'capacidad' => 35, 'inscriptos' => 33, 'preceptor' => 'Ruiz, Marcela'],
    ['codigo' => '1B', 'nombre' => 'Primer año B',  'turno' => 'Tarde',  'aula_fisica' => 'Aula 12', 'capacidad' => 35, 'inscriptos' => 26, 'preceptor' => 'Ruiz, Marcela'],
    ['codigo' => '2A', 'nombre' => 'Segundo año A', 'turno' => 'Mañana', 'aula_fisica' => 'Aula 5',  'capacidad' => 30, 'inscriptos' => 31, 'preceptor' => 'Acosta, Daniel'],
    ['codigo' => '2B', 'nombre' => 'Segundo año B', 'turno' => 'Tarde',  'aula_fisica' => 'Aula 5',  'capacidad' => 30, 'inscriptos' => 22, 'preceptor' => 'Acosta, Daniel'],
    ['codigo' => '3A', 'nombre' => 'Tercer año A',  'turno' => 'Mañana', 'aula_fisica' => 'Aula 8',  'capacidad' => 30, 'inscriptos' => 27, 'preceptor' => null],
    ['codigo' => '4N', 'nombre' => 'Adultos 4°',    'turno' => 'Noche',  'aula_fisica' => 'Aula 3',  'capacidad' => 25, 'inscriptos' => 14, 'preceptor' => 'Vera, Silvina'],
];

$tono = function (int $pct): string {
    if ($pct > 100) return 'estado-negativo';
    if ($pct > 80) return 'estado-atencion';
    return 'estado-positivo';
};

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Situación de las aulas</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Situación de las aulas</h1>
        <p class="sgei-subtitulo">Ocupación de cada división respecto de la capacidad del aula.</p>
    </div>
</div>

<section class="card mb-4" aria-label="Filtro por turno">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroTurno" class="form-label">Turno</label>
                <select id="filtroTurno" class="form-select">
                    <option value="">Todos los turnos</option>
                    <?php foreach ($turnos as $turno): ?>
                        <option value="<?= e($turno) ?>"><?= e($turno) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-9 small text-body-secondary">
                <span class="badge-estado estado-positivo">hasta 80 %</span>
                <span class="badge-estado estado-atencion">81 a 100 %</span>
                <span class="badge-estado estado-negativo">más de 100 %</span>
            </div>
        </div>
    </div>
</section>

<div id="listaAulas" class="row g-3">
    <?php foreach ($divisiones as $d):
        $pct = (int) round($d['inscriptos'] * 100 / max(1, $d['capacidad']));
        ?>
        <div class="col-12 col-md-6 col-xl-4" data-turno="<?= e($d['turno']) ?>">
            <article class="card h-100">
                <div class="card-header">
                    <i class="bi bi-door-closed" aria-hidden="true"></i>
                    <h2><?= e($d['codigo']) ?> · <?= e($d['nombre']) ?></h2>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small mb-3">
                        <li><i class="bi bi-clock me-1" aria-hidden="true"></i> Turno <?= e($d['turno']) ?> · <?= e($d['aula_fisica']) ?></li>
                        <li><i class="bi bi-person-badge me-1" aria-hidden="true"></i> Preceptor: <?= $d['preceptor'] !== null ? e($d['preceptor']) : '<span class="badge-estado estado-atencion">Sin asignar</span>' ?></li>
                    </ul>
                    <div class="d-flex justify-content-between align-items-end mb-1">
                        <span><strong class="fs-4"><?= (int) $d['inscriptos'] ?></strong> / <?= (int) $d['capacidad'] ?> alumnos</span>
                        <span class="badge-estado <?= e($tono($pct)) ?>"><?= $pct ?> %</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Ocupación de <?= e($d['codigo']) ?>"
                         aria-valuenow="<?= min($pct, 100) ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: <?= min($pct, 100) ?>%"></div>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
<p id="sinAulas" class="text-body-secondary mt-3" hidden>No hay divisiones en ese turno.</p>

<script>
document.getElementById('filtroTurno').addEventListener('change', (evento) => {
    const turno = evento.target.value;
    let visibles = 0;
    document.querySelectorAll('#listaAulas [data-turno]').forEach((col) => {
        const mostrar = turno === '' || col.dataset.turno === turno;
        col.hidden = !mostrar;
        if (mostrar) visibles++;
    });
    document.getElementById('sinAulas').hidden = visibles !== 0;
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
