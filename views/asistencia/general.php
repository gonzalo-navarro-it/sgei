<?php
/**
 * =====================================================================
 * SGEI – views/asistencia/general.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * ASISTENCIAS (alumnos y docentes): dos pestañas, cada una con resumen
 * y tabla filtrable por fecha y estado. Solo consulta.
 *
 * Tablas usadas: asistencias_alumnos, asistencias_docentes, matriculas,
 *                divisiones, personas
 *
 * Consultas que armará el profesor:
 *   Alumnos:  SELECT a.fecha, a.estado, p.apellido, p.nombre, d.codigo AS division
 *             FROM asistencias_alumnos a
 *             JOIN matriculas m ON m.id = a.matricula_id
 *             JOIN personas p ON p.id = m.alumno_persona_id
 *             JOIN divisiones d ON d.id = m.division_id
 *   Docentes: SELECT a.fecha, a.estado, a.observacion, p.apellido, p.nombre
 *             FROM asistencias_docentes a JOIN personas p ON p.id = a.docente_persona_id
 * =====================================================================
 */
$tituloPagina  = 'Asistencias';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/asistencia/general.php';

$tonoEstado = ['Presente' => 'estado-positivo', 'Tarde' => 'estado-atencion', 'Justificado' => 'estado-info', 'Licencia' => 'estado-neutro', 'Ausente' => 'estado-negativo'];

// DATOS DE EJEMPLO
$alumnos = [
    ['fecha' => '2026-09-25', 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'division' => '1A', 'estado' => 'Presente'],
    ['fecha' => '2026-09-25', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'division' => '2A', 'estado' => 'Tarde'],
    ['fecha' => '2026-09-25', 'apellido' => 'Sosa',      'nombre' => 'Martina',   'division' => '1B', 'estado' => 'Ausente'],
    ['fecha' => '2026-09-25', 'apellido' => 'Peralta',   'nombre' => 'Camila',    'division' => '1B', 'estado' => 'Presente'],
    ['fecha' => '2026-09-24', 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'division' => '2A', 'estado' => 'Justificado'],
    ['fecha' => '2026-09-24', 'apellido' => 'Ríos',      'nombre' => 'Joaquín',   'division' => '3A', 'estado' => 'Licencia'],
    ['fecha' => '2026-09-24', 'apellido' => 'Fernández', 'nombre' => 'Sofía',     'division' => '1B', 'estado' => 'Presente'],
];
$docentes = [
    ['fecha' => '2026-09-25', 'apellido' => 'Giménez',   'nombre' => 'Laura',  'estado' => 'Presente',    'observacion' => ''],
    ['fecha' => '2026-09-25', 'apellido' => 'Serrano',   'nombre' => 'Pablo',  'estado' => 'Tarde',       'observacion' => 'Llegó 8:40.'],
    ['fecha' => '2026-09-25', 'apellido' => 'Quinteros', 'nombre' => 'Jorge',  'estado' => 'Ausente',     'observacion' => 'Sin aviso.'],
    ['fecha' => '2026-09-24', 'apellido' => 'Roldán',    'nombre' => 'Ana',    'estado' => 'Licencia',    'observacion' => 'Licencia por estudio.'],
    ['fecha' => '2026-09-24', 'apellido' => 'Vega',      'nombre' => 'Analía', 'estado' => 'Justificado', 'observacion' => 'Certificado médico.'],
    ['fecha' => '2026-09-24', 'apellido' => 'Giménez',   'nombre' => 'Laura',  'estado' => 'Presente',    'observacion' => ''],
];

