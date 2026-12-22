<?php
/**
 * SGEI – views/horarios/asignar.php  (ROL: administrativo)
 * Muestra la grilla semanal y la tabla de horarios de la división
 * elegida, y un formulario para agregar un horario nuevo
 * (docente + materia + día + horario + aula + tipo de clase).
 * Tablas usadas: horarios, docente_materia_division, materias,
 *                divisiones, personas
 * Consulta que armará el profesor para reemplazar los datos de ejemplo:
 *   SELECT h.id, h.docente_materia_division_id, h.dia_semana,
 *          TIME_FORMAT(h.hora_inicio, '%H:%i') AS hora_inicio,
 *          TIME_FORMAT(h.hora_fin, '%H:%i')    AS hora_fin,
 *          h.aula_fisica, h.tipo_clase,
 *          dmd.docente_persona_id, dmd.materia_id, dmd.division_id,
 *          dmd.ciclo_lectivo_id,
 *          m.nombre AS materia,
 *          CONCAT(p.apellido, ', ', p.nombre) AS docente,
 *          d.codigo AS division, d.turno
 *   FROM horarios h
 *   JOIN docente_materia_division dmd ON dmd.id = h.docente_materia_division_id
 *   JOIN materias   m  ON m.id  = dmd.materia_id
 *   JOIN personas   p  ON p.id  = dmd.docente_persona_id
 *   JOIN divisiones d  ON d.id  = dmd.division_id
 *   WHERE dmd.division_id = :division_id
 *   ORDER BY FIELD(h.dia_semana, 'Lunes','Martes','Miercoles','Jueves','Viernes','Sabado'),
 *            h.hora_inicio;
 */
$tituloPagina  = 'Asignación de horarios';
$rol           = 'administrativo';
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/horarios/asignar.php';

/* ---------------------------------------------------------------------
 * DATOS DE EJEMPLO (después salen de la base con la consulta de arriba)
 * ------------------------------------------------------------------- */
$divisiones = [
    1 => ['codigo' => '1A', 'turno' => 'Mañana'],
    2 => ['codigo' => '1B', 'turno' => 'Tarde'],
    3 => ['codigo' => '2A', 'turno' => 'Mañana'],
];

// docente_materia_division (id, docente, materia, division_id) — ciclo 2026
$asignaciones = [
    ['id' => 1, 'docente' => 'Pérez, Ana',       'materia' => 'Matemática', 'division_id' => 1],
    ['id' => 2, 'docente' => 'Ruiz, Javier',     'materia' => 'Lengua',     'division_id' => 1],
    ['id' => 3, 'docente' => 'Fernández, María', 'materia' => 'Historia',   'division_id' => 1],
    ['id' => 4, 'docente' => 'Torres, Lucas',    'materia' => 'Biología',   'division_id' => 2],
    ['id' => 5, 'docente' => 'Giménez, Sofía',   'materia' => 'Física',     'division_id' => 2],
    ['id' => 6, 'docente' => 'Morales, Diego',   'materia' => 'Química',    'division_id' => 3],
];

