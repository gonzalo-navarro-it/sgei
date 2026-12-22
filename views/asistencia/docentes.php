<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/docentes.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * CONSULTA de asistencia de docentes.
 *
 * Tabla: asistencias_docentes
 *   id BIGINT PK · docente_persona_id INT (FK personas) · fecha DATE ·
 *   estado ENUM('Presente','Ausente','Tarde','Justificado','Licencia') ·
 *   observacion VARCHAR(255) · registrado_por INT (FK personas) ·
 *   created_at TIMESTAMP · UNIQUE(docente_persona_id, fecha)
 *
 * Permiso del rol: asistencia.ver (el administrativo NO carga asistencia,
 * solo la consulta: por eso no hay formulario de alta en esta pantalla).
 *
 * Cuando el profesor conecte el backend, $registros debe salir de:
 *   SELECT a.*, p.apellido, p.nombre, p.documento,
 *          r.apellido AS reg_apellido, r.nombre AS reg_nombre
 *   FROM asistencias_docentes a
 *   JOIN personas p ON p.id = a.docente_persona_id
 *   LEFT JOIN personas r ON r.id = a.registrado_por
 *   ORDER BY a.fecha DESC, p.apellido
 * =====================================================================
 */

$tituloPagina  = 'Asistencia de docentes';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/asistencia/docentes.php';

/* ---------------------------------------------------------------------
 * DATOS DE EJEMPLO (borrar cuando el backend esté conectado).
 * Las claves coinciden con los campos de la tabla + los JOIN a personas.
 * ------------------------------------------------------------------- */
$registros = [
    ['fecha' => '2026-09-24', 'documento' => '00000012', 'apellido' => 'Ramírez',  'nombre' => 'Carlos',   'estado' => 'Presente',    'observacion' => '',                          'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-24', 'documento' => '00000013', 'apellido' => 'Luna',     'nombre' => 'María',    'estado' => 'Tarde',       'observacion' => 'Llegó 8:40, sin aviso previo.', 'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-24', 'documento' => '00000014', 'apellido' => 'Quinteros','nombre' => 'Jorge',    'estado' => 'Ausente',     'observacion' => 'No se presentó ni avisó.',  'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-23', 'documento' => '00000012', 'apellido' => 'Ramírez',  'nombre' => 'Carlos',   'estado' => 'Presente',    'observacion' => '',                          'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-23', 'documento' => '00000015', 'apellido' => 'Vega',     'nombre' => 'Analía',   'estado' => 'Justificado', 'observacion' => 'Certificado médico adjunto.', 'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-23', 'documento' => '00000016', 'apellido' => 'Ferreyra', 'nombre' => 'Pablo',    'estado' => 'Presente',    'observacion' => '',                          'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-22', 'documento' => '00000013', 'apellido' => 'Luna',     'nombre' => 'María',    'estado' => 'Licencia',    'observacion' => 'Licencia gremial aprobada.', 'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-22', 'documento' => '00000014', 'apellido' => 'Quinteros','nombre' => 'Jorge',    'estado' => 'Presente',    'observacion' => '',                          'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-22', 'documento' => '00000012', 'apellido' => 'Ramírez',  'nombre' => 'Carlos',   'estado' => 'Presente',    'observacion' => '',                          'registrado' => 'Sistema, Administrador'],
    ['fecha' => '2026-09-19', 'documento' => '00000015', 'apellido' => 'Vega',     'nombre' => 'Analía',   'estado' => 'Ausente',     'observacion' => 'Falta injustificada.',      'registrado' => 'Sistema, Administrador'],
];

// ENUM asistencias_docentes.estado → tono de color (sección 10 de style.css).
// "Ausente" NO es un error de formulario: va en azul oscuro, no en rojo.
$tonoEstado = [
    'Presente'    => 'estado-positivo',
    'Ausente'     => 'estado-negativo',
    'Tarde'       => 'estado-atencion',
    'Justificado' => 'estado-info',
    'Licencia'    => 'estado-neutro',
];

/* ---------------------------------------------------------------------
 * RESUMEN del período mostrado (los mismos números de las tarjetas)
 * ------------------------------------------------------------------- */
$totalRegistros = count($registros);
$totalPresentes = count(array_filter($registros, fn($r) => $r['estado'] === 'Presente'));
$totalFaltas    = count(array_filter($registros, fn($r) => in_array($r['estado'], ['Ausente', 'Tarde'], true)));
$totalJustif    = count(array_filter($registros, fn($r) => in_array($r['estado'], ['Justificado', 'Licencia'], true)));

// Fechas posibles para el filtro por día (después sale de la consulta)
$fechas = array_values(array_unique(array_column($registros, 'fecha')));
rsort($fechas);

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO DE LA PANTALLA ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asistencia de docentes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asistencia de docentes</h1>
        <p class="sgei-subtitulo">Registro diario de presentes, ausencias, tardanzas y licencias del personal docente.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <!-- El administrativo solo CONSULTA (asistencia.ver): la carga la hace
             docente/preceptor (asistencia.cargar). Imprimir sirve para listados. -->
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
       - búsqueda: texto libre sobre toda la fila (apellido, nombre, documento)
       - select día: data-filtro-campo="fecha" contra data-fecha del <tr>
       - select estado: data-filtro-campo="estado" contra data-estado del <tr> -->
<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-person-badge" aria-hidden="true"></i>
        <h2 id="tituloTabla">Registro de asistencia</h2>
        <span class="badge text-bg-warning ms-auto">
            <span data-contador-tabla="#tablaAsistenciaDocentes"><?= $totalRegistros ?></span> registros
        </span>
    </div>

    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-lg-6 col-xl-6">
                <label for="buscarDocente" class="visually-hidden">Buscar por apellido, nombre o documento</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscarDocente" class="form-control"
                           placeholder="Buscar por apellido, nombre o documento…"
                           data-filtro-tabla="#tablaAsistenciaDocentes">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroFecha" class="visually-hidden">Filtrar por fecha</label>
                <select id="filtroFecha" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaDocentes" data-filtro-campo="fecha">
                    <option value="">Todos los días</option>
                    <?php foreach ($fechas as $fecha): ?>
                        <option value="<?= e($fecha) ?>"><?= e(date('d/m/Y', strtotime($fecha))) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select"
                        data-filtro-tabla="#tablaAsistenciaDocentes" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- table-responsive: en tableta, si no entra, scrollea de costado.
         tabla-apilable: en celular cada fila se ve como tarjetita (usa data-label). -->
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaAsistenciaDocentes">
            <caption class="visually-hidden">Registro de asistencia del personal docente</caption>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Docente</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Observación</th>
                    <th scope="col">Registrado por</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $registro):
                    $nombreCompleto = $registro['apellido'] . ', ' . $registro['nombre'];
                    ?>
                    <tr data-fecha="<?= e($registro['fecha']) ?>" data-estado="<?= e($registro['estado']) ?>">
                        <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($registro['fecha']))) ?></td>
                        <td data-label="Documento"><?= e($registro['documento']) ?></td>
                        <td data-label="Docente" class="fw-semibold"><?= e($nombreCompleto) ?></td>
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
                    <td colspan="6"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay registros que coincidan con los filtros.</td>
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
