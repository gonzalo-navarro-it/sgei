<?php
/**
 * =====================================================================
 * SGEI – views/reportes/institucional.php  (ROL: directivo)
 * ---------------------------------------------------------------------
 * REPORTES INSTITUCIONALES: tres reportes imprimibles con números de
 * ejemplo. Sin formularios ni librerías de gráficos (las barras son
 * "progress" de Bootstrap).
 *   1) Alumnos por división      → matriculas + divisiones
 *   2) % de asistencia por división → asistencias_alumnos + matriculas
 *   3) Promedio de notas por materia → notas + evaluaciones + materias
 * =====================================================================
 */
$tituloPagina  = 'Reportes';
$rol           = 'directivo';        // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/reportes/institucional.php';

// DATOS DE EJEMPLO
$alumnosPorDivision = ['1A' => 33, '1B' => 26, '2A' => 31, '2B' => 22, '3A' => 27, '4N' => 14];
$asistenciaPorDivision = ['1A' => 94, '1B' => 81, '2A' => 90, '2B' => 86, '3A' => 88, '4N' => 76];
$promedioPorMateria = ['Matemática' => 6.42, 'Lengua' => 7.15, 'Historia' => 7.60, 'Biología' => 6.95, 'Física' => 5.80, 'Química' => 6.10];
$notaMinima = 6.00;
$fechaReporte = date('d/m/Y');

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/directivo.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reportes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Reportes institucionales</h1>
        <p class="sgei-subtitulo">Ciclo lectivo 2026 · Generado el <?= e($fechaReporte) ?> · Datos de ejemplo.</p>
    </div>
    <div class="sgei-encabezado__acciones">
        <button type="button" class="btn btn-destacado" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir todo</button>
    </div>
</div>

<div class="row g-4">
    <!-- 1) Alumnos por división -->
    <div class="col-12 col-xl-4">
        <section class="card h-100" aria-labelledby="rep1">
            <div class="card-header"><i class="bi bi-people" aria-hidden="true"></i><h2 id="rep1">Alumnos por división</h2></div>
            <div class="table-responsive">
                <table class="table table-sgei tabla-apilable mb-0">
                    <caption class="visually-hidden">Cantidad de alumnos activos por división</caption>
                    <thead><tr><th scope="col">División</th><th scope="col">Alumnos</th><th scope="col">Proporción</th></tr></thead>
                    <tbody>
                        <?php $max = max($alumnosPorDivision); foreach ($alumnosPorDivision as $div => $cant): ?>
                            <tr>
                                <td data-label="División" class="fw-semibold"><?= e($div) ?></td>
                                <td data-label="Alumnos"><?= (int) $cant ?></td>
                                <td data-label="Proporción"><div class="progress" role="progressbar" aria-label="<?= e($div) ?>" aria-valuenow="<?= (int) $cant ?>" aria-valuemin="0" aria-valuemax="<?= (int) $max ?>"><div class="progress-bar" style="width: <?= (int) round($cant * 100 / $max) ?>%"></div></div></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr><th scope="row">Total</th><td colspan="2" class="fw-bold"><?= array_sum($alumnosPorDivision) ?> alumnos</td></tr></tfoot>
                </table>
            </div>
            <div class="card-footer text-end"><button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button></div>
        </section>
    </div>

    <!-- 2) Asistencia por división -->
    <div class="col-12 col-xl-4">
        <section class="card h-100" aria-labelledby="rep2">
            <div class="card-header"><i class="bi bi-clipboard-check" aria-hidden="true"></i><h2 id="rep2">Asistencia por división</h2></div>
            <div class="table-responsive">
                <table class="table table-sgei tabla-apilable mb-0">
                    <caption class="visually-hidden">Porcentaje de asistencia por división</caption>
                    <thead><tr><th scope="col">División</th><th scope="col">Asistencia</th><th scope="col">Situación</th></tr></thead>
                    <tbody>
                        <?php foreach ($asistenciaPorDivision as $div => $pct): ?>
                            <tr>
                                <td data-label="División" class="fw-semibold"><?= e($div) ?></td>
                                <td data-label="Asistencia"><?= (int) $pct ?> %</td>
                                <td data-label="Situación"><span class="badge-estado <?= $pct >= 85 ? 'estado-positivo' : ($pct >= 80 ? 'estado-atencion' : 'estado-negativo') ?>"><?= $pct >= 85 ? 'Buena' : ($pct >= 80 ? 'Regular' : 'Baja') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-end"><button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button></div>
        </section>
    </div>

    <!-- 3) Promedio por materia -->
    <div class="col-12 col-xl-4">
        <section class="card h-100" aria-labelledby="rep3">
            <div class="card-header"><i class="bi bi-journal-text" aria-hidden="true"></i><h2 id="rep3">Promedio de notas por materia</h2></div>
            <div class="table-responsive">
                <table class="table table-sgei tabla-apilable mb-0">
                    <caption class="visually-hidden">Promedio de notas por materia</caption>
                    <thead><tr><th scope="col">Materia</th><th scope="col">Promedio</th><th scope="col">Situación</th></tr></thead>
                    <tbody>
                        <?php foreach ($promedioPorMateria as $materia => $prom): ?>
                            <tr>
                                <td data-label="Materia" class="fw-semibold"><?= e($materia) ?></td>
                                <td data-label="Promedio"><?= e(number_format($prom, 2, ',', '.')) ?></td>
                                <td data-label="Situación"><span class="badge-estado <?= $prom >= 7 ? 'estado-positivo' : ($prom >= $notaMinima ? 'estado-atencion' : 'estado-negativo') ?>"><?= $prom >= $notaMinima ? 'Aprobado' : 'Bajo la mínima' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-end"><button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button></div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
