<?php
/**
 * =====================================================================
 * SGEI – views/horarios/estudiante.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * HORARIOS Y AVISOS: arriba, los avisos de "Falta profesor" y
 * "Suspension de clases" de su división; abajo, el horario semanal
 * (una tarjeta por día, se lee bien en celular). Solo lectura.
 *
 * Tablas usadas: horarios, docente_materia_division, materias, personas, avisos
 *
 * Consulta del horario que armará el profesor:
 *   SELECT h.dia_semana, h.hora_inicio, h.hora_fin, h.aula_fisica,
 *          h.tipo_clase, m.nombre AS materia, p.apellido AS docente
 *   FROM horarios h
 *   JOIN docente_materia_division dmd ON dmd.id = h.docente_materia_division_id
 *   JOIN materias m ON m.id = dmd.materia_id
 *   JOIN personas p ON p.id = dmd.docente_persona_id
 *   WHERE dmd.division_id = :division_del_alumno
 *   ORDER BY FIELD(h.dia_semana,'Lunes','Martes','Miercoles','Jueves','Viernes','Sabado'), h.hora_inicio
 * =====================================================================
 */
$tituloPagina  = 'Horarios y avisos';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/horarios/estudiante.php';

// ENUM dia_semana (sin tildes en la base) → cómo se muestra
$dias = ['Lunes' => 'Lunes', 'Martes' => 'Martes', 'Miercoles' => 'Miércoles', 'Jueves' => 'Jueves', 'Viernes' => 'Viernes', 'Sabado' => 'Sábado'];
$tipoClase = ['Teorica' => 'Teórica', 'Practica' => 'Práctica', 'Lab' => 'Laboratorio'];

// DATOS DE EJEMPLO (2A)
$horarios = [
    ['dia_semana' => 'Lunes',     'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Matemática', 'docente' => 'Giménez', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Lunes',     'hora_inicio' => '09:45', 'hora_fin' => '11:15', 'materia' => 'Lengua',     'docente' => 'Serrano', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Martes',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Historia',   'docente' => 'Roldán',  'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Martes',    'hora_inicio' => '09:45', 'hora_fin' => '11:15', 'materia' => 'Biología',   'docente' => 'Vega',    'aula_fisica' => 'Lab. 1',  'tipo_clase' => 'Lab'],
    ['dia_semana' => 'Miercoles', 'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Matemática', 'docente' => 'Giménez', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Practica'],
    ['dia_semana' => 'Jueves',    'hora_inicio' => '08:00', 'hora_fin' => '09:30', 'materia' => 'Inglés',     'docente' => 'Luna',    'aula_fisica' => 'Aula 7',  'tipo_clase' => 'Teorica'],
    ['dia_semana' => 'Jueves',    'hora_inicio' => '09:45', 'hora_fin' => '11:15', 'materia' => 'Lengua',     'docente' => 'Serrano', 'aula_fisica' => 'Aula 5',  'tipo_clase' => 'Practica'],
    ['dia_semana' => 'Viernes',   'hora_inicio' => '08:00', 'hora_fin' => '10:00', 'materia' => 'Ed. Física', 'docente' => 'Ferreyra','aula_fisica' => 'Gimnasio','tipo_clase' => 'Practica'],
];
$avisos = [
    ['titulo' => 'Falta la profesora de Matemática', 'contenido' => 'Hoy 2A sale 10:30.', 'tipo' => 'Falta profesor', 'prioridad' => 'Media', 'fecha_publicacion' => '2026-09-28 07:45'],
    ['titulo' => 'Suspensión de clases',              'contenido' => 'El viernes 2/10 no hay clases por jornada institucional.', 'tipo' => 'Suspension de clases', 'prioridad' => 'Alta', 'fecha_publicacion' => '2026-09-28 09:00'],
];
$porDia = array_fill_keys(array_keys($dias), []);
foreach ($horarios as $h) {
    $porDia[$h['dia_semana']][] = $h;
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/estudiante.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Horarios y avisos</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Horarios y avisos</h1>
        <p class="sgei-subtitulo">Horario semanal de 2° A y novedades del día.</p>
    </div>
</div>

<?php foreach ($avisos as $a): ?>
    <div class="alert <?= $a['prioridad'] === 'Alta' ? 'alert-warning' : 'alert-info' ?>" role="note">
        <i class="bi <?= $a['tipo'] === 'Falta profesor' ? 'bi-person-x' : 'bi-slash-circle' ?>" aria-hidden="true"></i>
        <div><strong><?= e($a['titulo']) ?>.</strong> <?= e($a['contenido']) ?>
            <small class="d-block text-body-secondary"><?= e(date('d/m/Y H:i', strtotime($a['fecha_publicacion']))) ?></small></div>
    </div>
<?php endforeach; ?>

<h2 class="sgei-subseccion mt-4">Horario semanal</h2>
<div class="row g-3">
    <?php foreach ($porDia as $dia => $clases): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <section class="card h-100" aria-labelledby="dia-<?= e($dia) ?>">
                <div class="card-header">
                    <i class="bi bi-calendar-day" aria-hidden="true"></i>
                    <h3 id="dia-<?= e($dia) ?>"><?= e($dias[$dia]) ?></h3>
                </div>
                <?php if (!$clases): ?>
                    <div class="card-body text-body-secondary">Sin clases.</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($clases as $c): ?>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between gap-2">
                                    <strong><?= e($c['materia']) ?></strong>
                                    <span class="text-nowrap"><?= e($c['hora_inicio']) ?>–<?= e($c['hora_fin']) ?></span>
                                </div>
                                <small class="text-body-secondary">Prof. <?= e($c['docente']) ?> · <?= e($c['aula_fisica']) ?> · <?= e($tipoClase[$c['tipo_clase']]) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
