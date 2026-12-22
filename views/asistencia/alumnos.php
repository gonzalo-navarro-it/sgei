<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/alumnos.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * CONSULTA de asistencia de alumnos, por división, materia y fecha.
 *
 * Tabla: asistencias_alumnos
 *   id BIGINT PK · matricula_id INT (FK matriculas) · materia_id INT (FK materias) ·
 *   fecha DATE · estado ENUM('Presente','Ausente','Tarde','Justificado','Licencia') ·
 *   observacion VARCHAR(255) · registrado_por INT (FK personas) ·
 *   created_at TIMESTAMP · UNIQUE(matricula_id, materia_id, fecha)
 *
 * Permiso del rol: asistencia.ver (el administrativo solo CONSULTA;
 * la carga la hacen docente y preceptor con asistencia.cargar).
 *
 * Cuando el profesor conecte el backend, $registros debe salir de:
 *   SELECT a.*, p.documento, p.apellido, p.nombre,
 *          d.codigo AS division, m.nombre AS materia,
 *          r.apellido AS reg_apellido, r.nombre AS reg_nombre
 *   FROM asistencias_alumnos a
 *   JOIN matriculas mt ON mt.id = a.matricula_id
 *   JOIN personas   p  ON p.id  = mt.alumno_persona_id
 *   JOIN divisiones d  ON d.id  = mt.division_id
 *   JOIN materias   m  ON m.id  = a.materia_id
 *   LEFT JOIN personas r ON r.id = a.registrado_por
 *   ORDER BY a.fecha DESC, d.codigo, p.apellido
 * =====================================================================
 */

$tituloPagina  = 'Asistencia de alumnos';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/asistencia/alumnos.php';

/* ---------------------------------------------------------------------
 * DATOS DE EJEMPLO (borrar cuando el backend esté conectado).
 * Las claves coinciden con los campos de la tabla + los JOIN de arriba.
 * ------------------------------------------------------------------- */
$registros = [
    ['fecha' => '2026-09-24', 'documento' => '00000005', 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'division' => '1A', 'materia' => 'Matemática', 'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Ramírez, Carlos'],
    ['fecha' => '2026-09-24', 'documento' => '00000004', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'division' => '1A', 'materia' => 'Matemática', 'estado' => 'Tarde',       'observacion' => 'Ingresó 8:25.',                   'registrado' => 'Ramírez, Carlos'],
    ['fecha' => '2026-09-24', 'documento' => '00000007', 'apellido' => 'Sosa',      'nombre' => 'Martina',   'division' => '1B', 'materia' => 'Lengua',     'estado' => 'Ausente',     'observacion' => '',                                'registrado' => 'Luna, María'],
    ['fecha' => '2026-09-24', 'documento' => '00000011', 'apellido' => 'Peralta',   'nombre' => 'Camila',    'division' => '1B', 'materia' => 'Lengua',     'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Luna, María'],
    ['fecha' => '2026-09-23', 'documento' => '00000008', 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'division' => '2A', 'materia' => 'Historia',   'estado' => 'Justificado', 'observacion' => 'Certificado médico presentado.',  'registrado' => 'Vega, Analía'],
    ['fecha' => '2026-09-23', 'documento' => '00000005', 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'division' => '1A', 'materia' => 'Lengua',     'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Luna, María'],
    ['fecha' => '2026-09-23', 'documento' => '00000004', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'division' => '1A', 'materia' => 'Lengua',     'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Luna, María'],
    ['fecha' => '2026-09-22', 'documento' => '00000009', 'apellido' => 'Medina',    'nombre' => 'Benjamín',  'division' => '3A', 'materia' => 'Matemática', 'estado' => 'Licencia',    'observacion' => 'Viaje familiar informado.',       'registrado' => 'Ramírez, Carlos'],
    ['fecha' => '2026-09-22', 'documento' => '00000008', 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'division' => '2A', 'materia' => 'Matemática', 'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Ramírez, Carlos'],
    ['fecha' => '2026-09-22', 'documento' => '00000007', 'apellido' => 'Sosa',      'nombre' => 'Martina',   'division' => '1B', 'materia' => 'Historia',   'estado' => 'Ausente',     'observacion' => 'Segunda falta de la semana.',     'registrado' => 'Vega, Analía'],
    ['fecha' => '2026-09-19', 'documento' => '00000009', 'apellido' => 'Medina',    'nombre' => 'Benjamín',  'division' => '3A', 'materia' => 'Historia',   'estado' => 'Presente',    'observacion' => '',                                'registrado' => 'Vega, Analía'],
    ['fecha' => '2026-09-19', 'documento' => '00000011', 'apellido' => 'Peralta',   'nombre' => 'Camila',    'division' => '1B', 'materia' => 'Matemática', 'estado' => 'Tarde',       'observacion' => '',                                'registrado' => 'Ramírez, Carlos'],
];

// ENUM asistencias_alumnos.estado → tono de color (sección 10 de style.css).
// "Ausente" NO es un error: va en azul oscuro, no en rojo.
$tonoEstado = [
    'Presente'    => 'estado-positivo',
    'Ausente'     => 'estado-negativo',
    'Tarde'       => 'estado-atencion',
    'Justificado' => 'estado-info',
    'Licencia'    => 'estado-neutro',
];

/* ---------------------------------------------------------------------
 * RESUMEN y opciones de los filtros (salen de los mismos datos)
 * ------------------------------------------------------------------- */
