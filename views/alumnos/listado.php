<?php
/**
 * =====================================================================
 * SGEI – views/alumnos/listado.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * CONTROL DE ALUMNOS: padrón con el estado de matrícula de cada alumno.
 * Buscar por texto y filtrar por estado y división (app.js).
 *
 * Tablas usadas: personas, matriculas, divisiones, ciclos_lectivos
 *
 * Consulta que armará el profesor para reemplazar los datos de ejemplo:
 *   SELECT m.id, m.numero_legajo, m.fecha_inscripcion, m.estado,
 *          p.id AS persona_id, p.tipo_documento, p.documento,
 *          p.apellido, p.nombre, p.fecha_nacimiento, p.telefono, p.email,
 *          d.codigo AS division, c.anio AS ciclo
 *   FROM matriculas m
 *   JOIN personas p        ON p.id = m.alumno_persona_id
 *   JOIN divisiones d      ON d.id = m.division_id
 *   JOIN ciclos_lectivos c ON c.id = m.ciclo_lectivo_id
 *   ORDER BY p.apellido, p.nombre
 * =====================================================================
 */
$tituloPagina  = 'Control de alumnos';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/alumnos/listado.php';

// DATOS DE EJEMPLO (claves = campos de la consulta de arriba)
$registros = [
    ['id' => 1, 'persona_id' => 11, 'numero_legajo' => 'L-2026-001', 'tipo_documento' => 'DNI',       'documento' => '00000005', 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'division' => '1A', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-20', 'estado' => 'activa'],
    ['id' => 2, 'persona_id' => 101,'numero_legajo' => 'L-2025-044', 'tipo_documento' => 'DNI',       'documento' => '00000004', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'division' => '2A', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-18', 'estado' => 'activa'],
    ['id' => 3, 'persona_id' => 102,'numero_legajo' => 'L-2026-017', 'tipo_documento' => 'DNI',       'documento' => '00000006', 'apellido' => 'Fernández', 'nombre' => 'Sofía',     'division' => '1B', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-18', 'estado' => 'activa'],
    ['id' => 4, 'persona_id' => 14, 'numero_legajo' => 'L-2026-009', 'tipo_documento' => 'DNI',       'documento' => '00000007', 'apellido' => 'Sosa',      'nombre' => 'Martina',   'division' => '1B', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-25', 'estado' => 'inactiva'],
    ['id' => 5, 'persona_id' => 15, 'numero_legajo' => 'L-2025-031', 'tipo_documento' => 'DNI',       'documento' => '00000008', 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'division' => '2A', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-19', 'estado' => 'transferida'],
    ['id' => 6, 'persona_id' => 16, 'numero_legajo' => 'L-2024-012', 'tipo_documento' => 'DNI',       'documento' => '00000009', 'apellido' => 'Medina',    'nombre' => 'Benjamín',  'division' => '3A', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-21', 'estado' => 'baja'],
    ['id' => 7, 'persona_id' => 17, 'numero_legajo' => 'L-2026-021', 'tipo_documento' => 'Pasaporte', 'documento' => 'AB123456', 'apellido' => 'Peralta',   'nombre' => 'Camila',    'division' => '1B', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-03-02', 'estado' => 'activa'],
    ['id' => 8, 'persona_id' => 18, 'numero_legajo' => 'L-2025-050', 'tipo_documento' => 'DNI',       'documento' => '00000010', 'apellido' => 'Ríos',      'nombre' => 'Joaquín',   'division' => '3A', 'ciclo' => 2026, 'fecha_inscripcion' => '2026-02-26', 'estado' => 'activa'],
];

// ENUM matriculas.estado → tono (sección 10 de style.css)
$tonoEstado = [
    'activa'      => 'estado-positivo',
    'inactiva'    => 'estado-neutro',
    'transferida' => 'estado-atencion',
    'baja'        => 'estado-negativo',
];

$total    = count($registros);
$activas  = count(array_filter($registros, fn($r) => $r['estado'] === 'activa'));
$otras    = $total - $activas;
$divisiones = array_values(array_unique(array_column($registros, 'division')));
sort($divisiones);

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Control de alumnos</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Control de alumnos</h1>
        <p class="sgei-subtitulo">Padrón del ciclo lectivo 2026 con el estado de matrícula de cada alumno.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <a href="<?= e(sgei_url('views/alumnos/alta.php')) ?>" class="btn btn-destacado">
            <i class="bi bi-person-plus" aria-hidden="true"></i> Nuevo alumno
        </a>
    </div>
</div>

<!-- ============ TARJETAS ============ -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="sgei-dato">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-people"></i></span>
            <div><span class="sgei-dato__numero"><?= $total ?></span><span class="sgei-dato__texto">Alumnos en el padrón</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-check-circle"></i></span>
            <div><span class="sgei-dato__numero"><?= $activas ?></span><span class="sgei-dato__texto">Matrículas activas</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
            <div><span class="sgei-dato__numero"><?= $otras ?></span><span class="sgei-dato__texto">Inactivas, bajas y pases</span></div>
        </div>
    </div>
</div>

<!-- ============ TABLA CON FILTROS ============ -->
<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-people" aria-hidden="true"></i>
        <h2 id="tituloTabla">Padrón de alumnos</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaAlumnos"><?= $total ?></span> alumnos</span>
    </div>

    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-lg-6">
                <label for="buscarAlumno" class="visually-hidden">Buscar por apellido, nombre, documento o legajo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscarAlumno" class="form-control"
                           placeholder="Buscar por apellido, nombre, documento o legajo…"
                           data-filtro-tabla="#tablaAlumnos">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaAlumnos" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e(ucfirst($estado)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroDivision" class="visually-hidden">Filtrar por división</label>
                <select id="filtroDivision" class="form-select" data-filtro-tabla="#tablaAlumnos" data-filtro-campo="division">
                    <option value="">Todas las divisiones</option>
                    <?php foreach ($divisiones as $division): ?>
                        <option value="<?= e($division) ?>"><?= e($division) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaAlumnos">
            <caption class="visually-hidden">Padrón de alumnos con su matrícula</caption>
            <thead>
                <tr>
                    <th scope="col">Legajo</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Apellido y nombre</th>
                    <th scope="col">División</th>
                    <th scope="col">Inscripción</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $fila): ?>
                    <tr data-estado="<?= e($fila['estado']) ?>" data-division="<?= e($fila['division']) ?>">
                        <td data-label="Legajo"><?= e($fila['numero_legajo'] ?? '—') ?></td>
                        <td data-label="Documento"><?= e($fila['tipo_documento'] . ' ' . $fila['documento']) ?></td>
                        <td data-label="Apellido y nombre" class="fw-semibold"><?= e($fila['apellido'] . ', ' . $fila['nombre']) ?></td>
                        <td data-label="División"><?= e($fila['division']) ?></td>
                        <td data-label="Inscripción"><?= e(date('d/m/Y', strtotime($fila['fecha_inscripcion']))) ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$fila['estado']] ?? 'estado-neutro') ?>"><?= e(ucfirst($fila['estado'])) ?></span></td>
                        <td data-label="Acciones" class="text-end">
                            <a href="<?= e(sgei_url('views/alumnos/alta.php?id=' . (int) $fila['id'])) ?>"
                               class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Editar alumno y matrícula">
                                <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden>
                    <td colspan="7"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay alumnos que coincidan con los filtros.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <small class="text-body-secondary">Datos de ejemplo · Los alumnos no se borran: se cambia el estado de la matrícula.</small>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
