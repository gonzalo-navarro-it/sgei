<?php
/**
 * =====================================================================
 * SGEI – views/evaluaciones/calendario.php  (ROL: estudiante)
 * ---------------------------------------------------------------------
 * TRABAJOS PRÁCTICOS Y EXÁMENES del alumno: "Próximas" (fecha futura)
 * y "Realizadas" (con la nota). Filtros por materia y tipo.
 *
 * Tablas usadas: evaluaciones, docente_materia_division, materias, notas
 *
 * Consulta que armará el profesor:
 *   SELECT ev.titulo, ev.tipo, ev.fecha_programada, ev.fecha_realizada,
 *          ev.estado, m.nombre AS materia, n.nota
 *   FROM evaluaciones ev
 *   JOIN docente_materia_division dmd ON dmd.id = ev.docente_materia_division_id
 *   JOIN materias m ON m.id = dmd.materia_id
 *   LEFT JOIN notas n ON n.evaluacion_id = ev.id AND n.matricula_id = :matricula
 *   WHERE dmd.division_id = :division_del_alumno
 *   ORDER BY ev.fecha_programada
 * =====================================================================
 */
$tituloPagina  = 'TP y exámenes';
$rol           = 'estudiante';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Ezequiel Fernández';
$paginaActiva  = 'views/evaluaciones/calendario.php';

// ENUM de la base
$tipos = ['Examen', 'TP', 'Trabajo Práctico', 'Parcial', 'Final', 'Recuperatorio'];
$tonoEstado = ['Programada' => 'estado-info', 'Realizada' => 'estado-atencion', 'Calificada' => 'estado-positivo', 'Cerrada' => 'estado-neutro'];
$notaMinima = 6.00;

// DATOS DE EJEMPLO
$evaluaciones = [
    ['titulo' => 'Recuperatorio Parcial 1',  'tipo' => 'Recuperatorio',    'materia' => 'Matemática', 'fecha_programada' => '2026-10-02', 'fecha_realizada' => null,         'estado' => 'Programada', 'nota' => null],
    ['titulo' => 'TP La Revolución de Mayo', 'tipo' => 'Trabajo Práctico', 'materia' => 'Historia',   'fecha_programada' => '2026-10-06', 'fecha_realizada' => null,         'estado' => 'Programada', 'nota' => null],
    ['titulo' => 'Examen de lectura',        'tipo' => 'Examen',           'materia' => 'Lengua',     'fecha_programada' => '2026-10-14', 'fecha_realizada' => null,         'estado' => 'Programada', 'nota' => null],
    ['titulo' => 'Parcial 2',                'tipo' => 'Parcial',          'materia' => 'Matemática', 'fecha_programada' => '2026-09-18', 'fecha_realizada' => '2026-09-18', 'estado' => 'Realizada',  'nota' => null],
    ['titulo' => 'TP Célula',                'tipo' => 'TP',               'materia' => 'Biología',   'fecha_programada' => '2026-09-10', 'fecha_realizada' => '2026-09-10', 'estado' => 'Calificada', 'nota' => 8.50],
    ['titulo' => 'Parcial 1',                'tipo' => 'Parcial',          'materia' => 'Inglés',     'fecha_programada' => '2026-08-27', 'fecha_realizada' => '2026-08-27', 'estado' => 'Calificada', 'nota' => 5.50],
    ['titulo' => 'Examen integrador',        'tipo' => 'Final',            'materia' => 'Lengua',     'fecha_programada' => '2026-07-22', 'fecha_realizada' => '2026-07-22', 'estado' => 'Cerrada',    'nota' => 6.50],
];
$hoy = date('Y-m-d');
$proximas   = array_filter($evaluaciones, fn($e) => $e['fecha_programada'] >= $hoy);
$realizadas = array_filter($evaluaciones, fn($e) => $e['fecha_programada'] < $hoy);
$materias = array_values(array_unique(array_column($evaluaciones, 'materia')));
sort($materias);

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/estudiante.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">TP y exámenes</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Trabajos prácticos y exámenes</h1>
        <p class="sgei-subtitulo">Lo que viene y lo que ya rendiste, con tu nota.</p>
    </div>
