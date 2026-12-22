<?php
/**
 * =====================================================================
 * SGEI – views/tramites/listado.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * CERTIFICADOS Y CONSTANCIAS: bandeja de trámites con su estado.
 * - "Nuevo trámite": modal con tipo, solicitante y alumno.
 * - "Actualizar": modal para cambiar estado, fecha de entrega y PDF.
 *
 * Tablas usadas: tramites, personas (alumno y solicitante)
 *
 * Consulta que armará el profesor para reemplazar los datos de ejemplo:
 *   SELECT t.id, t.tipo, t.estado, t.observaciones, t.fecha_solicitud,
 *          t.fecha_entrega, t.archivo_pdf,
 *          a.apellido AS alumno_apellido, a.nombre AS alumno_nombre,
 *          a.documento AS alumno_documento,
 *          s.apellido AS solicitante_apellido, s.nombre AS solicitante_nombre
 *   FROM tramites t
 *   JOIN personas s      ON s.id = t.solicitante_id
 *   LEFT JOIN personas a ON a.id = t.alumno_id
 *   ORDER BY t.fecha_solicitud DESC
 * =====================================================================
 */
$tituloPagina  = 'Certificados y constancias';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/tramites/listado.php';

// ENUM de la base (valores EXACTOS)
$tipos   = ['Certificado de alumno regular', 'Constancia de notas', 'Historial académico', 'Libre deuda', 'Constancia de estudio', 'Título'];
$tonoEstado = [
    'Solicitado' => 'estado-atencion',
    'En proceso' => 'estado-info',
    'Entregado'  => 'estado-positivo',
    'Rechazado'  => 'estado-negativo',
];
$iconoEstado = ['Solicitado' => 'bi-inbox', 'En proceso' => 'bi-hourglass-split', 'Entregado' => 'bi-check2-circle', 'Rechazado' => 'bi-x-circle'];

// DATOS DE EJEMPLO
$registros = [
    ['id' => 31, 'tipo' => 'Certificado de alumno regular', 'estado' => 'Solicitado', 'fecha_solicitud' => '2026-09-28 10:15', 'fecha_entrega' => null,               'archivo_pdf' => null,                      'alumno_apellido' => 'Fernández', 'alumno_nombre' => 'Ezequiel',     'alumno_documento' => '00000004', 'solicitante_apellido' => 'Fernández', 'solicitante_nombre' => 'María',   'observaciones' => 'Para presentar en ANSES.'],
    ['id' => 30, 'tipo' => 'Constancia de notas',           'estado' => 'En proceso', 'fecha_solicitud' => '2026-09-26 09:40', 'fecha_entrega' => null,               'archivo_pdf' => null,                      'alumno_apellido' => 'Gómez',     'alumno_nombre' => 'Valentina', 'alumno_documento' => '00000005', 'solicitante_apellido' => 'Gómez',     'solicitante_nombre' => 'Roberto', 'observaciones' => ''],
    ['id' => 29, 'tipo' => 'Libre deuda',                   'estado' => 'Entregado',  'fecha_solicitud' => '2026-09-22 11:05', 'fecha_entrega' => '2026-09-24 12:00', 'archivo_pdf' => 'libre_deuda_29.pdf',      'alumno_apellido' => 'Benítez',   'alumno_nombre' => 'Lautaro',   'alumno_documento' => '00000008', 'solicitante_apellido' => 'Benítez',   'solicitante_nombre' => 'Lautaro', 'observaciones' => 'Pase a otra escuela.'],
    ['id' => 28, 'tipo' => 'Historial académico',           'estado' => 'Entregado',  'fecha_solicitud' => '2026-09-18 08:30', 'fecha_entrega' => '2026-09-23 10:00', 'archivo_pdf' => 'historial_28.pdf',        'alumno_apellido' => 'Benítez',   'alumno_nombre' => 'Lautaro',   'alumno_documento' => '00000008', 'solicitante_apellido' => 'Benítez',   'solicitante_nombre' => 'Lautaro', 'observaciones' => ''],
    ['id' => 27, 'tipo' => 'Constancia de estudio',         'estado' => 'Rechazado',  'fecha_solicitud' => '2026-09-15 14:20', 'fecha_entrega' => null,               'archivo_pdf' => null,                      'alumno_apellido' => 'Medina',    'alumno_nombre' => 'Benjamín',  'alumno_documento' => '00000009', 'solicitante_apellido' => 'Medina',    'solicitante_nombre' => 'Jorge',   'observaciones' => 'La matrícula está dada de baja.'],
    ['id' => 26, 'tipo' => 'Título',                        'estado' => 'En proceso', 'fecha_solicitud' => '2026-09-10 09:00', 'fecha_entrega' => null,               'archivo_pdf' => null,                      'alumno_apellido' => 'Ríos',      'alumno_nombre' => 'Joaquín',   'alumno_documento' => '00000010', 'solicitante_apellido' => 'Ríos',      'solicitante_nombre' => 'Joaquín', 'observaciones' => 'Falta firma de dirección.'],
    ['id' => 25, 'tipo' => 'Certificado de alumno regular', 'estado' => 'Solicitado', 'fecha_solicitud' => '2026-09-29 08:10', 'fecha_entrega' => null,               'archivo_pdf' => null,                      'alumno_apellido' => 'Sosa',      'alumno_nombre' => 'Martina',   'alumno_documento' => '00000007', 'solicitante_apellido' => 'Sosa',      'solicitante_nombre' => 'Claudia', 'observaciones' => ''],
];