$totalRegistros = count($registros);
$totalPresentes = count(array_filter($registros, fn($r) => $r['estado'] === 'Presente'));
$totalFaltas    = count(array_filter($registros, fn($r) => in_array($r['estado'], ['Ausente', 'Tarde'], true)));
$totalJustif    = count(array_filter($registros, fn($r) => in_array($r['estado'], ['Justificado', 'Licencia'], true)));

$fechas = array_values(array_unique(array_column($registros, 'fecha')));
rsort($fechas);
$divisiones = array_values(array_unique(array_column($registros, 'division')));
sort($divisiones);
$materias = array_values(array_unique(array_column($registros, 'materia')));
sort($materias);

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO DE LA PANTALLA ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asistencia de alumnos</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asistencia de alumnos</h1>
        <p class="sgei-subtitulo">Presentes, ausencias, tardanzas y justificaciones por división, materia y día.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <!-- El administrativo solo CONSULTA (asistencia.ver). -->
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer" aria-hidden="true"></i> Imprimir listado
        </button>
    </div>
</div>

<!-- ============ TARJETAS DE RESUMEN ============
     2 por fila en celular/tableta, 4 en PC/TV -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="sgei-dato">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-clipboard-check"></i></span>
            <div><span class="sgei-dato__numero"><?= $totalRegistros ?></span><span class="sgei-dato__texto">Registros en el período</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-check-circle"></i></span>
            <div><span class="sgei-dato__numero"><?= $totalPresentes ?></span><span class="sgei-dato__texto">Presentes</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-exclamation-triangle"></i></span>
            <div><span class="sgei-dato__numero"><?= $totalFaltas ?></span><span class="sgei-dato__texto">Ausentes y tardanzas</span></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
            <div><span class="sgei-dato__numero"><?= $totalJustif ?></span><span class="sgei-dato__texto">Justificados y licencias</span></div>
        </div>
    </div>
</div>

<!-- ============ TABLA CON FILTROS ============
     Los filtros funcionan solos con app.js (data-filtro-tabla):
       - búsqueda: texto libre sobre toda la fila
       - selects: data-filtro-campo="x" contra el data-x del <tr> -->
<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-people" aria-hidden="true"></i>
        <h2 id="tituloTabla">Registro de asistencia</h2>
        <span class="badge text-bg-warning ms-auto">
            <span data-contador-tabla="#tablaAsistenciaAlumnos"><?= $totalRegistros ?></span> registros
        </span>
    </div>

    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-xl-4">
                <label for="buscarAlumno" class="visually-hidden">Buscar por apellido, nombre o documento</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscarAlumno" class="form-control"
                           placeholder="Buscar por apellido, nombre o documento…"
                           data-filtro-tabla="#tablaAsistenciaAlumnos">
                </div>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filtroDivision" class="visually-hidden">Filtrar por división</label>
                <select id="filtroDivision" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaAlumnos" data-filtro-campo="division">
                    <option value="">Todas las divisiones</option>
                    <?php foreach ($divisiones as $division): ?>
                        <option value="<?= e($division) ?>"><?= e($division) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filtroMateria" class="visually-hidden">Filtrar por materia</label>
                <select id="filtroMateria" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaAlumnos" data-filtro-campo="materia">
                    <option value="">Todas las materias</option>
                    <?php foreach ($materias as $materia): ?>
                        <option value="<?= e($materia) ?>"><?= e($materia) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filtroFecha" class="visually-hidden">Filtrar por fecha</label>
                <select id="filtroFecha" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaAlumnos" data-filtro-campo="fecha">
                    <option value="">Todos los días</option>
                    <?php foreach ($fechas as $fecha): ?>
                        <option value="<?= e($fecha) ?>"><?= e(date('d/m/Y', strtotime($fecha))) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaAlumnos" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- tabla-apilable: en celular cada fila se ve como tarjetita (usa data-label). -->
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaAsistenciaAlumnos">
            <caption class="visually-hidden">Registro de asistencia de alumnos</caption>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">División</th>
                    <th scope="col">Alumno</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Materia</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Observación</th>
                    <th scope="col">Registrado por</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $registro): ?>
                    <tr data-fecha="<?= e($registro['fecha']) ?>" data-estado="<?= e($registro['estado']) ?>"
                        data-division="<?= e($registro['division']) ?>" data-materia="<?= e($registro['materia']) ?>">
                        <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($registro['fecha']))) ?></td>
                        <td data-label="División"><?= e($registro['division']) ?></td>
                        <td data-label="Alumno" class="fw-semibold"><?= e($registro['apellido'] . ', ' . $registro['nombre']) ?></td>
                        <td data-label="Documento"><?= e($registro['documento']) ?></td>
                        <td data-label="Materia"><?= e($registro['materia']) ?></td>
                        <td data-label="Estado">
                            <span class="badge-estado <?= e($tonoEstado[$registro['estado']] ?? 'estado-neutro') ?>"><?= e($registro['estado']) ?></span>
                        </td>
                        <td data-label="Observación">
                            <?= $registro['observacion'] !== '' ? e($registro['observacion']) : '<span class="text-body-secondary">—</span>' ?>
                        </td>
                        <td data-label="Registrado por"><?= e($registro['registrado']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden>
                    <td colspan="8"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay registros que coincidan con los filtros.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-body-secondary">Datos de ejemplo · La carga de asistencia la realizan docente y preceptor</small>
        <nav aria-label="Páginas del listado">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><span class="page-link">Anterior</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">Siguiente</a></li>
            </ul>
        </nav>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
