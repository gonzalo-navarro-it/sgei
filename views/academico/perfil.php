<?php
/**
 * =====================================================================
 * SGEI – views/academico/perfil.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * PERFIL ACADÉMICO: situación de cada materia del alumno logueado
 * (estado, nota final, promedio de parciales y faltas) + tarjetas de
 * resumen. Solo lectura.
 *
 * Tablas usadas: materia_alumno, materias, notas, evaluaciones,
 *                asistencias_alumnos
 *
 * Consulta que armará el profesor (por materia de la matrícula activa):
 *   SELECT m.nombre, m.anio_plan, ma.estado, ma.nota_final,
 *          AVG(n.nota) AS promedio,
 *          SUM(a.estado = 'Ausente') AS faltas
 *   FROM materia_alumno ma
 *   JOIN materias m ON m.id = ma.materia_id
 *   LEFT JOIN evaluaciones ev ON ...  LEFT JOIN notas n ON ...
 *   LEFT JOIN asistencias_alumnos a ON a.matricula_id = ma.matricula_id AND a.materia_id = m.id
 *   WHERE ma.matricula_id = :matricula_del_alumno
 *   GROUP BY ma.id
 * =====================================================================
 */
$tituloPagina  = 'Perfil académico';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/academico/perfil.php';

$tonoEstado = ['aprobada' => 'estado-positivo', 'regular' => 'estado-positivo', 'cursando' => 'estado-info', 'pendiente' => 'estado-atencion', 'libre' => 'estado-negativo'];
$notaMinima = 6.00;

// DATOS DE EJEMPLO
$materias = [
    ['nombre' => 'Matemática',      'anio_plan' => 2, 'estado' => 'cursando',  'nota_final' => null, 'promedio' => 7.75, 'faltas' => 2],
    ['nombre' => 'Lengua',          'anio_plan' => 2, 'estado' => 'regular',   'nota_final' => 6.50, 'promedio' => 6.50, 'faltas' => 1],
    ['nombre' => 'Historia',        'anio_plan' => 2, 'estado' => 'cursando',  'nota_final' => null, 'promedio' => 9.00, 'faltas' => 0],
    ['nombre' => 'Biología',        'anio_plan' => 2, 'estado' => 'aprobada',  'nota_final' => 8.00, 'promedio' => 8.20, 'faltas' => 1],
    ['nombre' => 'Inglés',          'anio_plan' => 2, 'estado' => 'cursando',  'nota_final' => null, 'promedio' => 5.50, 'faltas' => 3],
    ['nombre' => 'Matemática (1°)', 'anio_plan' => 1, 'estado' => 'pendiente', 'nota_final' => null, 'promedio' => 4.50, 'faltas' => 0],
    ['nombre' => 'Ed. Tecnológica', 'anio_plan' => 1, 'estado' => 'libre',     'nota_final' => null, 'promedio' => null, 'faltas' => 12],
];
$conPromedio = array_filter(array_column($materias, 'promedio'), fn($p) => $p !== null);
$promedioGeneral = $conPromedio ? array_sum($conPromedio) / count($conPromedio) : 0;
$faltasTotales = array_sum(array_column($materias, 'faltas'));
$aprobadas = count(array_filter($materias, fn($m) => $m['estado'] === 'aprobada'));
$nota = fn(?float $n): string => $n === null ? '—' : number_format($n, 2, ',', '.');

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/estudiante.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Perfil académico</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Perfil académico</h1>
        <p class="sgei-subtitulo">Ezequiel Fernández · 2° A · Situación de tus materias.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="sgei-dato">
        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-star"></i></span>
        <div><span class="sgei-dato__numero"><?= e($nota($promedioGeneral)) ?></span><span class="sgei-dato__texto">Promedio general</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="sgei-dato sgei-dato--blanco">
        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-percent"></i></span>
        <div><span class="sgei-dato__numero">92 %</span><span class="sgei-dato__texto">Asistencia</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="sgei-dato sgei-dato--blanco">
        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-person-x"></i></span>
        <div><span class="sgei-dato__numero"><?= (int) $faltasTotales ?></span><span class="sgei-dato__texto">Faltas en el año</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="sgei-dato sgei-dato--blanco">
        <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
        <div><span class="sgei-dato__numero"><?= (int) $aprobadas ?></span><span class="sgei-dato__texto">Materias aprobadas</span></div></div></div>
</div>

<section class="card" aria-labelledby="tituloTabla">
    <div class="card-header">
        <i class="bi bi-journal-text" aria-hidden="true"></i>
        <h2 id="tituloTabla">Mis materias</h2>
        <span class="badge text-bg-warning ms-auto"><?= count($materias) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Situación de cada materia</caption>
            <thead><tr><th scope="col">Materia</th><th scope="col">Año</th><th scope="col">Estado</th><th scope="col">Nota final</th><th scope="col">Promedio parciales</th><th scope="col">Faltas</th></tr></thead>
            <tbody>
                <?php foreach ($materias as $m): ?>
                    <tr>
                        <td data-label="Materia" class="fw-semibold"><?= e($m['nombre']) ?></td>
                        <td data-label="Año"><?= (int) $m['anio_plan'] ?>°</td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$m['estado']]) ?>"><?= e(ucfirst($m['estado'])) ?></span></td>
                        <td data-label="Nota final"><?= e($nota($m['nota_final'])) ?></td>
                        <td data-label="Promedio parciales">
                            <?php if ($m['promedio'] !== null && $m['promedio'] < $notaMinima): ?>
                                <span class="badge-estado estado-negativo"><?= e($nota($m['promedio'])) ?></span>
                            <?php else: ?>
                                <?= e($nota($m['promedio'])) ?>
                            <?php endif; ?>
                        </td>
                        <td data-label="Faltas"><?= (int) $m['faltas'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer"><small class="text-body-secondary">Nota mínima de aprobación: 6,00 · Las materias pendientes se rinden en mesa de final.</small></div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
