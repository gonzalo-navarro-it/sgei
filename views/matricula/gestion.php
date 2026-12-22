<?php
/**
 * =====================================================================
 * SGEI – views/matricula/gestion.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * MATRÍCULA Y CARRERAS: cuántos alumnos hay inscriptos en cada carrera
 * y división, y el detalle alumno – carrera – división – estado.
 * Solo consulta (el alta de alumnos la hace Administrativo).
 *
 * Tablas usadas: matriculas, personas, divisiones, carreras
 *
 * Consulta que armará el profesor:
 *   SELECT m.id, m.numero_legajo, m.estado, m.fecha_inscripcion,
 *          p.apellido, p.nombre, p.documento,
 *          d.codigo AS division, c.nombre AS carrera
 *   FROM matriculas m
 *   JOIN personas p   ON p.id = m.alumno_persona_id
 *   JOIN divisiones d ON d.id = m.division_id
 *   LEFT JOIN carreras c ON c.id = d.carrera_id
 *   ORDER BY c.nombre, d.codigo, p.apellido
 * =====================================================================
 */
$tituloPagina  = 'Matrícula y carreras';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/matricula/gestion.php';

$tonoEstado = ['activa' => 'estado-positivo', 'inactiva' => 'estado-neutro', 'transferida' => 'estado-atencion', 'baja' => 'estado-negativo'];

// Carreras (tabla carreras) con su duración y si están activas
$carreras = [
    ['codigo' => 'SEC-NAT', 'nombre' => 'Bachiller en Ciencias Naturales', 'duracion_anios' => 5, 'activo' => 1],
    ['codigo' => 'SEC-ECO', 'nombre' => 'Bachiller en Economía',           'duracion_anios' => 5, 'activo' => 1],
    ['codigo' => 'PRI',     'nombre' => 'Nivel Primario',                  'duracion_anios' => 6, 'activo' => 0],
];

// DATOS DE EJEMPLO
$registros = [
    ['numero_legajo' => 'L-2026-001', 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'documento' => '00000005', 'carrera' => 'Bachiller en Ciencias Naturales', 'division' => '1A', 'estado' => 'activa'],
    ['numero_legajo' => 'L-2025-044', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'documento' => '00000004', 'carrera' => 'Bachiller en Ciencias Naturales', 'division' => '2A', 'estado' => 'activa'],
    ['numero_legajo' => 'L-2026-017', 'apellido' => 'Fernández', 'nombre' => 'Sofía',     'documento' => '00000006', 'carrera' => 'Bachiller en Economía',           'division' => '1B', 'estado' => 'activa'],
    ['numero_legajo' => 'L-2026-009', 'apellido' => 'Sosa',      'nombre' => 'Martina',   'documento' => '00000007', 'carrera' => 'Bachiller en Economía',           'division' => '1B', 'estado' => 'inactiva'],
    ['numero_legajo' => 'L-2025-031', 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'documento' => '00000008', 'carrera' => 'Bachiller en Ciencias Naturales', 'division' => '2A', 'estado' => 'transferida'],
    ['numero_legajo' => 'L-2024-012', 'apellido' => 'Medina',    'nombre' => 'Benjamín',  'documento' => '00000009', 'carrera' => 'Bachiller en Ciencias Naturales', 'division' => '3A', 'estado' => 'baja'],
    ['numero_legajo' => 'L-2026-021', 'apellido' => 'Peralta',   'nombre' => 'Camila',    'documento' => 'AB123456', 'carrera' => 'Bachiller en Economía',           'division' => '1B', 'estado' => 'activa'],
    ['numero_legajo' => 'L-2025-050', 'apellido' => 'Ríos',      'nombre' => 'Joaquín',   'documento' => '00000010', 'carrera' => 'Bachiller en Ciencias Naturales', 'division' => '3A', 'estado' => 'activa'],
];

