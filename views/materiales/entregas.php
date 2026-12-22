<?php
/**
 * =====================================================================
 * SGEI – views/materiales/entregas.php  (ROL: preceptor)
 * ---------------------------------------------------------------------
 * MATERIALES ENTREGADOS: fotocopias, útiles y otros materiales dados a
 * cada alumno. Filtros por tipo y por alumno; "Registrar entrega" abre
 * un modal (alumno, descripción, tipo, cantidad mínima 1).
 * Nota: no hay permiso de materiales en la base (lo resuelve el profesor).
 *
 * Tablas usadas: materiales_entregados, matriculas, personas
 * =====================================================================
 */
$tituloPagina  = 'Materiales entregados';
$rol           = 'preceptor';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Marcela Ruiz';
$paginaActiva  = 'views/materiales/entregas.php';

$tipos = ['Fotocopia', 'Útil', 'Otro'];   // ENUM materiales_entregados.tipo
$alumnos = [1 => 'Gómez, Valentina (1A)', 9 => 'López, Mateo (1A)', 3 => 'Fernández, Sofía (1B)', 4 => 'Sosa, Martina (1B)', 7 => 'Peralta, Camila (1B)'];

// DATOS DE EJEMPLO
$registros = [
    ['fecha' => '2026-09-28 09:10', 'alumno' => 'Gómez, Valentina (1A)', 'descripcion' => 'Guía de ejercicios de Matemática', 'tipo' => 'Fotocopia', 'cantidad' => 1, 'entregado_por' => 'Ruiz, Marcela'],
    ['fecha' => '2026-09-28 09:12', 'alumno' => 'López, Mateo (1A)',     'descripcion' => 'Guía de ejercicios de Matemática', 'tipo' => 'Fotocopia', 'cantidad' => 1, 'entregado_por' => 'Ruiz, Marcela'],
    ['fecha' => '2026-09-25 14:00', 'alumno' => 'Sosa, Martina (1B)',    'descripcion' => 'Cuaderno de comunicaciones',       'tipo' => 'Útil',      'cantidad' => 1, 'entregado_por' => 'Ruiz, Marcela'],
    ['fecha' => '2026-09-22 13:40', 'alumno' => 'Peralta, Camila (1B)',  'descripcion' => 'Lápices y goma',                   'tipo' => 'Útil',      'cantidad' => 3, 'entregado_por' => 'Ruiz, Marcela'],
    ['fecha' => '2026-09-18 10:05', 'alumno' => 'Fernández, Sofía (1B)', 'descripcion' => 'Credencial de biblioteca',         'tipo' => 'Otro',      'cantidad' => 1, 'entregado_por' => 'Ruiz, Marcela'],
];
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/preceptor.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Materiales entregados</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Materiales entregados</h1>
        <p class="sgei-subtitulo">Registro de fotocopias, útiles y otros materiales.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" data-bs-toggle="modal" data-bs-target="#modalEntrega"><i class="bi bi-plus-lg" aria-hidden="true"></i> Registrar entrega</button>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Entrega recibida (demo, no se guardó):</strong> <?= e($recibido['descripcion'] ?? '') ?></div></div>
<?php endif; ?>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header"><i class="bi bi-box-seam" aria-hidden="true"></i><h2 id="tituloTabla">Entregas</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaEntregas"><?= count($registros) ?></span></span></div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-md-8"><label for="buscar" class="visually-hidden">Buscar alumno o material</label>
                <input type="search" id="buscar" class="form-control" placeholder="Buscar alumno o material…" data-filtro-tabla="#tablaEntregas"></div>
            <div class="col-12 col-md-4"><label for="filtroTipo" class="visually-hidden">Tipo</label>
                <select id="filtroTipo" class="form-select" data-filtro-tabla="#tablaEntregas" data-filtro-campo="tipo">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
                </select></div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaEntregas">
            <caption class="visually-hidden">Materiales entregados</caption>
            <thead><tr><th scope="col">Fecha</th><th scope="col">Alumno</th><th scope="col">Material</th><th scope="col">Tipo</th><th scope="col">Cantidad</th><th scope="col">Entregó</th></tr></thead>
            <tbody>
                <?php foreach ($registros as $f): ?>
                    <tr data-tipo="<?= e($f['tipo']) ?>">
                        <td data-label="Fecha"><?= e(date('d/m/Y H:i', strtotime($f['fecha']))) ?></td>
                        <td data-label="Alumno" class="fw-semibold"><?= e($f['alumno']) ?></td>
                        <td data-label="Material"><?= e($f['descripcion']) ?></td>
                        <td data-label="Tipo"><?= e($f['tipo']) ?></td>
                        <td data-label="Cantidad"><?= (int) $f['cantidad'] ?></td>
                        <td data-label="Entregó"><?= e($f['entregado_por']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="6">No hay entregas con esos filtros.</td></tr>
            </tbody>
        </table>
    </div>
</section>

<div class="modal fade" id="modalEntrega" tabindex="-1" aria-labelledby="tituloEntrega" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" method="post" action="<?= e(sgei_url('views/materiales/entregas.php')) ?>" novalidate>
            <div class="modal-header"><h2 class="modal-title h5" id="tituloEntrega">Registrar entrega</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label for="matricula_id" class="form-label requerido">Alumno</label>
                    <select id="matricula_id" name="matricula_id" class="form-select" required>
                        <option value="">Elegí el alumno…</option>
                        <?php foreach ($alumnos as $id => $t): ?><option value="<?= (int) $id ?>"><?= e($t) ?></option><?php endforeach; ?>
                    </select><div class="invalid-feedback">Elegí el alumno.</div></div>
                <div class="mb-3"><label for="descripcion" class="form-label requerido">Material</label>
                    <input type="text" id="descripcion" name="descripcion" class="form-control" required maxlength="255">
                    <div class="invalid-feedback">Describí el material.</div></div>
                <div class="row g-3">
                    <div class="col-7"><label for="tipo" class="form-label">Tipo</label>
                        <select id="tipo" name="tipo" class="form-select"><?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?></select></div>
                    <div class="col-5"><label for="cantidad" class="form-label requerido">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" class="form-control" required min="1" value="1">
                        <div class="invalid-feedback">Mínimo 1.</div></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
