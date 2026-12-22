<?php
/**
 * SGEI – views/reuniones/confirmar.php  (ROL: padre)
 * Permite al padre consultar las reuniones de la división de sus hijos y confirmar asistencia.
 * Tablas usadas: reuniones_familiares, asistencia_reunion, divisiones
 * Consulta que armará el profesor para reemplazar los datos de ejemplo:
 *   SELECT rf.id, rf.titulo, d.codigo, rf.fecha, rf.modalidad, rf.lugar, 
 *          rf.descripcion, ar.confirmo, ar.asistio
 *   FROM reuniones_familiares rf
 *   INNER JOIN divisiones d ON rf.division_id = d.id
 *   LEFT JOIN asistencia_reunion ar ON rf.id = ar.reunion_id AND ar.padre_persona_id = [ID_PADRE]
 */
$tituloPagina  = 'Reuniones con la escuela';
$rol           = 'padre';
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/reuniones/confirmar.php';

// DATOS DE LOS HIJOS (Ejemplo)
$hijos = [
    101 => ['nombre' => 'Ezequiel Fernández', 'division' => '2A'],
    102 => ['nombre' => 'Sofía Fernández', 'division' => '1B']
];

// Lógica de selección de hijo
$hijoId = (int) ($_GET['hijo'] ?? 0);
if (!array_key_exists($hijoId, $hijos)) {
    $hijoId = array_key_first($hijos);
}
$divisionHijo = $hijos[$hijoId]['division'];

// DATOS DE EJEMPLO: registros realistas con todos los valores de ENUMs y confirmaciones (Divisiones 2A y 1B)
$registros = [
    [
        'id' => 1,
        'titulo' => 'Reunión informativa de inicio de clases',
        'codigo' => '1B',
        'fecha' => '2026-03-15 18:00:00',
        'modalidad' => 'Presencial',
        'lugar' => 'Salón de Actos',
        'descripcion' => 'Presentación del cuerpo docente y lineamientos del año.',
        'confirmo' => 1,
        'asistio' => 1
    ],
    [
        'id' => 2,
        'titulo' => 'Entrega de boletines - 1er Trimestre',
        'codigo' => '1B',
        'fecha' => '2026-06-10 17:30:00',
        'modalidad' => 'Virtual',
        'lugar' => 'Enlace Meet',
        'descripcion' => 'Lectura de apreciaciones y entrega de libretas en formato digital.',
        'confirmo' => 1,
        'asistio' => 0
    ],
    [
        'id' => 3,
        'titulo' => 'Taller de Convivencia Escolar',
        'codigo' => '2A',
        'fecha' => '2026-08-05 19:00:00',
        'modalidad' => 'Presencial',
        'lugar' => 'Biblioteca',
        'descripcion' => 'Charla especial para padres a cargo del equipo de psicopedagogía.',
        'confirmo' => 0,
        'asistio' => null
    ],
    [
        'id' => 4,
        'titulo' => 'Organización del viaje de estudios',
        'codigo' => '1B',
        'fecha' => '2026-10-25 18:00:00',
        'modalidad' => 'Presencial',
        'lugar' => 'Aula 12',
        'descripcion' => 'Coordinación de pagos y detalles del viaje a Mendoza.',
        'confirmo' => null,
        'asistio' => null
    ],
    [
        'id' => 5,
        'titulo' => 'Reunión de seguimiento grupal',
        'codigo' => '2A',
        'fecha' => '2026-11-10 19:30:00',
        'modalidad' => 'Virtual',
        'lugar' => 'Plataforma Zoom',
        'descripcion' => 'Análisis del desempeño general antes del cierre de trimestre.',
        'confirmo' => 1,
        'asistio' => null
    ],
    [
        'id' => 6,
        'titulo' => 'Feria de Ciencias: Preparativos',
        'codigo' => '2A',
        'fecha' => '2026-11-15 17:00:00',
        'modalidad' => 'Presencial',
        'lugar' => 'Laboratorio',
        'descripcion' => 'Distribución de materiales y armado de stands para la muestra anual.',
        'confirmo' => 0,
        'asistio' => null
    ]
];

$recibido = null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $recibido = [
        'reunion_id' => (int) ($_POST['reunion_id'] ?? 0),
        'confirmo'   => (int) ($_POST['confirmo'] ?? 0)
    ];
    
    // Simular que el dato se actualizó en la base para verlo reflejado
    foreach ($registros as &$reg) {
        if ($reg['id'] === $recibido['reunion_id']) {
            $reg['confirmo'] = $recibido['confirmo'];
        }
    }
    unset($reg);
}

// Separar las reuniones en próximas y anteriores (Filtrando por la división del hijo seleccionado)
$fechaActual = date('Y-m-d H:i:s');
$reunionesProximas = [];
$reunionesAnteriores = [];