// Selects de ejemplo del modal "Nuevo trámite"
$alumnos      = [101 => 'Fernández, Ezequiel (2A)', 11 => 'Gómez, Valentina (1A)', 14 => 'Sosa, Martina (1B)', 18 => 'Ríos, Joaquín (3A)'];
$solicitantes = [101 => 'Fernández, Ezequiel (alumno)', 301 => 'Fernández, María (madre)', 302 => 'Gómez, Roberto (padre)', 303 => 'Sosa, Claudia (madre)'];

$porEstado = array_fill_keys(array_keys($tonoEstado), 0);
foreach ($registros as $r) {
    $porEstado[$r['estado']]++;
}
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Certificados y constancias</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Certificados y constancias</h1>
        <p class="sgei-subtitulo">Trámites pedidos por alumnos y familias, con su estado y la fecha de entrega.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNuevo">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Nuevo trámite
        </button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó).</strong>
            <?= isset($recibido['tipo']) ? 'Nuevo trámite: ' . e($recibido['tipo']) : 'Trámite N° ' . e($recibido['id'] ?? '') . ' → ' . e($recibido['estado'] ?? '') ?></div>
    </div>
<?php endif; ?>

<!-- Una tarjeta por estado -->
<div class="row g-3 mb-4">
    <?php foreach ($porEstado as $estado => $cantidad): ?>
        <div class="col-6 col-xl-3">
            <div class="sgei-dato <?= $estado === 'Solicitado' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($iconoEstado[$estado]) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $cantidad ?></span><span class="sgei-dato__texto"><?= e($estado) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
        <h2 id="tituloTabla">Trámites</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaTramites"><?= count($registros) ?></span> trámites</span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-lg-5">
                <label for="buscarTramite" class="visually-hidden">Buscar por alumno, solicitante o documento</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscarTramite" class="form-control" placeholder="Buscar por alumno, solicitante o documento…" data-filtro-tabla="#tablaTramites">
                </div>
            </div>
            <div class="col-12 col-sm-7 col-lg-4">
                <label for="filtroTipo" class="visually-hidden">Filtrar por tipo</label>
                <select id="filtroTipo" class="form-select" data-filtro-tabla="#tablaTramites" data-filtro-campo="tipo">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-5 col-lg-3">
                <label for="filtroEstado" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaTramites" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaTramites">
            <caption class="visually-hidden">Trámites de certificados y constancias</caption>
            <thead>
                <tr>
                    <th scope="col">N°</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Alumno</th>
                    <th scope="col">Solicitante</th>
                    <th scope="col">Solicitado</th>
                    <th scope="col">Entregado</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $fila): ?>
                    <tr data-tipo="<?= e($fila['tipo']) ?>" data-estado="<?= e($fila['estado']) ?>">
                        <td data-label="N°"><?= (int) $fila['id'] ?></td>
                        <td data-label="Tipo" class="fw-semibold"><?= e($fila['tipo']) ?></td>
                        <td data-label="Alumno"><?= e($fila['alumno_apellido'] . ', ' . $fila['alumno_nombre']) ?><br><small class="text-body-secondary">DNI <?= e($fila['alumno_documento']) ?></small></td>
                        <td data-label="Solicitante"><?= e($fila['solicitante_apellido'] . ', ' . $fila['solicitante_nombre']) ?></td>
                        <td data-label="Solicitado"><?= e(date('d/m/Y', strtotime($fila['fecha_solicitud']))) ?></td>
                        <td data-label="Entregado"><?= $fila['fecha_entrega'] ? e(date('d/m/Y', strtotime($fila['fecha_entrega']))) : '<span class="text-body-secondary">—</span>' ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$fila['estado']]) ?>"><?= e($fila['estado']) ?></span></td>
                        <td data-label="Acciones" class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-actualizar"
                                    data-bs-toggle="modal" data-bs-target="#modalActualizar"
                                    data-id="<?= (int) $fila['id'] ?>" data-estado="<?= e($fila['estado']) ?>"
                                    data-detalle="<?= e($fila['tipo'] . ' – ' . $fila['alumno_apellido'] . ', ' . $fila['alumno_nombre']) ?>">
                                <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Actualizar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden>
                    <td colspan="8"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay trámites que coincidan con los filtros.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">Datos de ejemplo · El PDF se adjunta al pasar el trámite a "Entregado".</small></div>
