<?php
/**
 * =====================================================================
 * SGEI – views/alumnos/alta.php  (ROL: administrativo)
 * ---------------------------------------------------------------------
 * ALTA Y EDICIÓN DE ALUMNO en 3 bloques: Datos personales (personas),
 * Matrícula (matriculas) y Padre/tutor (padre_alumno).
 * Sin ?id= → "Alta de alumno" vacío. Con ?id=N → "Editar alumno" con
 * los datos de un alumno de ejemplo.
 *
 * Tablas usadas: personas, matriculas, padre_alumno, divisiones,
 *                ciclos_lectivos
 *
 * Nombres de los campos del formulario = columnas de la base, salvo:
 *   - persona_observaciones  → personas.observaciones
 *   - matricula_observaciones → matriculas.observaciones
 *   - tutor_*  → columnas de personas del tutor NUEVO (tipo_documento,
 *                documento, apellido, nombre, celular)
 *   (hay columnas con el mismo nombre en dos tablas; el profesor las
 *    separa al guardar.)
 *
 * Consulta para editar (reemplaza $alumnoEjemplo):
 *   SELECT p.*, m.id AS matricula_id, m.division_id, m.ciclo_lectivo_id,
 *          m.fecha_inscripcion, m.estado, m.numero_legajo,
 *          m.observaciones AS matricula_observaciones,
 *          pa.padre_persona_id, pa.vinculo, pa.tiene_tutela
 *   FROM matriculas m
 *   JOIN personas p ON p.id = m.alumno_persona_id
 *   LEFT JOIN padre_alumno pa ON pa.alumno_persona_id = p.id
 *   WHERE m.id = :id
 * =====================================================================
 */
$tituloPagina  = 'Alta de alumno';
$rol           = 'administrativo';   // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/alumnos/alta.php';

// ENUM y listas para los select (valores EXACTOS de la base)
$tiposDocumento = ['DNI', 'LC', 'LE', 'Pasaporte', 'Otro'];
$generos        = ['M' => 'Masculino', 'F' => 'Femenino', 'X' => 'No binario / otro'];
$estadosMatric  = ['activa', 'inactiva', 'baja', 'transferida'];
$vinculos       = ['Padre', 'Madre', 'Tutor', 'Otros'];

// Datos de ejemplo para los select (divisiones y ciclos los carga directivo)
$divisiones = [1 => '1A – Mañana', 2 => '1B – Tarde', 3 => '2A – Mañana', 4 => '3A – Mañana'];
$ciclos     = [1 => '2026 (activo)', 2 => '2025 (cerrado)'];
$tutores    = [   // personas que ya son padres/tutores (padre_alumno)
    301 => 'Fernández, María – DNI 00000001',
    302 => 'Gómez, Roberto – DNI 00000002',
    303 => 'Sosa, Claudia – DNI 00000003',
];

// ¿Alta o edición?
$id       = (int) ($_GET['id'] ?? 0);
$esEditar = $id > 0;
$vacio = [
    'tipo_documento' => 'DNI', 'documento' => '', 'apellido' => '', 'nombre' => '', 'fecha_nacimiento' => '',
    'genero' => '', 'telefono' => '', 'celular' => '', 'email' => '', 'direccion' => '', 'localidad' => '',
    'provincia' => '', 'codigo_postal' => '', 'nacionalidad' => 'Argentina', 'persona_observaciones' => '',
    'division_id' => 0, 'ciclo_lectivo_id' => 1, 'fecha_inscripcion' => date('Y-m-d'), 'estado' => 'activa',
    'numero_legajo' => '', 'matricula_observaciones' => '',
    'padre_persona_id' => 0, 'vinculo' => 'Madre', 'tiene_tutela' => 1,
];
$alumnoEjemplo = [
    'tipo_documento' => 'DNI', 'documento' => '00000004', 'apellido' => 'Fernández', 'nombre' => 'Ezequiel',
    'fecha_nacimiento' => '2012-05-14', 'genero' => 'M', 'telefono' => '0000 000-0001', 'celular' => '000 000-0002',
    'email' => 'ezequiel.fernandez@example.com', 'direccion' => 'Av. Colón 1250', 'localidad' => 'Córdoba',
    'provincia' => 'Córdoba', 'codigo_postal' => '5000', 'nacionalidad' => 'Argentina',
    'persona_observaciones' => 'Usa anteojos. Sin otras indicaciones.',
    'division_id' => 3, 'ciclo_lectivo_id' => 1, 'fecha_inscripcion' => '2026-02-18', 'estado' => 'activa',
    'numero_legajo' => 'L-2025-044', 'matricula_observaciones' => '',
    'padre_persona_id' => 301, 'vinculo' => 'Madre', 'tiene_tutela' => 1,
];
$a = $esEditar ? $alumnoEjemplo : $vacio;
if ($esEditar) {
    $tituloPagina = 'Editar alumno';
}

