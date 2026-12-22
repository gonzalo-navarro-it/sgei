<?php
/**
 * =====================================================================
 * SGEI – views/notas/hijo.php
 * ---------------------------------------------------------------------
 * NOTAS DEL HIJO (rol PADRE).
 * El padre ve las notas de SUS hijos (vínculo en padre_alumno), por
 * materia y por evaluación. Si tiene más de un hijo, primero elige
 * cuál consultar con el selector de arriba.
 *
 * Pantalla de SOLO LECTURA: no tiene formulario de carga (las notas las
 * cargan los docentes), así que no aplica la validación del lado cliente;
 * igualmente se respeta el molde y las clases de la base visual.
 *
 * Tablas usadas (tablas_estructura.docx):
 *   padre_alumno (vínculo), personas (alumno/docente), matriculas,
 *   materia_alumno (estado y nota final por materia), materias,
 *   docente_materia_division (docente de cada materia), evaluaciones,
 *   notas, divisiones.
 *
 * CONEXIÓN CON EL BACKEND (la hace el profesor):
 *   - Reemplazar los datos simulados por consultas filtradas con
 *     padre_alumno.padre_persona_id = (persona del padre logueado),
 *     para que NUNCA pueda ver datos de otros alumnos.
 *   - El selector de hijo manda ?hijo=<persona_id>; el backend debe
 *     validar que ese id esté vinculado al padre (nunca confiar solo
 *     en el GET).
 * =====================================================================
 */

/* ---------------------------------------------------------------------
 * 1) ROL Y USUARIO (TEMPORAL hasta que el profesor conecte core/Auth.php)
 * ------------------------------------------------------------------- */
$tituloPagina  = 'Notas del hijo';
$rol           = 'padre';
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/notas/hijo.php';

/* ---------------------------------------------------------------------
 * 2) DATOS SIMULADOS (después salen de la base)
 *    Estructura: mismos nombres de campos que las tablas reales.
 * ------------------------------------------------------------------- */

// Hijos del padre (personas + padre_alumno). Simulo que tiene dos.
$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel',  'apellido' => 'Fernández', 'division' => '2A'],
    102 => ['id' => 102, 'nombre' => 'Sofía',  'apellido' => 'Fernández', 'division' => '1B'],
];

// Hijo activo: viene por GET, pero se valida contra la lista (igual que
// va a hacer el backend con padre_alumno). Si no existe, el primero.
$hijoPedido = (int) ($_GET['hijo'] ?? 0);
$hijo       = $hijos[$hijoPedido] ?? reset($hijos);
$hijoId     = (int) $hijo['id'];

