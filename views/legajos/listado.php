<?php
/**
 * =====================================================================
 * SGEI – views/legajos/listado.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * LEGAJOS: documentación de cada persona, con vencimiento y estado.
 * Primero aparecen los vencidos y los que vencen en los próximos 30 días.
 * "Cargar documento" abre un modal para subir un archivo nuevo.
 *
 * Tablas usadas: legajos_documentos, personas
 *
 * Consulta que armará el profesor para reemplazar los datos de ejemplo:
 *   SELECT l.id, l.tipo_documento, l.ruta_archivo, l.fecha_carga,
 *          l.vencimiento, l.estado, p.apellido, p.nombre, p.documento
 *   FROM legajos_documentos l
 *   JOIN personas p ON p.id = l.persona_id
 *   ORDER BY (l.vencimiento IS NULL), l.vencimiento
 * =====================================================================
 */
$tituloPagina  = 'Legajos';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/legajos/listado.php';

// tipo_documento es VARCHAR en la base: lista fija acordada para todas las áreas
$tiposDocumento = ['DNI', 'Partida de nacimiento', 'Certificado analítico', 'Certificado de vacunas', 'Apto físico', 'Otro'];
$tonoEstado = ['Vigente' => 'estado-positivo', 'Pendiente' => 'estado-atencion', 'Vencido' => 'estado-negativo'];

// DATOS DE EJEMPLO (ruta_archivo es relativa a la carpeta uploads/)
$registros = [
    ['id' => 1, 'apellido' => 'Gómez',     'nombre' => 'Valentina', 'documento' => '00000005', 'tipo_documento' => 'Apto físico',            'ruta_archivo' => 'legajos/00000005_apto.pdf',     'fecha_carga' => '2025-10-02', 'vencimiento' => '2026-10-02', 'estado' => 'Vigente'],
    ['id' => 2, 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',     'documento' => '00000004', 'tipo_documento' => 'Certificado de vacunas', 'ruta_archivo' => 'legajos/00000004_vacunas.pdf',  'fecha_carga' => '2026-03-05', 'vencimiento' => null,         'estado' => 'Vigente'],
    ['id' => 3, 'apellido' => 'Sosa',      'nombre' => 'Martina',   'documento' => '00000007', 'tipo_documento' => 'Apto físico',            'ruta_archivo' => 'legajos/00000007_apto.pdf',     'fecha_carga' => '2025-08-20', 'vencimiento' => '2026-08-20', 'estado' => 'Vencido'],
    ['id' => 4, 'apellido' => 'Benítez',   'nombre' => 'Lautaro',   'documento' => '00000008', 'tipo_documento' => 'Certificado analítico',  'ruta_archivo' => 'legajos/00000008_analitico.pdf','fecha_carga' => '2026-09-01', 'vencimiento' => null,         'estado' => 'Pendiente'],
    ['id' => 5, 'apellido' => 'Peralta',   'nombre' => 'Camila',    'documento' => 'AB123456', 'tipo_documento' => 'DNI',                    'ruta_archivo' => 'legajos/AB123456_pasaporte.jpg','fecha_carga' => '2026-03-02', 'vencimiento' => '2026-10-15', 'estado' => 'Vigente'],
    ['id' => 6, 'apellido' => 'Ríos',      'nombre' => 'Joaquín',   'documento' => '00000010', 'tipo_documento' => 'Partida de nacimiento',  'ruta_archivo' => 'legajos/00000010_partida.pdf',  'fecha_carga' => '2024-02-26', 'vencimiento' => null,         'estado' => 'Vigente'],
    ['id' => 7, 'apellido' => 'Ramírez',   'nombre' => 'Carlos',    'documento' => '00000012', 'tipo_documento' => 'Apto físico',            'ruta_archivo' => 'legajos/00000012_apto.pdf',     'fecha_carga' => '2025-09-10', 'vencimiento' => '2026-09-10', 'estado' => 'Vencido'],
];
$personas = [11 => 'Gómez, Valentina – 00000005', 101 => 'Fernández, Ezequiel – 00000004', 14 => 'Sosa, Martina – 00000007', 15 => 'Benítez, Lautaro – 00000008', 201 => 'Ramírez, Carlos – 00000012'];

// Orden: primero los que tienen vencimiento (el más próximo arriba), después los que no vencen
usort($registros, function ($a, $b) {
    if ($a['vencimiento'] === $b['vencimiento']) return 0;
    if ($a['vencimiento'] === null) return 1;
    if ($b['vencimiento'] === null) return -1;
    return strcmp($a['vencimiento'], $b['vencimiento']);
});

$hoy = date('Y-m-d');
$en30Dias = date('Y-m-d', strtotime('+30 days'));
$cantidad = array_fill_keys(array_keys($tonoEstado), 0);
foreach ($registros as $r) {
    $cantidad[$r['estado']]++;
}
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Legajos</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Legajos</h1>
        <p class="sgei-subtitulo">Documentación de alumnos y personal. Arriba, lo vencido y lo que vence en los próximos 30 días.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalCargar">
            <i class="bi bi-upload" aria-hidden="true"></i> Cargar documento
        </button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó):</strong> <?= e($recibido['tipo_documento'] ?? '') ?></div>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-check-circle"></i></span>
            <div><span class="sgei-dato__numero"><?= $cantidad['Vigente'] ?></span><span class="sgei-dato__texto">Vigentes</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-hourglass-split"></i></span>
            <div><span class="sgei-dato__numero"><?= $cantidad['Pendiente'] ?></span><span class="sgei-dato__texto">Pendientes</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--oscuro">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-folder-x"></i></span>
            <div><span class="sgei-dato__numero"><?= $cantidad['Vencido'] ?></span><span class="sgei-dato__texto">Vencidos</span></div>
        </div>
    </div>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-folder2-open" aria-hidden="true"></i>
        <h2 id="tituloTabla">Documentación</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaLegajos"><?= count($registros) ?></span> documentos</span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-md-8">
                <label for="buscarLegajo" class="visually-hidden">Buscar por persona, documento o tipo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscarLegajo" class="form-control" placeholder="Buscar por persona, documento o tipo…" data-filtro-tabla="#tablaLegajos">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaLegajos" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaLegajos">
            <caption class="visually-hidden">Documentación de legajos</caption>
            <thead>
                <tr>
                    <th scope="col">Persona</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Carga</th>
                    <th scope="col">Vencimiento</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Archivo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $fila):
                    $venceProximo = $fila['vencimiento'] !== null && $fila['vencimiento'] >= $hoy && $fila['vencimiento'] <= $en30Dias;
                    ?>
                    <tr data-estado="<?= e($fila['estado']) ?>">
                        <td data-label="Persona" class="fw-semibold"><?= e($fila['apellido'] . ', ' . $fila['nombre']) ?></td>
                        <td data-label="Documento"><?= e($fila['documento']) ?></td>
                        <td data-label="Tipo"><?= e($fila['tipo_documento']) ?></td>
                        <td data-label="Carga"><?= e(date('d/m/Y', strtotime($fila['fecha_carga']))) ?></td>
                        <td data-label="Vencimiento">
                            <?php if ($fila['vencimiento'] === null): ?>
                                <span class="text-body-secondary">No vence</span>
                            <?php else: ?>
                                <?= e(date('d/m/Y', strtotime($fila['vencimiento']))) ?>
                                <?php if ($venceProximo): ?><span class="badge-estado estado-atencion ms-1">Vence pronto</span><?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$fila['estado']]) ?>"><?= e($fila['estado']) ?></span></td>
                        <td data-label="Archivo" class="text-end">
                            <a href="<?= e(sgei_url('uploads/' . $fila['ruta_archivo'])) ?>" target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="<?= e(basename($fila['ruta_archivo'])) ?>">
                                <i class="bi bi-eye" aria-hidden="true"></i> Ver archivo
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden>
                    <td colspan="7"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay documentos que coincidan con los filtros.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">Datos de ejemplo · Los archivos se guardan en la carpeta uploads/ del servidor.</small></div>