</div>

<section class="card mb-4" aria-label="Filtros">
    <div class="card-body sgei-filtros">
        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <label for="filtroMateria" class="form-label">Materia</label>
                <select id="filtroMateria" class="form-select" data-filtro-tabla="#tablaProximas" data-filtro-campo="materia">
                    <option value="">Todas las materias</option>
                    <?php foreach ($materias as $m): ?><option value="<?= e($m) ?>"><?= e($m) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-sm-6">
                <label for="filtroTipo" class="form-label">Tipo</label>
                <select id="filtroTipo" class="form-select" data-filtro-tabla="#tablaProximas" data-filtro-campo="tipo">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $t): ?><option value="<?= e($t) ?>"><?= e($t) ?></option><?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</section>

<?php foreach (['Próximas' => ['tablaProximas', $proximas, 'bi-calendar-event'], 'Realizadas' => ['tablaRealizadas', $realizadas, 'bi-check2-square']] as $titulo => [$idTabla, $filas, $icono]): ?>
    <section class="card mb-4" aria-labelledby="titulo-<?= e($idTabla) ?>">
        <div class="card-header">
            <i class="bi <?= e($icono) ?>" aria-hidden="true"></i>
            <h2 id="titulo-<?= e($idTabla) ?>"><?= e($titulo) ?></h2>
            <span class="badge text-bg-warning ms-auto"><span data-contador-tabla="#<?= e($idTabla) ?>"><?= count($filas) ?></span></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-sgei tabla-apilable" id="<?= e($idTabla) ?>">
                <caption class="visually-hidden">Evaluaciones <?= e(mb_strtolower($titulo)) ?></caption>
                <thead><tr><th scope="col">Fecha</th><th scope="col">Materia</th><th scope="col">Evaluación</th><th scope="col">Tipo</th><th scope="col">Estado</th><th scope="col">Nota</th></tr></thead>
                <tbody>
                    <?php foreach ($filas as $ev): ?>
                        <tr data-materia="<?= e($ev['materia']) ?>" data-tipo="<?= e($ev['tipo']) ?>">
                            <td data-label="Fecha"><?= e(date('d/m/Y', strtotime($ev['fecha_programada']))) ?></td>
                            <td data-label="Materia"><?= e($ev['materia']) ?></td>
                            <td data-label="Evaluación" class="fw-semibold"><?= e($ev['titulo']) ?></td>
                            <td data-label="Tipo"><?= e($ev['tipo']) ?></td>
                            <td data-label="Estado"><span class="badge-estado <?= e($tonoEstado[$ev['estado']]) ?>"><?= e($ev['estado']) ?></span></td>
                            <td data-label="Nota">
                                <?php if ($ev['nota'] === null): ?><span class="text-body-secondary">—</span>
                                <?php else: ?><span class="badge-estado <?= $ev['nota'] >= $notaMinima ? 'estado-positivo' : 'estado-negativo' ?>"><?= e(number_format($ev['nota'], 2, ',', '.')) ?></span><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="fila-sin-resultados" hidden><td colspan="6">No hay evaluaciones con esos filtros.</td></tr>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>

<script>
/* Los mismos filtros aplican también a la tabla de realizadas */
['filtroMateria', 'filtroTipo'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => {
        const materia = document.getElementById('filtroMateria').value;
        const tipo = document.getElementById('filtroTipo').value;
        let visibles = 0;
        document.querySelectorAll('#tablaRealizadas tbody tr:not(.fila-sin-resultados)').forEach((tr) => {
            const ok = (!materia || tr.dataset.materia === materia) && (!tipo || tr.dataset.tipo === tipo);
            tr.hidden = !ok;
            if (ok) visibles++;
        });
        document.querySelector('#tablaRealizadas .fila-sin-resultados').hidden = visibles !== 0;
        document.querySelector('[data-contador-tabla="#tablaRealizadas"]').textContent = visibles;
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
