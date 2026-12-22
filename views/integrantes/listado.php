<?php
/**
 * =====================================================================
 * SGEI – views/integrantes/listado.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * INTEGRANTES DE LA INSTITUCIÓN: todas las personas con usuario en el
 * sistema, con su rol (tipo_persona) y si están activas.
 * Solo consulta: buscar por texto y filtrar por rol y por activo.
 *
 * Tablas usadas: personas, usuarios
 *
 * Consulta que armará el profesor:
 *   SELECT p.id, p.tipo_documento, p.documento, p.apellido, p.nombre,
 *          p.email, p.celular, u.username, u.tipo_persona, u.activo,
 *          u.ultimo_acceso
 *   FROM usuarios u
 *   JOIN personas p ON p.id = u.persona_id
 *   ORDER BY u.tipo_persona, p.apellido
 * =====================================================================
 */
$tituloPagina  = 'Integrantes';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/integrantes/listado.php';

// ENUM usuarios.tipo_persona → nombre para mostrar
$roles = [
    'estudiante' => 'Estudiante', 'docente' => 'Docente', 'administrativo' => 'Administrativo',
    'directivo' => 'Directivo', 'secretario' => 'Secretaría', 'preceptor' => 'Preceptor', 'padre' => 'Padre / Madre / Tutor',
];