// Materias del ciclo activo, con su docente (docente_materia_division → personas)
// y el estado/nota final de materia_alumno para el hijo activo.
$materiasPorHijo = [
    101 => [
        ['id' => 11, 'nombre' => 'Matemática',           'docente' => 'Laura Giménez',  'horas_semanales' => 5,
         'ma_estado' => 'cursando', 'ma_nota_final' => null,
         'evaluaciones' => [
             ['titulo' => 'Parcial 1',            'tipo' => 'Parcial',       'fecha_programada' => '2026-04-15', 'fecha_realizada' => '2026-04-15', 'ponderacion' => 40, 'estado' => 'Calificada', 'nota' => 7.50, 'concepto' => null,    'presente' => 1, 'observacion' => null],
             ['titulo' => 'Trabajo Práctico N° 2','tipo' => 'Trabajo Práctico','fecha_programada' => '2026-06-10', 'fecha_realizada' => '2026-06-10', 'ponderacion' => 30, 'estado' => 'Calificada', 'nota' => 8.00, 'concepto' => null,    'presente' => 1, 'observacion' => 'Muy buen desarrollo'],
             ['titulo' => 'Parcial 2',            'tipo' => 'Parcial',       'fecha_programada' => '2026-08-20', 'fecha_realizada' => null,         'ponderacion' => 40, 'estado' => 'Programada', 'nota' => null, 'concepto' => null,    'presente' => null, 'observacion' => null],
         ]],
        ['id' => 12, 'nombre' => 'Lengua',               'docente' => 'Pablo Serrano',  'horas_semanales' => 4,
         'ma_estado' => 'regular', 'ma_nota_final' => 6.50,
         'evaluaciones' => [
             ['titulo' => 'Examen de unidades 1-3', 'tipo' => 'Examen',   'fecha_programada' => '2026-05-06', 'fecha_realizada' => '2026-05-06', 'ponderacion' => 60, 'estado' => 'Calificada', 'nota' => 6.50, 'concepto' => null, 'presente' => 1, 'observacion' => null],
             ['titulo' => 'Examen integrador',      'tipo' => 'Examen',   'fecha_programada' => '2026-07-22', 'fecha_realizada' => '2026-07-22', 'ponderacion' => 40, 'estado' => 'Calificada', 'nota' => 6.50, 'concepto' => null, 'presente' => 1, 'observacion' => null],
         ]],
        ['id' => 13, 'nombre' => 'Historia',             'docente' => 'Ana Roldán',     'horas_semanales' => 3,
         'ma_estado' => 'cursando', 'ma_nota_final' => null,
         'evaluaciones' => [
             ['titulo' => 'TP Revolución de Mayo',  'tipo' => 'Trabajo Práctico', 'fecha_programada' => '2026-05-28', 'fecha_realizada' => '2026-05-28', 'ponderacion' => 50, 'estado' => 'Calificada', 'nota' => 9.00, 'concepto' => null, 'presente' => 1, 'observacion' => null],
             ['titulo' => 'Examen final anual',     'tipo' => 'Final',            'fecha_programada' => '2026-11-25', 'fecha_realizada' => null,         'ponderacion' => 50, 'estado' => 'Programada', 'nota' => null, 'concepto' => null, 'presente' => null, 'observacion' => null],
         ]],
    ],
    102 => [
        ['id' => 21, 'nombre' => 'Matemática', 'docente' => 'Laura Giménez', 'horas_semanales' => 5,
         'ma_estado' => 'cursando', 'ma_nota_final' => null,
         'evaluaciones' => [
             ['titulo' => 'Parcial 1', 'tipo' => 'Parcial', 'fecha_programada' => '2026-04-15', 'fecha_realizada' => '2026-04-15', 'ponderacion' => 40, 'estado' => 'Calificada', 'nota' => 5.50, 'concepto' => null, 'presente' => 1, 'observacion' => 'Recuperatorio disponible'],
             ['titulo' => 'TP N° 1',   'tipo' => 'Trabajo Práctico', 'fecha_programada' => '2026-06-10', 'fecha_realizada' => null, 'ponderacion' => 30, 'estado' => 'Programada', 'nota' => null, 'concepto' => null, 'presente' => null, 'observacion' => null],
         ]],
        ['id' => 22, 'nombre' => 'Lengua',     'docente' => 'Pablo Serrano',  'horas_semanales' => 4,
         'ma_estado' => 'cursando', 'ma_nota_final' => null,
         'evaluaciones' => [
             ['titulo' => 'Examen de lectura', 'tipo' => 'Examen', 'fecha_programada' => '2026-05-06', 'fecha_realizada' => '2026-05-06', 'ponderacion' => 100, 'estado' => 'Calificada', 'nota' => 8.00, 'concepto' => null, 'presente' => 1, 'observacion' => null],
         ]],
    ],
];

$materias = $materiasPorHijo[$hijoId] ?? [];

// Tono para materia_alumno.estado y evaluaciones.estado (sección 10 de style.css)
$tonoMaEstado = [
    'cursando'  => 'estado-info',
    'regular'   => 'estado-positivo',
    'pendiente' => 'estado-atencion',
    'aprobada'  => 'estado-positivo',
    'libre'     => 'estado-negativo',
];
$tonoEvaluacion = [
    'Programada' => 'estado-neutro',
    'Realizada'  => 'estado-info',
    'Calificada' => 'estado-positivo',
    'Cerrada'    => 'estado-negativo',
];