// Demo: si se envió el formulario, se muestra lo recibido (no se guarda nada)
$recibido = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? $_POST : null;

$accion = $esEditar ? 'views/alumnos/alta.php?id=' . $id : 'views/alumnos/alta.php';

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/alumnos/listado.php')) ?>">Control de alumnos</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($tituloPagina) ?></li>
            </ol>
        </nav>
        <h1 class="sgei-titulo"><?= e($tituloPagina) ?></h1>
        <p class="sgei-subtitulo">
            <?= $esEditar ? 'Modificá los datos del alumno, su matrícula o su tutor.' : 'Cargá los datos personales, la matrícula del ciclo y el adulto responsable.' ?>
        </p>
    </div>
    <div class="sgei-encabezado__acciones">
        <a href="<?= e(sgei_url('views/alumnos/listado.php')) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al listado
        </a>
    </div>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-info" role="status">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div><strong>Formulario recibido (demo, no se guardó):</strong>
            <?= e(($recibido['apellido'] ?? '') . ', ' . ($recibido['nombre'] ?? '')) ?> – Doc. <?= e($recibido['documento'] ?? '') ?></div>
    </div>
<?php endif; ?>

<p class="text-body-secondary small">Los campos marcados con <strong>*</strong> son obligatorios.</p>

<form method="post" action="<?= e(sgei_url($accion)) ?>" class="needs-validation" novalidate>

    <!-- ============ 1) DATOS PERSONALES (personas) ============ -->
    <section class="card mb-4" aria-labelledby="tituloPersonales">
        <div class="card-header">
            <i class="bi bi-person-vcard" aria-hidden="true"></i>
            <h2 id="tituloPersonales">Datos personales</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-sm-4 col-lg-2">
                    <label for="tipo_documento" class="form-label requerido">Tipo de doc.</label>
                    <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                        <?php foreach ($tiposDocumento as $tipo): ?>
                            <option value="<?= e($tipo) ?>" <?= $a['tipo_documento'] === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-8 col-lg-3">
                    <label for="documento" class="form-label requerido">Número de documento</label>
                    <input type="text" id="documento" name="documento" class="form-control" required
                           maxlength="11" pattern="[0-9]{6,11}" inputmode="numeric" autocomplete="off"
                           value="<?= e($a['documento']) ?>" placeholder="Ej: 00000005">
                    <div class="invalid-feedback">Ingresá solo números, de 6 a 11 dígitos, sin puntos.</div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="apellido" class="form-label requerido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" class="form-control" required maxlength="80"
                           autocomplete="family-name" value="<?= e($a['apellido']) ?>">
                    <div class="invalid-feedback">Ingresá el apellido.</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="nombre" class="form-label requerido">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required maxlength="80"
                           autocomplete="given-name" value="<?= e($a['nombre']) ?>">
                    <div class="invalid-feedback">Ingresá el nombre.</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control"
                           min="1990-01-01" max="<?= date('Y-m-d') ?>" value="<?= e($a['fecha_nacimiento']) ?>">
                    <div class="invalid-feedback">La fecha no puede ser futura.</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="genero" class="form-label">Género</label>
                    <select id="genero" name="genero" class="form-select">
                        <option value="">Sin especificar</option>
                        <?php foreach ($generos as $valor => $texto): ?>
                            <option value="<?= e($valor) ?>" <?= $a['genero'] === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="nacionalidad" class="form-label">Nacionalidad</label>
                    <input type="text" id="nacionalidad" name="nacionalidad" class="form-control" maxlength="50"
                           value="<?= e($a['nacionalidad']) ?>">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" maxlength="150"
                           autocomplete="email" value="<?= e($a['email']) ?>">
                    <div class="invalid-feedback">Ingresá un email válido (ej: nombre@example.com).</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" class="form-control" maxlength="30"
                           value="<?= e($a['telefono']) ?>">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="tel" id="celular" name="celular" class="form-control" maxlength="30"
                           value="<?= e($a['celular']) ?>">
                </div>
                <div class="col-12 col-lg-6">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" maxlength="200"
                           autocomplete="street-address" value="<?= e($a['direccion']) ?>">
                </div>
                <div class="col-12 col-sm-5 col-lg-4">
                    <label for="localidad" class="form-label">Localidad</label>
                    <input type="text" id="localidad" name="localidad" class="form-control" maxlength="80"
                           value="<?= e($a['localidad']) ?>">
                </div>
                <div class="col-12 col-sm-4 col-lg-4">
                    <label for="provincia" class="form-label">Provincia</label>
                    <input type="text" id="provincia" name="provincia" class="form-control" maxlength="80"
                           value="<?= e($a['provincia']) ?>">
                </div>
                <div class="col-12 col-sm-3 col-lg-4">
                    <label for="codigo_postal" class="form-label">Código postal</label>
                    <input type="text" id="codigo_postal" name="codigo_postal" class="form-control" maxlength="10"
                           value="<?= e($a['codigo_postal']) ?>">
                </div>
                <div class="col-12">
                    <label for="persona_observaciones" class="form-label">Observaciones del alumno</label>
                    <textarea id="persona_observaciones" name="persona_observaciones" class="form-control" rows="2"><?= e($a['persona_observaciones']) ?></textarea>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ 2) MATRÍCULA (matriculas) ============ -->
    <section class="card mb-4" aria-labelledby="tituloMatricula">
        <div class="card-header">
            <i class="bi bi-journal-check" aria-hidden="true"></i>
            <h2 id="tituloMatricula">Matrícula</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="ciclo_lectivo_id" class="form-label requerido">Ciclo lectivo</label>
                    <select id="ciclo_lectivo_id" name="ciclo_lectivo_id" class="form-select" required>
                        <?php foreach ($ciclos as $cid => $texto): ?>
                            <option value="<?= (int) $cid ?>" <?= (int) $a['ciclo_lectivo_id'] === $cid ? 'selected' : '' ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="division_id" class="form-label requerido">División</label>
                    <select id="division_id" name="division_id" class="form-select" required>
                        <option value="">Elegí una división…</option>
                        <?php foreach ($divisiones as $did => $texto): ?>
                            <option value="<?= (int) $did ?>" <?= (int) $a['division_id'] === $did ? 'selected' : '' ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí la división.</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="fecha_inscripcion" class="form-label requerido">Fecha de inscripción</label>
                    <input type="date" id="fecha_inscripcion" name="fecha_inscripcion" class="form-control" required
                           value="<?= e($a['fecha_inscripcion']) ?>">
                    <div class="invalid-feedback">Ingresá la fecha de inscripción.</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="estado" class="form-label">Estado de la matrícula</label>
                    <select id="estado" name="estado" class="form-select">
                        <?php foreach ($estadosMatric as $estado): ?>
                            <option value="<?= e($estado) ?>" <?= $a['estado'] === $estado ? 'selected' : '' ?>><?= e(ucfirst($estado)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="numero_legajo" class="form-label">Número de legajo</label>
                    <input type="text" id="numero_legajo" name="numero_legajo" class="form-control" maxlength="30"
                           placeholder="Ej: L-2026-030" value="<?= e($a['numero_legajo']) ?>">
                </div>
                <div class="col-12 col-lg-9">
                    <label for="matricula_observaciones" class="form-label">Observaciones de la matrícula</label>
                    <textarea id="matricula_observaciones" name="matricula_observaciones" class="form-control" rows="2"><?= e($a['matricula_observaciones']) ?></textarea>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ 3) PADRE / TUTOR (padre_alumno) ============ -->
    <section class="card mb-4" aria-labelledby="tituloTutor">
        <div class="card-header">
            <i class="bi bi-people" aria-hidden="true"></i>
            <h2 id="tituloTutor">Padre, madre o tutor</h2>
        </div>
        <div class="card-body">
            <fieldset class="mb-3">
                <legend class="form-label">¿El adulto ya está registrado?</legend>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tutor_modo" id="tutorExistente" value="existente" <?= $esEditar ? 'checked' : '' ?>>
                    <label class="form-check-label" for="tutorExistente">Sí, elegirlo de la lista</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tutor_modo" id="tutorNuevo" value="nuevo" <?= $esEditar ? '' : 'checked' ?>>
                    <label class="form-check-label" for="tutorNuevo">No, cargar uno nuevo</label>
                </div>
            </fieldset>

            <!-- Adulto existente: padre_alumno.padre_persona_id -->
            <div id="bloqueTutorExistente" class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <label for="padre_persona_id" class="form-label requerido">Adulto registrado</label>
                    <select id="padre_persona_id" name="padre_persona_id" class="form-select">
                        <option value="">Elegí un adulto…</option>
                        <?php foreach ($tutores as $tid => $texto): ?>
                            <option value="<?= (int) $tid ?>" <?= (int) $a['padre_persona_id'] === $tid ? 'selected' : '' ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Elegí el adulto responsable.</div>
                </div>
            </div>

            <!-- Adulto nuevo: se crea en personas y después se vincula -->
            <div id="bloqueTutorNuevo" class="row g-3 mb-3">
                <div class="col-12 col-sm-4 col-lg-2">
                    <label for="tutor_tipo_documento" class="form-label">Tipo de doc.</label>
                    <select id="tutor_tipo_documento" name="tutor_tipo_documento" class="form-select">
                        <?php foreach ($tiposDocumento as $tipo): ?>
                            <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-8 col-lg-3">
                    <label for="tutor_documento" class="form-label requerido">Documento</label>
                    <input type="text" id="tutor_documento" name="tutor_documento" class="form-control"
                           maxlength="11" pattern="[0-9]{6,11}" inputmode="numeric" autocomplete="off">
                    <div class="invalid-feedback">Solo números, de 6 a 11 dígitos.</div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="tutor_apellido" class="form-label requerido">Apellido</label>
                    <input type="text" id="tutor_apellido" name="tutor_apellido" class="form-control" maxlength="80">
                    <div class="invalid-feedback">Ingresá el apellido.</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="tutor_nombre" class="form-label requerido">Nombre</label>
                    <input type="text" id="tutor_nombre" name="tutor_nombre" class="form-control" maxlength="80">
                    <div class="invalid-feedback">Ingresá el nombre.</div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="tutor_celular" class="form-label">Celular</label>
                    <input type="tel" id="tutor_celular" name="tutor_celular" class="form-control" maxlength="30">
                </div>
            </div>

            <!-- Vínculo con el alumno (para los dos casos) -->
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <label for="vinculo" class="form-label requerido">Vínculo</label>
                    <select id="vinculo" name="vinculo" class="form-select" required>
                        <?php foreach ($vinculos as $vinculo): ?>
                            <option value="<?= e($vinculo) ?>" <?= $a['vinculo'] === $vinculo ? 'selected' : '' ?>><?= e($vinculo) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="tiene_tutela" name="tiene_tutela" value="1" <?= (int) $a['tiene_tutela'] === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="tiene_tutela">Tiene la tutela del alumno</label>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="sgei-form-acciones">
        <a href="<?= e(sgei_url('views/alumnos/listado.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar</button>
    </div>
</form>

<script>
/* Muestra el bloque del tutor que corresponde y pone "required" solo
   en los campos visibles (así la validación de app.js no bloquea). */
(function () {
    const existente = document.getElementById('tutorExistente');
    const bloqueExistente = document.getElementById('bloqueTutorExistente');
    const bloqueNuevo = document.getElementById('bloqueTutorNuevo');
    const obligatoriosNuevo = ['tutor_documento', 'tutor_apellido', 'tutor_nombre'];
    function actualizar() {
        const usarExistente = existente.checked;
        bloqueExistente.hidden = !usarExistente;
        bloqueNuevo.hidden = usarExistente;
        document.getElementById('padre_persona_id').required = usarExistente;
        obligatoriosNuevo.forEach((id) => { document.getElementById(id).required = !usarExistente; });
    }
    document.querySelectorAll('input[name="tutor_modo"]').forEach((r) => r.addEventListener('change', actualizar));
    actualizar();
})();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