$porEstado = array_fill_keys(array_keys($tonoEstado), 0);
$porCarrera = [];
foreach ($registros as $r) {
    $porEstado[$r['estado']]++;
    $porCarrera[$r['carrera']] = ($porCarrera[$r['carrera']] ?? 0) + ($r['estado'] === 'activa' ? 1 : 0);
}
$divisiones = array_values(array_unique(array_column($registros, 'division')));
sort($divisiones);

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Matrícula y carreras</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Matrícula y carreras</h1>
        <p class="sgei-subtitulo">Inscriptos del ciclo lectivo 2026 por carrera, división y estado.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $icono = ['activa' => 'bi-check-circle', 'inactiva' => 'bi-pause-circle', 'transferida' => 'bi-arrow-left-right', 'baja' => 'bi-x-circle'];
    foreach ($porEstado as $estado => $cantidad): ?>
        <div class="col-6 col-xl-3">
            <div class="sgei-dato <?= $estado === 'activa' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($icono[$estado]) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $cantidad ?></span><span class="sgei-dato__texto">Matrículas <?= e($estado === 'transferida' ? 'transferidas' : $estado . 's') ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-4">
        <section class="card h-100" aria-labelledby="tituloCarreras">
            <div class="card-header">
                <i class="bi bi-mortarboard" aria-hidden="true"></i>
                <h2 id="tituloCarreras">Carreras</h2>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($carreras as $c): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between gap-2">
                            <strong><?= e($c['nombre']) ?></strong>
                            <span class="badge-estado <?= $c['activo'] ? 'estado-positivo' : 'estado-neutro' ?>"><?= $c['activo'] ? 'Activa' : 'Inactiva' ?></span>
                        </div>
                        <small class="text-body-secondary"><?= e($c['codigo']) ?> · <?= (int) $c['duracion_anios'] ?> años · <?= (int) ($porCarrera[$c['nombre']] ?? 0) ?> alumnos activos</small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <div class="col-12 col-xl-8">
        <section class="card" aria-labelledby="tituloTabla">
            <div class="card-header">
                <i class="bi bi-person-lines-fill" aria-hidden="true"></i>
                <h2 id="tituloTabla">Alumnos matriculados</h2>
                <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaMatricula"><?= count($registros) ?></span></span>
            </div>
            <div class="card-body sgei-filtros border-bottom">
                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <label for="buscar" class="visually-hidden">Buscar alumno</label>
                        <input type="search" id="buscar" class="form-control" placeholder="Buscar alumno o legajo…" data-filtro-tabla="#tablaMatricula">
                    </div>
                    <div class="col-12 col-sm-4 col-md-6">
                        <label for="filtroCarrera" class="visually-hidden">Filtrar por carrera</label>
                        <select id="filtroCarrera" class="form-select" data-filtro-tabla="#tablaMatricula" data-filtro-campo="carrera">
                            <option value="">Todas las carreras</option>
                            <?php foreach ($carreras as $c): ?>
                                <option value="<?= e($c['nombre']) ?>"><?= e($c['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4 col-md-6">
                        <label for="filtroDivision" class="visually-hidden">Filtrar por división</label>
                        <select id="filtroDivision" class="form-select" data-filtro-tabla="#tablaMatricula" data-filtro-campo="division">
                            <option value="">Todas las divisiones</option>
                            <?php foreach ($divisiones as $d): ?>
                                <option value="<?= e($d) ?>"><?= e($d) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4 col-md-6">
                        <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                        <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaMatricula" data-filtro-campo="estado">
                            <option value="">Todos los estados</option>
                            <?php foreach (array_keys($tonoEstado) as $estado): ?>
                                <option value="<?= e($estado) ?>"><?= e(ucfirst($estado)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sgei tabla-apilable" id="tablaMatricula">
                    <caption class="visually-hidden">Alumnos por carrera y división</caption>
                    <thead><tr><th scope="col">Legajo</th><th scope="col">Alumno</th><th scope="col">Carrera</th><th scope="col">División</th><th scope="col">Estado</th></tr></thead>
                    <tbody>
                        <?php foreach ($registros as $f): ?>
                            <tr data-carrera="<?= e($f['carrera']) ?>" data-division="<?= e($f['division']) ?>" data-estado="<?= e($f['estado']) ?>">
                                <td data-label="Legajo"><?= e($f['numero_legajo']) ?></td>
                                <td data-label="Alumno" class="fw-semibold"><?= e($f['apellido'] . ', ' . $f['nombre']) ?><br><small class="text-body-secondary fw-normal"><?= e($f['documento']) ?></small></td>
                                <td data-label="Carrera"><?= e($f['carrera']) ?></td>
                                <td data-label="División"><?= e($f['division']) ?></td>
                                <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$f['estado']]) ?>"><?= e(ucfirst($f['estado'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="fila-sin-resultados" hidden><td colspan="5"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay alumnos con esos filtros.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
