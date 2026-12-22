<?php
/**
 * =====================================================================
 * SGEI – views/horarios/docente.php  (ROL: docente)
 * ---------------------------------------------------------------------
 * MI HORARIO: tabla semanal con las clases de la docente y, debajo, las
 * materias y divisiones a cargo. Solo lectura (el horario lo arma
 * Administrativo en views/horarios/asignar.php).
 *
 * Tablas usadas: horarios, docente_materia_division, materias, divisiones
 *
 * Consulta que armará el profesor:
 *   SELECT h.dia_semana, h.hora_inicio, h.hora_fin, h.aula_fisica,
 *          h.tipo_clase, m.nombre AS materia, d.codigo AS division
 *   FROM horarios h
 *   JOIN docente_materia_division dmd ON dmd.id = h.docente_materia_division_id
 *   JOIN materias m   ON m.id = dmd.materia_id
 *   JOIN divisiones d ON d.id = dmd.division_id
 *   WHERE dmd.docente_persona_id = :yo
 * =====================================================================
 */
$tituloPagina  = 'Mi horario';
$rol           = 'docente';          // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Laura Giménez';
$paginaActiva  = 'views/horarios/docente.php';

$dias = ['Lunes' => 'Lunes', 'Martes' => 'Martes', 'Miercoles' => 'Miércoles', 'Jueves' => 'Jueves', 'Viernes' => 'Viernes', 'Sabado' => 'Sábado'];
$tipoClase = ['Teorica' => 'Teórica', 'Practica' => 'Práctica', 'Lab' => 'Laboratorio'];

// DATOS DE EJEMPLO
$horarios = [
    ['dia_semana' => 'Lunes',     'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Matemática', 'division' => '2A', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Lunes',     'hora_inicio' => '10:30', 'hora_fin' => '12:00', 'materia' => 'Matemática', 'division' => '1A', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Martes',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Matemática', 'division' => '1A', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Practica'],
    ['dia_semana' => 'Miercoles', 'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Matemática', 'division' => '2A', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Practica'],
    ['dia_semana' => 'Jueves',    'hora_inicio' => '09:45', 'hora_fin' => '11:15', 'materia' => 'Matemática', 'division' => '1A', 'aula_fisica' => 'Aula 12', 'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Viernes',   'hora_inicio' => '10:30', 'hora_fin' => '12:00', 'materia' => 'Matemática', 'division' => '2A', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
];
$acargo = [
    ['materia' => 'Matemática', 'division' => '1A', 'turno' => 'Mañana', 'horas_semanales' => 5],
    ['materia' => 'Matemática', 'division' => '2A', 'turno' => 'Mañana', 'horas_semanales' => 5],
];
usort($horarios, fn($a, $b) => [array_search($a['dia_semana'], array_keys($dias)), $a['hora_inicio']] <=> [array_search($b['dia_semana'], array_keys($dias)), $b['hora_inicio']]);

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/docente.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Mi horario</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Mi horario</h1>
        <p class="sgei-subtitulo">Tus clases de la semana. Si hay un error, avisá a Administración.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button>
    </div>
</div>

<section class="card mb-4" aria-labelledby="tituloSemana">
    <div class="card-header"><i class="bi bi-calendar-week" aria-hidden="true"></i><h2 id="tituloSemana">Semana</h2>
        <span class="badge text-bg-warning ms-auto"><?= count($horarios) ?> clases</span></div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Horario semanal</caption>
            <thead><tr><th scope="col">Día</th><th scope="col">Horario</th><th scope="col">Materia</th><th scope="col">División</th><th scope="col">Aula</th><th scope="col">Tipo</th></tr></thead>
            <tbody>
                <?php foreach ($horarios as $h): ?>
                    <tr>
                        <td data-label="Día" class="fw-semibold"><?= e($dias[$h['dia_semana']]) ?></td>
                        <td data-label="Horario"><?= e($h['hora_inicio']) ?> – <?= e($h['hora_fin']) ?></td>
                        <td data-label="Materia"><?= e($h['materia']) ?></td>
                        <td data-label="División"><?= e($h['division']) ?></td>
                        <td data-label="Aula"><?= e($h['aula_fisica']) ?></td>
                        <td data-label="Tipo"><?= e($tipoClase[$h['tipo_clase']]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<h2 class="sgei-subseccion">Materias y divisiones a cargo</h2>
<div class="row g-3">
    <?php foreach ($acargo as $a): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="sgei-dato sgei-dato--blanco">
                <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-easel"></i></span>
                <div><span class="sgei-dato__numero"><?= e($a['division']) ?></span><span class="sgei-dato__texto"><?= e($a['materia']) ?> · <?= e($a['turno']) ?> · <?= (int) $a['horas_semanales'] ?> h semanales</span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