// DATOS DE EJEMPLO
$registros = [
    ['documento' => '00000017', 'apellido' => 'Arrieta',   'nombre' => 'Horacio',  'email' => 'harrieta@escuela.example.com',  'celular' => '000 000-0003', 'username' => 'harrieta',   'tipo_persona' => 'directivo',      'activo' => 1, 'ultimo_acceso' => '2026-09-29 08:02'],
    ['documento' => '00000018', 'apellido' => 'Castro',    'nombre' => 'Silvia',   'email' => 'scastro@escuela.example.com',  'celular' => '000 000-0004', 'username' => 'scastro',   'tipo_persona' => 'administrativo', 'activo' => 1, 'ultimo_acceso' => '2026-09-29 07:45'],
    ['documento' => '00000019', 'apellido' => 'Medina',    'nombre' => 'Pablo',    'email' => 'pmedina@escuela.example.com',  'celular' => '000 000-0005', 'username' => 'pmedina',   'tipo_persona' => 'secretario',     'activo' => 1, 'ultimo_acceso' => '2026-09-28 12:30'],
    ['documento' => '00000020', 'apellido' => 'Giménez',   'nombre' => 'Laura',    'email' => 'lgimenez@escuela.example.com', 'celular' => '000 000-0006', 'username' => 'lgimenez',  'tipo_persona' => 'docente',        'activo' => 1, 'ultimo_acceso' => '2026-09-29 09:10'],
    ['documento' => '00000021', 'apellido' => 'Serrano',   'nombre' => 'Pablo',    'email' => 'pserrano@escuela.example.com', 'celular' => '000 000-0007', 'username' => 'pserrano',  'tipo_persona' => 'docente',        'activo' => 1, 'ultimo_acceso' => '2026-09-27 18:40'],
    ['documento' => '00000022', 'apellido' => 'Ruiz',      'nombre' => 'Marcela',  'email' => 'mruiz@escuela.example.com',    'celular' => '000 000-0008', 'username' => 'mruiz',     'tipo_persona' => 'preceptor',      'activo' => 1, 'ultimo_acceso' => '2026-09-29 07:30'],
    ['documento' => '00000001', 'apellido' => 'Fernández', 'nombre' => 'María',    'email' => 'maria.f@example.com',        'celular' => '000 000-0002', 'username' => 'mfernandez','tipo_persona' => 'padre',          'activo' => 1, 'ultimo_acceso' => '2026-09-28 21:15'],
    ['documento' => '00000004', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',    'email' => 'ezequiel.f@example.com',        'celular' => '000 000-0009', 'username' => 'efernandez','tipo_persona' => 'estudiante',     'activo' => 1, 'ultimo_acceso' => '2026-09-29 10:05'],
    ['documento' => '00000014', 'apellido' => 'Quinteros', 'nombre' => 'Jorge',    'email' => 'jquinteros@escuela.example.com','celular' => '',           'username' => 'jquinteros','tipo_persona' => 'docente',        'activo' => 0, 'ultimo_acceso' => '2026-06-30 14:00'],
];

$porRol = array_fill_keys(array_keys($roles), 0);
foreach ($registros as $r) {
    $porRol[$r['tipo_persona']]++;
}
$tarjetas = ['docente' => 'bi-person-workspace', 'estudiante' => 'bi-mortarboard', 'padre' => 'bi-people', 'preceptor' => 'bi-person-badge'];

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Integrantes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Integrantes de la institución</h1>
        <p class="sgei-subtitulo">Personas con usuario en el SGEI, por rol.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($tarjetas as $clave => $icono): ?>
        <div class="col-6 col-xl-3">
            <div class="sgei-dato <?= $clave === 'docente' ? '' : 'sgei-dato--blanco' ?>">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi <?= e($icono) ?>"></i></span>
                <div><span class="sgei-dato__numero"><?= (int) $porRol[$clave] ?></span><span class="sgei-dato__texto"><?= e($roles[$clave]) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-people" aria-hidden="true"></i>
        <h2 id="tituloTabla">Personas y usuarios</h2>
        <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#tablaIntegrantes"><?= count($registros) ?></span> personas</span>
    </div>
    <div class="card-body sgei-filtros border-bottom">
        <div class="row g-2">
            <div class="col-12 col-lg-6">
                <label for="buscar" class="visually-hidden">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="buscar" class="form-control" placeholder="Buscar por nombre, documento, email o usuario…" data-filtro-tabla="#tablaIntegrantes">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroRol" class="visually-hidden">Filtrar por rol</label>
                <select id="filtroRol" class="form-select" data-filtro-tabla="#tablaIntegrantes" data-filtro-campo="rol">
                    <option value="">Todos los roles</option>
                    <?php foreach ($roles as $valor => $texto): ?>
                        <option value="<?= e($valor) ?>"><?= e($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filtroActivo" class="visually-hidden">Filtrar por estado</label>
                <select id="filtroActivo" class="form-select" data-filtro-tabla="#tablaIntegrantes" data-filtro-campo="activo">
                    <option value="">Activos e inactivos</option>
                    <option value="1">Solo activos</option>
                    <option value="0">Solo inactivos</option>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaIntegrantes">
            <caption class="visually-hidden">Integrantes de la institución</caption>
            <thead>
                <tr><th scope="col">Apellido y nombre</th><th scope="col">Documento</th><th scope="col">Rol</th><th scope="col">Usuario</th><th scope="col">Contacto</th><th scope="col">Último acceso</th><th scope="col">Estado</th></tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $f): ?>
                    <tr data-rol="<?= e($f['tipo_persona']) ?>" data-activo="<?= (int) $f['activo'] ?>">
                        <td data-label="Apellido y nombre" class="fw-semibold"><?= e($f['apellido'] . ', ' . $f['nombre']) ?></td>
                        <td data-label="Documento"><?= e($f['documento']) ?></td>
                        <td data-label="Rol"><?= e($roles[$f['tipo_persona']]) ?></td>
                        <td data-label="Usuario"><code><?= e($f['username']) ?></code></td>
                        <td data-label="Contacto"><?= e($f['email']) ?><?php if ($f['celular'] !== ''): ?><br><small class="text-body-secondary"><?= e($f['celular']) ?></small><?php endif; ?></td>
                        <td data-label="Último acceso"><?= e(date('d/m/Y H:i', strtotime($f['ultimo_acceso']))) ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= $f['activo'] ? 'estado-positivo' : 'estado-neutro' ?>"><?= $f['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="fila-sin-resultados" hidden><td colspan="7"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay personas que coincidan con los filtros.</td></tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">Datos de ejemplo · El alta de alumnos la hace Administrativo.</small></div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
