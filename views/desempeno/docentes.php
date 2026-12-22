<?php
/**
 * =====================================================================
 * SGEI – views/desempeno/docentes.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * DESEMPEÑO Y CONFLICTOS DOCENTES: informes por docente con su tipo y
 * estado. "Nuevo informe" y "Actualizar estado" abren un modal.
 *
 * Tablas usadas: informes_desempeno, personas
 *
 * Consulta que armará el profesor:
 *   SELECT i.id, i.tipo, i.descripcion, i.fecha, i.estado,
 *          d.apellido AS docente_apellido, d.nombre AS docente_nombre,
 *          r.apellido AS registrado_apellido
 *   FROM informes_desempeno i
 *   JOIN personas d      ON d.id = i.docente_persona_id
 *   LEFT JOIN personas r ON r.id = i.registrado_por
 *   ORDER BY i.fecha DESC
 * =====================================================================
 */
$tituloPagina  = 'Desempeño docente';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/desempeno/docentes.php';

// ENUM de la base
$tipos      = ['Desempeño', 'Conflicto', 'Observación positiva', 'Amonestación'];
$tonoEstado = ['Abierto' => 'estado-atencion', 'En seguimiento' => 'estado-info', 'Cerrado' => 'estado-neutro'];
$docentes   = [201 => 'Giménez, Laura', 202 => 'Serrano, Pablo', 203 => 'Roldán, Ana', 204 => 'Quinteros, Jorge', 205 => 'Vega, Analía'];