</section>

<!-- ============ MODAL: NUEVO TRÁMITE ============ -->
<div class="modal fade" id="modalNuevo" tabindex="-1" aria-labelledby="tituloModalNuevo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/tramites/listado.php')) ?>" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModalNuevo">Nuevo trámite</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="tipo" class="form-label requerido">Tipo de trámite</label>
                    <select id="tipo" name="tipo" class="form-select" required>
                        <option value="">Elegí un tipo…</option>
                        <?php foreach ($tipos as $tipo): ?>
                            <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí el tipo de trámite.</div>
                </div>
                <div class="mb-3">
                    <label for="solicitante_id" class="form-label requerido">Quién lo solicita</label>
                    <select id="solicitante_id" name="solicitante_id" class="form-select" required>
                        <option value="">Elegí el solicitante…</option>
                        <?php foreach ($solicitantes as $sid => $texto): ?>
                            <option value="<?= (int) $sid ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí quién pide el trámite.</div>
                </div>
                <div class="mb-3">
                    <label for="alumno_id" class="form-label requerido">Alumno</label>
                    <select id="alumno_id" name="alumno_id" class="form-select" required>
                        <option value="">Elegí el alumno…</option>
                        <?php foreach ($alumnos as $aid => $texto): ?>
                            <option value="<?= (int) $aid ?>"><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí el alumno.</div>
                </div>
                <div>
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="2" placeholder="Ej: para presentar en ANSES"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Registrar trámite</button>
            </div>
        </form>
    </div>
</div>

<!-- ============ MODAL: ACTUALIZAR ESTADO ============ -->
<div class="modal fade" id="modalActualizar" tabindex="-1" aria-labelledby="tituloModalActualizar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/tramites/listado.php')) ?>"
              enctype="multipart/form-data" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="tituloModalActualizar">Actualizar trámite</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="actualizarId" value="">
                <p class="small text-body-secondary" id="actualizarDetalle"></p>
                <div class="mb-3">
                    <label for="estado" class="form-label requerido">Estado</label>
                    <select id="estado" name="estado" class="form-select" required>
                        <?php foreach (array_keys($tonoEstado) as $estado): ?>
                            <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="fecha_entrega" class="form-label">Fecha y hora de entrega</label>
                    <input type="datetime-local" id="fecha_entrega" name="fecha_entrega" class="form-control">
                </div>
                <div>
                    <label for="archivo_pdf" class="form-label">Archivo PDF del certificado</label>
                    <input type="file" id="archivo_pdf" name="archivo_pdf" class="form-control" accept=".pdf">
                    <div class="form-text">Solo archivos .pdf</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
/* Carga en el modal "Actualizar" los datos del trámite elegido */
document.querySelectorAll('.btn-actualizar').forEach((boton) => {
    boton.addEventListener('click', () => {
        document.getElementById('actualizarId').value = boton.dataset.id;
        document.getElementById('actualizarDetalle').textContent = 'Trámite N° ' + boton.dataset.id + ': ' + boton.dataset.detalle;
        document.getElementById('estado').value = boton.dataset.estado;
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