foreach ($registros as $reunion) {
    if ($reunion['codigo'] === $divisionHijo) {
        if ($reunion['fecha'] >= $fechaActual) {
            $reunionesProximas[] = $reunion;
        } else {
            $reunionesAnteriores[] = $reunion;
        }
    }
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="sgei-encabezado">
    <div>
        <nav aria-label="Ubicación">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/padre.php')) ?>">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reuniones</li>
            </ol>
        </nav>
        <h1 class="sgei-titulo">Reuniones con la escuela</h1>
        <p class="sgei-subtitulo">Consultá y confirmá tu asistencia a las reuniones programadas para la división de tus hijos.</p>
    </div>
</div>

<!-- Selector de hijo -->
<div class="mb-4 bg-light p-3 rounded border">
    <form method="get" class="d-flex align-items-center gap-2">
        <label for="hijoSelect" class="form-label mb-0 fw-bold">Seleccionar estudiante:</label>
        <select name="hijo" id="hijoSelect" class="form-select w-auto" onchange="this.form.submit()">
            <?php foreach ($hijos as $id => $datos): ?>
                <option value="<?= e($id) ?>" <?= $id === $hijoId ? 'selected' : '' ?>>
                    <?= e($datos['nombre']) ?> (<?= e($datos['division']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php if ($recibido !== null): ?>
    <div class="alert alert-primary alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <div>
            <strong>Respuesta guardada.</strong> 
            <?= $recibido['confirmo'] === 1 ? 'Confirmaste tu asistencia' : 'Avisaste que no podrás asistir' ?> a la reunión elegida.
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<!-- ============ PRÓXIMAS REUNIONES ============ -->
<section aria-labelledby="tituloProximas">
    <h2 class="sgei-subseccion" id="tituloProximas">Próximas reuniones</h2>
    <div class="row g-3 mb-4">
        <?php if (empty($reunionesProximas)): ?>
            <div class="col-12">
                <div class="alert alert-info" role="note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <div>No hay reuniones programadas próximamente para esta división.</div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($reunionesProximas as $reunion):
                $estadoClase = 'estado-atencion';
                $estadoTexto = 'Sin confirmar';
                if ($reunion['confirmo'] === 1) {
                    $estadoClase = 'estado-positivo';
                    $estadoTexto = 'Confirmada';
                } elseif ($reunion['confirmo'] === 0) {
                    $estadoClase = 'estado-negativo';
                    $estadoTexto = 'No asiste';
                }
            ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-header card-header-claro">
                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                            <h2><?= e($reunion['titulo']) ?></h2>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <span class="badge-estado <?= e($estadoClase) ?>"><?= e($estadoTexto) ?></span>
                            </div>
                            <p class="mb-1"><strong><i class="bi bi-clock me-1 text-sgei-azul" aria-hidden="true"></i>Fecha:</strong> <?= e(date('d/m/Y H:i', strtotime($reunion['fecha']))) ?> h</p>
                            <p class="mb-1"><strong><i class="bi bi-geo-alt me-1 text-sgei-azul" aria-hidden="true"></i>Lugar:</strong> <?= e($reunion['modalidad']) ?> (<?= e($reunion['lugar']) ?>)</p>
                            <p class="mb-3"><strong><i class="bi bi-people me-1 text-sgei-azul" aria-hidden="true"></i>División:</strong> <?= e($reunion['codigo']) ?></p>
                            
                            <?php if (!empty($reunion['descripcion'])): ?>
                                <p class="text-body-secondary small mb-4"><?= e($reunion['descripcion']) ?></p>
                            <?php endif; ?>
                            
                            <div class="mt-auto pt-3 border-top">
                                <form method="post" action="<?= e(sgei_url('views/reuniones/confirmar.php')) ?>?hijo=<?= e($hijoId) ?>" class="needs-validation d-flex flex-wrap gap-2" novalidate>
                                    <input type="hidden" name="reunion_id" value="<?= e($reunion['id']) ?>">
                                    <button type="submit" name="confirmo" value="1" class="btn btn-sm <?= $reunion['confirmo'] === 1 ? 'btn-primary' : 'btn-outline-primary' ?>">
                                        <i class="bi bi-check-lg" aria-hidden="true"></i> Confirmo asistencia
                                    </button>
                                    <button type="submit" name="confirmo" value="0" class="btn btn-sm <?= $reunion['confirmo'] === 0 ? 'btn-secondary' : 'btn-outline-secondary' ?>">
                                        <i class="bi bi-x-lg" aria-hidden="true"></i> No puedo ir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- ============ REUNIONES ANTERIORES ============ -->
<section aria-labelledby="tituloAnteriores">
    <h2 class="sgei-subseccion" id="tituloAnteriores">Reuniones anteriores</h2>
    <div class="row g-3 mb-4">
        <?php if (empty($reunionesAnteriores)): ?>
            <div class="col-12">
                <div class="alert alert-info" role="note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <div>No hay registro de reuniones anteriores para esta división.</div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($reunionesAnteriores as $reunion):
                $asistioTexto = 'Sin registro';
                $asistioClase = 'estado-neutro';
                if ($reunion['asistio'] === 1) {
                    $asistioTexto = 'Asistió';
                    $asistioClase = 'estado-positivo';
                } elseif ($reunion['asistio'] === 0) {
                    $asistioTexto = 'No asistió';
                    $asistioClase = 'estado-negativo';
                }
            ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="bi bi-calendar-check" aria-hidden="true"></i>
                            <h2><?= e($reunion['titulo']) ?></h2>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <span class="badge-estado <?= e($asistioClase) ?>"><?= e($asistioTexto) ?></span>
                            </div>
                            <p class="mb-1 text-body-secondary"><strong><i class="bi bi-clock me-1 text-sgei-celeste" aria-hidden="true"></i>Fecha:</strong> <?= e(date('d/m/Y H:i', strtotime($reunion['fecha']))) ?> h</p>
                            <p class="mb-1 text-body-secondary"><strong><i class="bi bi-geo-alt me-1 text-sgei-celeste" aria-hidden="true"></i>Lugar:</strong> <?= e($reunion['modalidad']) ?> (<?= e($reunion['lugar']) ?>)</p>
                            <p class="mb-0 text-body-secondary"><strong><i class="bi bi-people me-1 text-sgei-celeste" aria-hidden="true"></i>División:</strong> <?= e($reunion['codigo']) ?></p>
                            
                            <?php if (!empty($reunion['descripcion'])): ?>
                                <p class="text-body-secondary small mt-3 mb-0"><?= e($reunion['descripcion']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>