// DATOS DE EJEMPLO
$registros = [
    ['id' => 14, 'docente' => 'Quinteros, Jorge', 'tipo' => 'Conflicto',            'descripcion' => 'Reclamo de familias por falta de devolución de trabajos prácticos.', 'fecha' => '2026-09-24', 'estado' => 'Abierto',        'registrado' => 'Arrieta, Horacio'],
    ['id' => 13, 'docente' => 'Giménez, Laura',   'tipo' => 'Observación positiva', 'descripcion' => 'Muy buena organización de la feria de ciencias.',                   'fecha' => '2026-09-20', 'estado' => 'Cerrado',        'registrado' => 'Arrieta, Horacio'],
    ['id' => 12, 'docente' => 'Serrano, Pablo',   'tipo' => 'Desempeño',            'descripcion' => 'Observación de clase: buen manejo del grupo, mejorar planificación.', 'fecha' => '2026-09-12', 'estado' => 'En seguimiento', 'registrado' => 'Arrieta, Horacio'],
    ['id' => 11, 'docente' => 'Quinteros, Jorge', 'tipo' => 'Amonestación',         'descripcion' => 'Tercera ausencia sin aviso en el mes.',                             'fecha' => '2026-09-05', 'estado' => 'En seguimiento', 'registrado' => 'Arrieta, Horacio'],
    ['id' => 10, 'docente' => 'Vega, Analía',     'tipo' => 'Desempeño',            'descripcion' => 'Entrega de planificaciones completa y a término.',                  'fecha' => '2026-08-28', 'estado' => 'Cerrado',        'registrado' => 'Arrieta, Horacio'],
    ['id' => 9,  'docente' => 'Roldán, Ana',      'tipo' => 'Conflicto',            'descripcion' => 'Diferencia con un grupo de 3A por criterios de evaluación.',         'fecha' => '2026-08-19', 'estado' => 'Abierto',        'registrado' => 'Arrieta, Horacio'],
];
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
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Desempeño docente</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Desempeño y conflictos docentes</h1>
        <p class="sgei-subtitulo">Informes de desempeño, observaciones y conflictos con su seguimiento.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalNuevo"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nuevo informe</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó).</strong></div></div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php $icono = ['Abierto' => 'bi-folder2-open', 'En seguimiento' => 'bi-eye', 'Cerrado' => 'bi-folder-check'];
    foreach ($porEstado as $estado => $cantidad): ?>
        <div class="col-12 col-sm-4">
            <div class="sgei-dato <?= $estado === 'Abierto' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($icono[$estado]) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $cantidad ?></span><span class="sgei-dato__texto"><?= e($estado) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-clipboard-data" aria-hidden="true"></i>
        <h2 id="tituloTabla">Informes</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaInformes"><?= count($registros) ?></span></span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-md-6"><label for="buscar" class="visually-hidden">Buscar</label>
                <input type="search" id="buscar" class="form-control" placeholder="Buscar docente o texto…" data-filtro-tabla="#tablaInformes"></div>
            <div class="col-6 col-md-3"><label for="filtroTipo" class="visually-hidden">Tipo</label>
                <select id="filtroTipo" class="form-select" data-filtro-tabla="#tablaInformes" data-filtro-campo="tipo">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-6 col-md-3"><label for="filtroEstado" class="visually-hidden">Estado</label>
                <select id="filtroEstado" class="form-select" data-filtro-tabla="#tablaInformes" data-filtro-campo="estado">
                    <option value="">Todos los estados</option>
                    <?php foreach (array_keys($tonoEstado) as $es): ?><option value="<?= e($es) ?>"><?= e($es) ?></option><?php endforeach; ?>
                </select></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaInformes">
            <caption class="visually-hidden">Informes de desempeño docente</caption>
            <thead><tr><th scope="col">Fecha</th><th scope="col">Docente</th><th scope="col">Tipo</th><th scope="col">Descripción</th><th scope="col">Estado</th><th scope="col" class="text-end">Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $f): ?>
                    <tr data-tipo="<?= e($f['tipo']) ?>" data-estado="<?= e($f['estado']) ?>">
                        <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($f['fecha']))) ?></td>
                        <td data-label="Docente" class="fw-semibold"><?= e($f['docente']) ?></td>
                        <td data-label="Tipo"><?= e($f['tipo']) ?></td>
                        <td data-label="Descripción"><?= e($f['descripcion']) ?><br><small class="text-body-secondary">Registró: <?= e($f['registrado']) ?></small></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$f['estado']]) ?>"><?= e($f['estado']) ?></span></td>
                        <td data-label="Acciones" class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-estado" data-bs-toggle="modal" data-bs-target="#modalEstado"
                                    data-id="<?= (int) $f['id'] ?>" data-actual="<?= e($f['estado']) ?>" data-docente="<?= e($f['docente']) ?>">
                                <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Actualizar estado
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="6"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay informes con esos filtros.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalNuevo" tabindex="-1" aria-labelledby="tituloNuevo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/desempeno/docentes.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloNuevo">Nuevo informe</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label for="docente_persona_id" class="form-label requerido">Docente</label>
                    <select id="docente_persona_id" name="docente_persona_id" class="form-select" required>
                        <option value="">Elegí un docente…</option>
                        <?php foreach ($docentes as $id => $n): ?><option value="<?= (int) $id ?>"><?= e($n) ?></option><?php endforeach; ?>
                    </select><div class="invalid-feedback">Elegí el docente.</div></div>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-sm-7"><label for="tipo" class="form-label requerido">Tipo</label>
                        <select id="tipo" name="tipo" class="form-select" required>
                            <option value="">Elegí…</option>
                            <?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
                        </select><div class="invalid-feedback">Elegí el tipo.</div></div>
                    <div class="col-12 col-sm-5"><label for="fecha" class="form-label requerido">Fecha</label>
                        <input type="date" id="fecha" name="fecha" class="form-control" required max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
                        <div class="invalid-feedback">La fecha no puede ser futura.</div></div>
                </div>
                <div><label for="descripcion" class="form-label requerido">Descripción</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback">Describí la situación.</div></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEstado" tabindex="-1" aria-labelledby="tituloEstado" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/desempeno/docentes.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloEstado">Actualizar estado</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="estadoId">
                <p id="estadoDocente" class="fw-semibold"></p>
                <label for="estado" class="form-label requerido">Nuevo estado</label>
                <select id="estado" name="estado" class="form-select" required>
                    <?php foreach (array_keys($tonoEstado) as $es): ?><option value="<?= e($es) ?>"><?= e($es) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-estado').forEach((b) => b.addEventListener('click', () => {
    document.getElementById('estadoId').value = b.dataset.id;
    document.getElementById('estadoDocente').textContent = 'Informe N° ' + b.dataset.id + ' – ' + b.dataset.docente;
    document.getElementById('estado').value = b.dataset.actual;
}));
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
