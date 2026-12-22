<?php
/**
 * =====================================================================
 * SGEI – views/comunicaciones/avisos.php  (ROL: padre)
 * ---------------------------------------------------------------------
 * AVISOS DE LA ESCUELA: avisos activos de la división del hijo elegido
 * y los generales (division_id vacío), del más nuevo al más viejo.
 * Filtro por tipo con un script corto (cada card tiene data-tipo).
 *
 * Tablas usadas: avisos
 *
 * Consulta que armará el profesor:
 *   SELECT a.*, d.codigo AS division
 *   FROM avisos a
 *   LEFT JOIN divisiones d ON d.id = a.division_id
 *   WHERE a.activo = 1
 *     AND (a.division_id IS NULL OR a.division_id = :division_del_hijo)
 *     AND (a.fecha_vigencia IS NULL OR a.fecha_vigencia >= NOW())
 *   ORDER BY a.fecha_publicacion DESC
 * =====================================================================
 */
$tituloPagina  = 'Avisos de la escuela';
$rol           = 'padre';            // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'María Fernández';
$paginaActiva  = 'views/comunicaciones/avisos.php';

$hijos = [
    101 => ['id' => 101, 'nombre' => 'Ezequiel', 'apellido' => 'Fernández', 'division' => '2A'],
    102 => ['id' => 102, 'nombre' => 'Sofía', 'apellido' => 'Fernández', 'division' => '1B'],
];
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!isset($hijos[$hijoId])) {
    $hijoId = array_key_first($hijos);
}
$hijo = $hijos[$hijoId];

$tipos = ['General', 'Urgente', 'Suspension de clases', 'Falta profesor', 'Evento', 'Cumpleaños'];
$tonoPrioridad = ['Alta' => 'estado-negativo', 'Media' => 'estado-atencion', 'Baja' => 'estado-neutro'];
$iconoTipo = ['General' => 'bi-megaphone', 'Urgente' => 'bi-exclamation-octagon', 'Suspension de clases' => 'bi-slash-circle',
              'Falta profesor' => 'bi-person-x', 'Evento' => 'bi-calendar-event', 'Cumpleaños' => 'bi-balloon'];

// DATOS DE EJEMPLO (division null = aviso para toda la escuela)
$todos = [
    ['id' => 91, 'titulo' => 'Suspensión de clases por jornada docente', 'contenido' => 'El viernes 2/10 no habrá clases en ningún turno por jornada institucional.', 'tipo' => 'Suspension de clases', 'prioridad' => 'Alta',  'division' => null, 'fecha_publicacion' => '2026-09-28 09:00'],
    ['id' => 90, 'titulo' => 'Falta la profesora de Matemática',        'contenido' => 'Hoy 2A sale 10:30. Los chicos pueden retirarse con autorización.',            'tipo' => 'Falta profesor',        'prioridad' => 'Media', 'division' => '2A', 'fecha_publicacion' => '2026-09-28 07:45'],
    ['id' => 88, 'titulo' => 'Feria de ciencias',                        'contenido' => 'Los invitamos a la feria de ciencias el sábado 10/10 de 10 a 13 h en el patio.', 'tipo' => 'Evento',                'prioridad' => 'Baja',  'division' => null, 'fecha_publicacion' => '2026-09-25 12:00'],
    ['id' => 87, 'titulo' => 'Corte de agua',                            'contenido' => 'Por un corte programado, el turno tarde sale a las 16 h.',                      'tipo' => 'Urgente',               'prioridad' => 'Alta',  'division' => '1B', 'fecha_publicacion' => '2026-09-24 11:30'],
    ['id' => 85, 'titulo' => '¡Feliz cumpleaños, Sofía!',                'contenido' => 'Todo 1B le desea un muy feliz cumpleaños.',                                    'tipo' => 'Cumpleaños',            'prioridad' => 'Baja',  'division' => '1B', 'fecha_publicacion' => '2026-09-20 08:00'],
    ['id' => 82, 'titulo' => 'Inscripción a mesas de diciembre',         'contenido' => 'La inscripción a mesas de examen abre el 1/11. Consultar en secretaría.',      'tipo' => 'General',               'prioridad' => 'Media', 'division' => null, 'fecha_publicacion' => '2026-09-18 10:00'],
];
$avisos = array_values(array_filter($todos, fn($a) => $a['division'] === null || $a['division'] === $hijo['division']));
usort($avisos, fn($a, $b) => strcmp($b['fecha_publicacion'], $a['fecha_publicacion']));

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avisos de la escuela</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Avisos de la escuela</h1>
        <p class="sgei-subtitulo">Avisos generales y de la división <?= e($hijo['division']) ?>.</p>
    </div>
</div>

<section class="card mb-4" aria-label="Elegir hijo y filtrar">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <form method="get" action="<?= e(sgei_url('views/comunicaciones/avisos.php')) ?>" class="col-12 col-md-6 col-lg-4">
                <label for="hijo" class="form-label">Avisos para:</label>
                <select id="hijo" name="hijo" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($hijos as $h): ?>
                        <option value="<?= (int) $h['id'] ?>" <?= $h['id'] === $hijoId ? 'selected' : '' ?>><?= e($h['apellido'] . ', ' . $h['nombre']) ?> (<?= e($h['division']) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn btn-primary mt-2">Elegir</button></noscript>
            </form>
            <div class="col-12 col-md-6 col-lg-4">
                <label for="filtroTipo" class="form-label">Tipo de aviso</label>
                <select id="filtroTipo" class="form-select">
                    <option value="">Todos los tipos</option>
                    <?php foreach ($tipos as $tipo): ?>
                        <option value="<?= e($tipo) ?>"><?= e($tipo) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</section>

<div id="listaAvisos" class="row g-3">
    <?php foreach ($avisos as $a): ?>
        <div class="col-12 col-lg-6" data-tipo="<?= e($a['tipo']) ?>">
            <article class="card h-100">
                <div class="card-header card-header-claro">
                    <i class="bi <?= e($iconoTipo[$a['tipo']] ?? 'bi-megaphone') ?>" aria-hidden="true"></i>
                    <h2><?= e($a['titulo']) ?></h2>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge-estado estado-info"><?= e($a['tipo']) ?></span>
                        <span class="badge-estado <?= e($tonoPrioridad[$a['prioridad']]) ?>">Prioridad <?= e(mb_strtolower($a['prioridad'])) ?></span>
                        <span class="badge-estado estado-neutro"><?= $a['division'] === null ? 'Toda la escuela' : 'División ' . e($a['division']) ?></span>
                    </div>
                    <p class="mb-0"><?= e($a['contenido']) ?></p>
                </div>
                <div class="card-footer"><small class="text-body-secondary">Publicado el <?= e(date('d/m/Y H:i', strtotime($a['fecha_publicacion']))) ?></small></div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
<p id="sinAvisos" class="text-body-secondary mt-3" hidden><i class="bi bi-info-circle" aria-hidden="true"></i> No hay avisos de ese tipo.</p>

<script>
/* Filtro por tipo: muestra u oculta las cards según su data-tipo */
document.getElementById('filtroTipo').addEventListener('change', (evento) => {
    const tipo = evento.target.value;
    let visibles = 0;
    document.querySelectorAll('#listaAvisos [data-tipo]').forEach((card) => {
        const mostrar = tipo === '' || card.dataset.tipo === tipo;
        card.hidden = !mostrar;
        if (mostrar) visibles++;
    });
    document.getElementById('sinAvisos').hidden = visibles !== 0;
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