$resumen = function (array $filas) use ($tonoEstado): array {
    $c = array_fill_keys(array_keys($tonoEstado), 0);
    foreach ($filas as $f) {
        $c[$f['estado']]++;
    }
    $total = max(1, count($filas));
    return ['cuenta' => $c, 'pct' => (int) round(($c['Presente'] + $c['Tarde']) * 100 / $total)];
};
$pestanias = [
    'alumnos'  => ['titulo' => 'Alumnos',  'icono' => 'bi-mortarboard',  'filas' => $alumnos,  'resumen' => $resumen($alumnos)],
    'docentes' => ['titulo' => 'Docentes', 'icono' => 'bi-person-badge', 'filas' => $docentes, 'resumen' => $resumen($docentes)],
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asistencias</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asistencias</h1>
        <p class="sgei-subtitulo">Asistencia de alumnos y docentes de toda la escuela.</p>
    </div>
</div>

<ul class="nav nav-tabs mb-3" role="tablist">
    <?php $primera = true; foreach ($pestanias as $clave => $p): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $primera ? 'active' : '' ?>" id="tab-<?= e($clave) ?>" data-bs-toggle="tab"
                    data-bs-target="#panel-<?= e($clave) ?>" type="button" role="tab"
                    aria-controls="panel-<?= e($clave) ?>" aria-selected="<?= $primera ? 'true' : 'false' ?>">
                <i class="bi <?= e($p['icono']) ?>" aria-hidden="true"></i> <?= e($p['titulo']) ?>
            </button>
        </li>
    <?php $primera = false; endforeach; ?>
</ul>

<div class="tab-content">
    <?php $primera = true; foreach ($pestanias as $clave => $p):
        $idTabla = 'tabla' . ucfirst($clave);
        $fechas = array_values(array_unique(array_column($p['filas'], 'fecha')));
        rsort($fechas);
        ?>
        <div class="tab-pane fade <?= $primera ? 'show active' : '' ?>" id="panel-<?= e($clave) ?>" role="tabpanel" aria-labelledby="tab-<?= e($clave) ?>" tabindex="0">
            <div class="row g-3 mb-3">
                <div class="col-6 col-xl-3">
                    <div class="sgei-dato">
                        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-percent"></i></span>
                        <div><span class="sgei-dato__numero"><?= $p['resumen']['pct'] ?> %</span><span class="sgei-dato__texto">Asistencia</span></div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="sgei-dato sgei-dato--blanco">
                        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-person-x"></i></span>
                        <div><span class="sgei-dato__numero"><?= $p['resumen']['cuenta']['Ausente'] ?></span><span class="sgei-dato__texto">Ausentes</span></div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="sgei-dato sgei-dato--blanco">
                        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-alarm"></i></span>
                        <div><span class="sgei-dato__numero"><?= $p['resumen']['cuenta']['Tarde'] ?></span><span class="sgei-dato__texto">Tardanzas</span></div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="sgei-dato sgei-dato--blanco">
                        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-file-earmark-medical"></i></span>
                        <div><span class="sgei-dato__numero"><?= $p['resumen']['cuenta']['Justificado'] + $p['resumen']['cuenta']['Licencia'] ?></span><span class="sgei-dato__texto">Justificadas y licencias</span></div>
                    </div>
                </div>
            </div>

            <section class="card" aria-labelledby="titulo-<?= e($clave) ?>">
                <div class="card-header">
                    <i class="bi <?= e($p['icono']) ?>" aria-hidden="true"></i>
                    <h2 id="titulo-<?= e($clave) ?>">Registro de <?= e(mb_strtolower($p['titulo'])) ?></h2>
                    <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#<?= e($idTabla) ?>"><?= count($p['filas']) ?></span></span>
                </div>
                <div class="card-body sgei-filtros border-bottom">
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label for="buscar-<?= e($clave) ?>" class="visually-hidden">Buscar</label>
                            <input type="search" id="buscar-<?= e($clave) ?>" class="form-control" placeholder="Buscar por nombre…" data-filtro-tabla="#<?= e($idTabla) ?>">
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="fecha-<?= e($clave) ?>" class="visually-hidden">Filtrar por fecha</label>
                            <select id="fecha-<?= e($clave) ?>" class="form-select" data-filtro-tabla="#<?= e($idTabla) ?>" data-filtro-campo="fecha">
                                <option value="">Todas las fechas</option>
                                <?php foreach ($fechas as $f): ?>
                                    <option value="<?= e($f) ?>"><?= e(date('d/m/Y', strtotime($f))) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="estado-<?= e($clave) ?>" class="visually-hidden">Filtrar por estado</label>
                            <select id="estado-<?= e($clave) ?>" class="form-select" data-filtro-tabla="#<?= e($idTabla) ?>" data-filtro-campo="estado">
                                <option value="">Todos los estados</option>
                                <?php foreach (array_keys($tonoEstado) as $estado): ?>
                                    <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sgei tabla-apilable" id="<?= e($idTabla) ?>">
                        <caption class="visually-hidden">Asistencia de <?= e(mb_strtolower($p['titulo'])) ?></caption>
                        <thead>
                            <tr>
                                <th scope="col">Fecha</th>
                                <th scope="col"><?= $clave === 'alumnos' ? 'Alumno' : 'Docente' ?></th>
                                <th scope="col"><?= $clave === 'alumnos' ? 'División' : 'Observación' ?></th>
                                <th scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($p['filas'] as $f): ?>
                                <tr data-fecha="<?= e($f['fecha']) ?>" data-estado="<?= e($f['estado']) ?>">
                                    <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($f['fecha']))) ?></td>
                                    <td data-label="<?= $clave === 'alumnos' ? 'Alumno' : 'Docente' ?>" class="fw-semibold"><?= e($f['apellido'] . ', ' . $f['nombre']) ?></td>
                                    <?php if ($clave === 'alumnos'): ?>
                                        <td data-label="División"><?= e($f['division']) ?></td>
                                    <?php else: ?>
                                        <td data-label="Observación"><?= $f['observacion'] !== '' ? e($f['observacion']) : '<span class="text-body-secondary">—</span>' ?></td>
                                    <?php endif; ?>
                                    <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$f['estado']]) ?>"><?= e($f['estado']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="fila-sin-resultados" hidden><td colspan="4"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay registros con esos filtros.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    <?php $primera = false; endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