// Resumen para las tarjetas de arriba
$notaMinima    = 6.00; // materias.nota_minima_aprobacion por defecto de la base
$notasCargadas = [];
foreach ($materias as $m) {
    foreach ($m['evaluaciones'] as $ev) {
        if ($ev['nota'] !== null) $notasCargadas[] = $ev['nota'];
    }
}
$promedioGeneral  = $notasCargadas ? round(array_sum($notasCargadas) / count($notasCargadas), 2) : null;
$materiasConNota  = count(array_filter($materias, fn($m) => $m['ma_nota_final'] !== null));
$materiasCursando = count($materias) - $materiasConNota;

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO DE LA PANTALLA ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Notas</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Notas de <?= e($hijo['nombre']) ?></h1>
        <p class="sgei-subtitulo">
            División <?= e($hijo['division']) ?> · Ciclo lectivo 2026 ·
            Notas por materia y evaluación (solo lectura).
        </p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
            <i class="bi bi-printer" aria-hidden="true"></i> Imprimir
        </button>
    </div>
</div>

<!-- ============ SELECTOR DE HIJO (solo si tiene más de uno) ============
     GET ?hijo=<persona_id>: el backend validará el vínculo en padre_alumno. -->
<?php if (count($hijos) > 1): ?>
<section class="card mb-4" aria-labelledby="tituloSelector">
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/notas/hijo.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Consultar notas de:</label>
                <select id="hijo" name="hijo" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($hijos as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= $h['id'] === $hijoId ? 'selected' : '' ?>>
                            <?= e($h['apellido'] . ', ' . $h['nombre']) ?> (<?= e($h['division']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Ver notas</button>
                </div>
            </noscript>
        </form>
    </div>
</section>
<?php endif; ?>

<!-- ============ TARJETAS DE RESUMEN ============
     En celular quedan 2 por fila (col-6); en PC, 3. -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-4">
        <div class="sgei-dato">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-calculator"></i></span>
            <div>
                <span class="sgei-dato__numero"><?= $promedioGeneral !== null ? number_format($promedioGeneral, 2, ',', '') : '—' ?></span>
                <span class="sgei-dato__texto">Promedio general</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="sgei-dato sgei-dato--oscuro">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-journal-check"></i></span>
            <div>
                <span class="sgei-dato__numero"><?= $materiasConNota ?></span>
                <span class="sgei-dato__texto">Materias con nota final</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <span class="sgei-dato__numero"><?= $materiasCursando ?></span>
                <span class="sgei-dato__texto">Materias en curso</span>
            </div>
        </div>
    </div>
</div>

<!-- ============ NOTAS POR MATERIA ============
     Una tarjeta por materia; dentro, la tabla de evaluaciones.
     Buscar: filtra esa materia sola (data-filtro-tabla de app.js). -->
<?php if (!$materias): ?>
    <div class="alert alert-info" role="note">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <div>No hay materias registradas para <?= e($hijo['nombre']) ?> en este ciclo lectivo.</div>
    </div>
<?php endif; ?>

<?php foreach ($materias as $materia):
    // Promedio ponderado de las notas ya calificadas de esta materia
    $sumaPonderada = 0; $pesoTotal = 0;
    foreach ($materia['evaluaciones'] as $ev) {
        if ($ev['nota'] !== null) { $sumaPonderada += $ev['nota'] * $ev['ponderacion']; $pesoTotal += $ev['ponderacion']; }
    }
    $promedioMateria = $pesoTotal > 0 ? round($sumaPonderada / $pesoTotal, 2) : null;
    $idTabla = 'tablaMateria' . (int) $materia['id'];
    ?>
    <section class="card mb-4" aria-labelledby="tituloMateria<?= (int) $materia['id'] ?>">
        <div class="card-header">
            <i class="bi bi-book" aria-hidden="true"></i>
            <h2 id="tituloMateria<?= (int) $materia['id'] ?>"><?= e($materia['nombre']) ?></h2>
            <span class="badge text-bg-warning ms-auto d-none d-md-inline">
                <?= $promedioMateria !== null ? 'Promedio: ' . number_format($promedioMateria, 2, ',', '') : 'Sin notas todavía' ?>
            </span>
        </div>

        <!-- Datos de la materia y su situación (materia_alumno) -->
        <div class="card-body border-bottom">
            <div class="row g-2 small">
                <div class="col-6 col-md-3">
                    <span class="text-body-secondary d-block">Docente</span>
                    <strong><?= e($materia['docente']) ?></strong>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-body-secondary d-block">Horas semanales</span>
                    <strong><?= (int) $materia['horas_semanales'] ?> h</strong>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-body-secondary d-block">Situación</span>
                    <span class="badge-estado <?= e($tonoMaEstado[$materia['ma_estado']] ?? 'estado-neutro') ?>">
                        <?= e(ucfirst($materia['ma_estado'])) ?>
                    </span>
                </div>
                <div class="col-6 col-md-3">
                    <span class="text-body-secondary d-block">Nota final (mín. <?= number_format($notaMinima, 2, ',', '') ?>)</span>
                    <?php if ($materia['ma_nota_final'] !== null): ?>
                        <span class="badge-estado <?= $materia['ma_nota_final'] >= $notaMinima ? 'estado-positivo' : 'estado-negativo' ?>">
                            <?= number_format($materia['ma_nota_final'], 2, ',', '') ?>
                        </span>
                    <?php else: ?>
                        <span class="text-body-secondary">Aún no registrada</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Filtro propio de la materia -->
        <div class="card-body sgei-filtros border-bottom">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input type="search" class="form-control"
                       placeholder="Buscar evaluación en <?= e($materia['nombre']) ?>…"
                       aria-label="Buscar evaluación en <?= e($materia['nombre']) ?>"
                       data-filtro-tabla="#<?= e($idTabla) ?>">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-sgei tabla-apilable" id="<?= e($idTabla) ?>">
                <caption class="visually-hidden">Evaluaciones y notas de <?= e($materia['nombre']) ?></caption>
                <thead>
                    <tr>
                        <th scope="col">Evaluación</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Pondera</th>
                        <th scope="col">Nota</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Observación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materia['evaluaciones'] as $ev):
                        $fechaMostrar = $ev['fecha_realizada'] ?? $ev['fecha_programada'];
                        ?>
                        <tr>
                            <td data-label="Evaluación" class="fw-semibold"><?= e($ev['titulo']) ?></td>
                            <td data-label="Tipo"><?= e($ev['tipo']) ?></td>
                            <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($fechaMostrar))) ?></td>
                            <td data-label="Pondera"><?= (int) $ev['ponderacion'] ?>%</td>
                            <td data-label="Nota">
                                <?php if ($ev['nota'] !== null): ?>
                                    <span class="badge-estado <?= $ev['nota'] >= $notaMinima ? 'estado-positivo' : 'estado-negativo' ?>">
                                        <?= number_format($ev['nota'], 2, ',', '') ?>
                                    </span>
                                <?php elseif ($ev['presente'] !== null && (int) $ev['presente'] === 0): ?>
                                    <span class="badge-estado estado-negativo">Ausente</span>
                                <?php else: ?>
                                    <span class="text-body-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Estado">
                                <span class="badge-estado <?= e($tonoEvaluacion[$ev['estado']] ?? 'estado-neutro') ?>"><?= e($ev['estado']) ?></span>
                            </td>
                            <td data-label="Observación"><?= e($ev['observacion'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="fila-sin-resultados" hidden>
                        <td colspan="7"><i class="bi bi-search me-1" aria-hidden="true"></i> No hay evaluaciones que coincidan con la búsqueda.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>

<!-- ============ AYUDA ============ -->
<div class="alert alert-info" role="note">
    <i class="bi bi-info-circle" aria-hidden="true"></i>
    <div>
        <strong>¿Tenés dudas sobre una nota?</strong> Escribile al docente de la materia
        desde <a href="<?= e(sgei_url('views/comunicaciones/mensajes.php')) ?>">Mensajes con docentes</a>
        o consultá en secretaría. Las notas las carga el docente; acá solo se muestran.
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>