</section>

<!-- ============ MODAL: CARGAR DOCUMENTO ============ -->
<div class="modal fade" id="modalCargar" tabindex="-1" aria-labelledby="tituloModalCargar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/legajos/listado.php')) ?>"
              enctype="multipart/form-data" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModalCargar">Cargar documento</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="persona_id" class="form-label requerido">Persona</label>
                    <select id="persona_id" name="persona_id" class="form-select" required>
                        <option value="">Elegí la persona…</option>
                        <?php foreach ($personas as $pid => $texto): ?>
                            <option value="<?= (int) $pid ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí a quién pertenece el documento.</div>
                </div>
                <div class="mb-3">
                    <label for="tipo_documento" class="form-label requerido">Tipo de documento</label>
                    <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                        <option value="">Elegí un tipo…</option>
                        <?php foreach ($tiposDocumento as $tipo): ?>
                            <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí el tipo de documento.</div>
                </div>
                <div class="mb-3">
                    <label for="ruta_archivo" class="form-label requerido">Archivo</label>
                    <input type="file" id="ruta_archivo" name="ruta_archivo" class="form-control" accept=".pdf,.jpg,.png" required>
                    <div class="form-text">PDF, JPG o PNG.</div>
                    <div class="invalid-feedback">Elegí el archivo a subir.</div>
                </div>
                <div>
                    <label for="vencimiento" class="form-label">Vencimiento <small class="text-body-secondary">(opcional)</small></label>
                    <input type="date" id="vencimiento" name="vencimiento" class="form-control" min="<?= e($hoy) ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-upload" aria-hidden="true"></i> Cargar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
