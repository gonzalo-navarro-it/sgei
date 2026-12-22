<?php
/**
 * =====================================================================
 * SGEI – views/legajos/control.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * DOCUMENTACIÓN AL DÍA: documentación de los alumnos de sus divisiones,
 * con Vencido y Pendiente primero. Solo lectura (la carga la hace
 * Administrativo en views/legajos/listado.php).
 *
 * Tablas usadas: legajos_documentos, personas, matriculas, divisiones
 * =====================================================================
 */
$tituloPagina  = 'Documentación al día';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/legajos/control.php';

$tonoEstado = ['Vencido' => 'estado-negativo', 'Pendiente' => 'estado-atencion', 'Vigente' => 'estado-positivo'];
$orden = ['Vencido' => 0, 'Pendiente' => 1, 'Vigente' => 2];

// DATOS DE EJEMPLO
$registros = [
    ['apellido' => 'Gómez',     'nombre' => 'Valentina', 'documento' => '00000005', 'division' => '1A', 'tipo_documento' => 'Apto físico',            'vencimiento' => '2026-10-02', 'estado' => 'Vigente'],
    ['apellido' => 'Sosa',      'nombre' => 'Martina',   'documento' => '00000007', 'division' => '1B', 'tipo_documento' => 'Apto físico',            'vencimiento' => '2026-08-20', 'estado' => 'Vencido'],
    ['apellido' => 'López',     'nombre' => 'Mateo',     'documento' => '00000023', 'division' => '1A', 'tipo_documento' => 'Certificado de vacunas', 'vencimiento' => null,         'estado' => 'Pendiente'],
    ['apellido' => 'Peralta',   'nombre' => 'Camila',    'documento' => 'AB123456', 'division' => '1B', 'tipo_documento' => 'DNI',                    'vencimiento' => '2026-10-15', 'estado' => 'Vigente'],
    ['apellido' => 'Paz',       'nombre' => 'Bruno',     'documento' => '00000024', 'division' => '1A', 'tipo_documento' => 'Partida de nacimiento',  'vencimiento' => null,         'estado' => 'Pendiente'],
    ['apellido' => 'Fernández', 'nombre' => 'Sofía',     'documento' => '00000006', 'division' => '1B', 'tipo_documento' => 'Apto físico',            'vencimiento' => '2026-09-01', 'estado' => 'Vencido'],
];
usort($registros, fn($a, $b) => $orden[$a['estado']] <=> $orden[$b['estado']]);
$cuenta = array_fill_keys(array_keys($tonoEstado), 0);
foreach ($registros as $r) {
    $cuenta[$r['estado']]++;
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Documentación al día</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Documentación al día</h1>
        <p class="sgei-subtitulo">Qué documentos les faltan o vencieron a tus alumnos. Solo lectura.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cuenta as $estado => $n): ?>
        <div class="col-12 col-sm-4">
            <div class="sgei-dato <?= $estado === 'Vencido' ? 'sgei-dato--oscuro' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= $estado === 'Vencido' ? 'bi-folder-x' : ($estado === 'Pendiente' ? 'bi-hourglass-split' : 'bi-folder-check') ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $n ?></span><span class="sgei-dato__texto"><?= e($estado === 'Vigente' ? 'Vigentes' : ($estado === 'Pendiente' ? 'Pendientes' : 'Vencidos')) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header"><i class="bi bi-folder-check" aria-hidden="true"></i><h2 id="tituloTabla">Documentación de 1A y 1B</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaDocs"><?= count($registros) ?></span></span></div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-sm-6"><label for="filtroEstado" class="visually-hidden">Estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaDocs" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $es): ?><option value="<?= e($es) ?>"><?= e($es) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-12 col-sm-6"><label for="filtroDivision" class="visually-hidden">División</label>
                <select id="filtroDivision" class="form-select" data-filtro-tabla="#tablaDocs" data-filtro-campo="division">
                    <option value="">Todas las divisiones</option><option value="1A">1A</option><option value="1B">1B</option>
                </select></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaDocs">
            <caption class="visually-hidden">Documentación de los alumnos</caption>
            <thead><tr><th scope="col">Alumno</th><th scope="col">División</th><th scope="col">Documento</th><th scope="col">Vencimiento</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $f): ?>
                    <tr data-estado="<?= e($f['estado']) ?>" data-division="<?= e($f['division']) ?>">
                        <td data-label="Alumno" class="fw-semibold"><?= e($f['apellido'] . ', ' . $f['nombre']) ?><br><small class="text-body-secondary fw-normal"><?= e($f['documento']) ?></small></td>
                        <td data-label="División"><?= e($f['division']) ?></td>
                        <td data-label="Documento"><?= e($f['tipo_documento']) ?></td>
                        <td data-label="Vencimiento"><?= $f['vencimiento'] ? e(date('d/m/Y', strtotime($f['vencimiento']))) : '<span class="text-body-secondary">—</span>' ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$f['estado']]) ?>"><?= e($f['estado']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="5">No hay documentos con esos filtros.</td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">Para cargar o actualizar documentos, avisá a Administración.</small></div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