// horarios — las horas vienen de columnas TIME, se muestran como "HH:MM"
$horarios = [
    ['id' => 1,  'docente_materia_division_id' => 1, 'dia_semana' => 'Lunes',     'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Teorica'],
    ['id' => 2,  'docente_materia_division_id' => 2, 'dia_semana' => 'Lunes',     'hora_inicio' => '09:45', 'hora_fin' => '11:15', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Practica'],
    ['id' => 3,  'docente_materia_division_id' => 1, 'dia_semana' => 'Martes',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Teorica'],
    ['id' => 4,  'docente_materia_division_id' => 3, 'dia_semana' => 'Miercoles', 'hora_inicio' => '10:30', 'hora_fin' => '12:00', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
    ['id' => 5,  'docente_materia_division_id' => 2, 'dia_semana' => 'Jueves',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'aula_fisica' => 'Aula 3',  'tipo_clase' => 'Lab'],
    ['id' => 6,  'docente_materia_division_id' => 3, 'dia_semana' => 'Viernes',   'hora_inicio' => '08:00', 'hora_fin' => '09:00', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Practica'],
    ['id' => 7,  'docente_materia_division_id' => 1, 'dia_semana' => 'Sabado',    'hora_inicio' => '09:00', 'hora_fin' => '10:30', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Teorica'],
    ['id' => 8,  'docente_materia_division_id' => 4, 'dia_semana' => 'Lunes',     'hora_inicio' => '14:00', 'hora_fin' => '15:30', 'aula_fisica' => 'Aula 8',  'tipo_clase' => 'Teorica'],
    ['id' => 9,  'docente_materia_division_id' => 5, 'dia_semana' => 'Martes',    'hora_inicio' => '15:00', 'hora_fin' => '16:30', 'aula_fisica' => 'Lab 2',   'tipo_clase' => 'Lab'],
    ['id' => 10, 'docente_materia_division_id' => 6, 'dia_semana' => 'Jueves',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'aula_fisica' => 'Lab 1',   'tipo_clase' => 'Practica'],
];

$dias  = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
$tipos = ['Teorica', 'Practica', 'Lab'];

$asignacionPorId = [];
foreach ($asignaciones as $a) {
    $asignacionPorId[$a['id']] = $a;
}

/* ---------------------------------------------------------------------
 * DIVISIÓN ELEGIDA (selector con form GET, name="division_id")
 * ------------------------------------------------------------------- */
$divisionPedida = (int) ($_GET['division_id'] ?? 0);
$divisionId     = array_key_exists($divisionPedida, $divisiones) ? $divisionPedida : 1;
$division       = $divisiones[$divisionId];

/* Asignaciones (docente + materia) de la división elegida */
$asignacionesDivision = array_filter(
    $asignaciones,
    fn(array $a): bool => $a['division_id'] === $divisionId
);

/* Horarios de la división elegida, ordenados por día y hora */
$horariosDivision = array_values(array_filter(
    $horarios,
    fn(array $h): bool => ($asignacionPorId[$h['docente_materia_division_id']]['division_id'] ?? 0) === $divisionId
));
$ordenDias = array_flip($dias);
usort($horariosDivision, function (array $a, array $b) use ($ordenDias): int {
    return [$ordenDias[$a['dia_semana']] ?? 99, $a['hora_inicio']]
        <=> [$ordenDias[$b['dia_semana']] ?? 99, $b['hora_inicio']];
});

/* Filas de la grilla: una por hora en punto en que EMPIEZA algún
   horario (09:45 → fila 09:00). Solo las horas que tienen horarios. */
$horas = [];
foreach ($horariosDivision as $h) {
    $horas[substr($h['hora_inicio'], 0, 2) . ':00'] = true;
}
$horas  = array_keys($horas);
sort($horas);

$celdas = [];
foreach ($horariosDivision as $h) {
    $horaFila = substr($h['hora_inicio'], 0, 2) . ':00';
    $celdas[$horaFila][$h['dia_semana']][] = $h;
}

require __DIR__ . '/../layouts/header.php';
?>

<!-- ============ ENCABEZADO DE LA PANTALLA ============ -->
<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/administrativo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Asignación de horarios</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Asignación de horarios</h1>
        <p class="sgei-subtitulo">Grilla semanal y carga de horarios por división · Ciclo lectivo 2026</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <a href="#formHorario" class="btn btn-destacado"><i class="bi bi-calendar-plus" aria-hidden="true"></i> Agregar horario</a>
    </div>
</div>

<!-- ============ SELECTOR DE DIVISIÓN (form GET) ============ -->
<section class="card mb-4" aria-labelledby="tituloDivision">
    <div class="card-header card-header-claro">
        <i class="bi bi-grid-3x3-gap text-sgei-azul" aria-hidden="true"></i>
        <h2 id="tituloDivision">División</h2>
    </div>
    <div class="card-body">
        <form method="get" action="<?= e(sgei_url('views/horarios/asignar.php')) ?>" class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label for="division_id" class="form-label">Elegí la división para ver su horario</label>
                <select id="division_id" name="division_id" class="form-select">
                    <?php foreach ($divisiones as $id => $d): ?>
                        <option value="<?= (int) $id ?>" <?= $id === $divisionId ? 'selected' : '' ?>>
                            <?= e($d['codigo'] . ' – Turno ' . $d['turno']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search" aria-hidden="true"></i> Ver horarios
                </button>
            </div>
        </form>
    </div>
</section>

<!-- ============ GRILLA SEMANAL (se oculta en celular: queda la tabla) ============ -->
<section class="card mb-4" aria-labelledby="tituloGrilla">
    <div class="card-header">
        <i class="bi bi-calendar-week" aria-hidden="true"></i>
        <h2 id="tituloGrilla">Grilla semanal · <?= e($division['codigo'] . ' (Turno ' . $division['turno'] . ')') ?></h2>
        <span class="badge text-bg-warning ms-auto">
            <?= count($horariosDivision) ?> horarios
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-sgei mb-0 d-none d-md-table">
            <caption class="visually-hidden">Grilla semanal de horarios de la división <?= e($division['codigo']) ?></caption>
            <thead>
                <tr>
                    <th scope="col">Hora</th>
                    <?php foreach ($dias as $dia): ?>
                        <th scope="col"><?= e($dia) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horas as $horaFila): ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><?= e($horaFila) ?></td>
                        <?php foreach ($dias as $dia): ?>
                            <td>
                                <?php if (!empty($celdas[$horaFila][$dia])): ?>
                                    <?php foreach ($celdas[$horaFila][$dia] as $h):
                                        $a = $asignacionPorId[$h['docente_materia_division_id']] ?? ['materia' => '—', 'docente' => '—'];
                                        ?>
                                        <div class="small mb-1">
                                            <strong><?= e($a['materia']) ?></strong><br>
                                            <?= e($h['hora_inicio']) ?> – <?= e($h['hora_fin']) ?><br>
                                            <?= e($a['docente']) ?> · <?= e($h['aula_fisica'] !== '' ? $h['aula_fisica'] : '—') ?> · <?= e($h['tipo_clase']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-body-secondary">—</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer d-md-none">
        <small class="text-body-secondary"><i class="bi bi-phone me-1" aria-hidden="true"></i>En celular usá la tabla de horarios de abajo.</small>
    </div>
</section>

<!-- ============ TABLA DE HORARIOS (tarjetitas en celular) ============ -->
<section class="card mb-4" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-list-check" aria-hidden="true"></i>
        <h2 id="tituloTabla">Horarios de <?= e($division['codigo']) ?></h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable" id="tablaHorarios">
            <caption class="visually-hidden">Listado de horarios de la división <?= e($division['codigo']) ?></caption>
            <thead>
                <tr>
                    <th scope="col">Día</th>
                    <th scope="col">Horario</th>
                    <th scope="col">Materia</th>
                    <th scope="col">Docente</th>
                    <th scope="col">Aula</th>
                    <th scope="col">Tipo de clase</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($horariosDivision as $h):
                    $a = $asignacionPorId[$h['docente_materia_division_id']] ?? ['materia' => '—', 'docente' => '—'];
                    ?>
                    <tr>
                        <td data-label="Día" class="fw-semibold"><?= e($h['dia_semana']) ?></td>
                        <td data-label="Horario"><?= e($h['hora_inicio']) ?> – <?= e($h['hora_fin']) ?></td>
                        <td data-label="Materia"><?= e($a['materia']) ?></td>
                        <td data-label="Docente"><?= e($a['docente']) ?></td>
                        <td data-label="Aula"><?= e($h['aula_fisica'] !== '' ? $h['aula_fisica'] : '—') ?></td>
                        <td data-label="Tipo de clase"><?= e($h['tipo_clase']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$horariosDivision): ?>
                    <tr class="fila-sin-resultados">
                        <td colspan="6"><i class="bi bi-calendar-x me-1" aria-hidden="true"></i> Todavía no hay horarios cargados para esta división.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- ============ FORMULARIO: AGREGAR HORARIO ============ -->
<div class="row">
    <div class="col-12 col-xl-8">
        <section class="card" id="formHorario" aria-labelledby="tituloForm">
            <div class="card-header">
                <i class="bi bi-calendar-plus" aria-hidden="true"></i>
                <h2 id="tituloForm">Agregar horario · <?= e($division['codigo']) ?></h2>
            </div>
            <div class="card-body">
                <p class="text-body-secondary small">
                    Campos de la tabla <code>horarios</code>. Los campos con <strong>*</strong> son obligatorios.
                </p>

                <form method="post" action="<?= e(sgei_url('views/horarios/asignar.php')) ?>?division_id=<?= (int) $divisionId ?>"
                      class="needs-validation" id="formNuevoHorario" novalidate>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="docente_materia_division_id" class="form-label requerido">Materia – Docente</label>
                            <select id="docente_materia_division_id" name="docente_materia_division_id" class="form-select" required>
                                <option value="">Elegí la materia y el docente…</option>
                                <?php foreach ($asignacionesDivision as $a): ?>
                                    <option value="<?= (int) $a['id'] ?>"><?= e($a['materia'] . ' – ' . $a['docente']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Elegí la materia y el docente de esta división.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="dia_semana" class="form-label requerido">Día de la semana</label>
                            <select id="dia_semana" name="dia_semana" class="form-select" required>
                                <option value="">Elegí el día…</option>
                                <?php foreach ($dias as $dia): ?>
                                    <option value="<?= e($dia) ?>"><?= e($dia) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Elegí el día de la semana.</div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="hora_inicio" class="form-label requerido">Hora de inicio</label>
                            <input type="time" id="hora_inicio" name="hora_inicio" class="form-control" required>
                            <div class="invalid-feedback">Ingresá la hora de inicio.</div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="hora_fin" class="form-label requerido">Hora de fin</label>
                            <input type="time" id="hora_fin" name="hora_fin" class="form-control" required>
                            <div class="invalid-feedback">Ingresá una hora de fin mayor que la de inicio.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="aula_fisica" class="form-label">Aula</label>
                            <input type="text" id="aula_fisica" name="aula_fisica" class="form-control"
                                   maxlength="30" placeholder="Ej: Aula 12">
                            <div class="invalid-feedback">Como máximo 30 caracteres.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tipo_clase" class="form-label requerido">Tipo de clase</label>
                            <select id="tipo_clase" name="tipo_clase" class="form-select" required>
                                <option value="">Elegí el tipo…</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Elegí el tipo de clase.</div>
                        </div>
                    </div>

                    <div class="sgei-form-acciones">
                        <a href="<?= e(sgei_url('views/horarios/asignar.php')) ?>?division_id=<?= (int) $divisionId ?>" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="reset" class="btn btn-outline-primary"><i class="bi bi-eraser" aria-hidden="true"></i> Limpiar</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar horario</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<script>
/* Validación extra: la hora de fin tiene que ser mayor que la de inicio.
   Corre en fase de captura, ANTES que la validación de app.js, así el
   checkValidity() del sistema ya encuentra el campo marcado como inválido. */
(function () {
    'use strict';
    const form = document.getElementById('formNuevoHorario');
    const inicio = document.getElementById('hora_inicio');
    const fin = document.getElementById('hora_fin');

    function validarHoras() {
        if (inicio.value && fin.value && fin.value <= inicio.value) {
            fin.setCustomValidity('La hora de fin tiene que ser mayor que la de inicio.');
        } else {
            fin.setCustomValidity('');
        }
    }

    form.addEventListener('submit', validarHoras, true);
    inicio.addEventListener('change', validarHoras);
    fin.addEventListener('change', validarHoras);
})();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>