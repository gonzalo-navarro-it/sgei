<?php
/**
 * =====================================================================
 * SGEI – views/dashboard/secretario.php  (ROL: secretario)
 * ---------------------------------------------------------------------
 * PANEL DE SECRETARÍA: saludo y 3 números del día (trámites pendientes,
 * avisos activos, turnos de hoy). Por ahora el menú de Secretaría solo
 * tiene Inicio: no se enlazan pantallas que todavía no existen.
 *
 * De dónde salen los números (cuando el profesor conecte la base):
 *   tramites (Solicitado / En proceso), avisos (activo = 1),
 *   turnos_atencion (fecha = CURDATE() AND estado = 'Reservado')
 * =====================================================================
 */
$tituloPagina  = 'Inicio';
$rol           = 'secretario';       // TEMPORAL hasta que el profesor conecte el login
$usuarioNombre = 'Usuario de prueba';
$paginaActiva  = 'views/dashboard/secretario.php';

// DATOS DE EJEMPLO
$resumen = ['tramites' => 7, 'avisos' => 5, 'turnos' => 4];
$turnosHoy = [
    ['hora' => '09:00', 'solicitante' => 'Fernández, María', 'area' => 'Secretaría', 'motivo' => 'Retirar certificado de alumno regular', 'estado' => 'Reservado'],
    ['hora' => '10:30', 'solicitante' => 'Gómez, Roberto',   'area' => 'Secretaría', 'motivo' => 'Consulta por constancia de notas',      'estado' => 'Atendido'],
    ['hora' => '11:15', 'solicitante' => 'Sosa, Claudia',    'area' => 'Dirección',  'motivo' => 'Reunión por inasistencias',             'estado' => 'Reservado'],
    ['hora' => '12:00', 'solicitante' => 'Medina, Jorge',    'area' => 'Secretaría', 'motivo' => 'Pase a otra escuela',                   'estado' => 'Cancelado'],
];
$tonoTurno = ['Reservado' => 'estado-info', 'Atendido' => 'estado-positivo', 'Cancelado' => 'estado-neutro'];

require __DIR__ . '/../layouts/header.php';
?>

<section class="sgei-bienvenida mb-4" aria-labelledby="tituloBienvenida">
    <p class="sgei-bienvenida__saludo">¡Hola, <?= e($usuarioNombre) ?>!</p>
    <h1 class="sgei-bienvenida__titulo" id="tituloBienvenida">Secretaría</h1>
    <p class="sgei-bienvenida__texto">Trámites, avisos institucionales y turnos de atención del día.</p>
</section>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-4">
        <div class="sgei-dato">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['tramites'] ?></span><span class="sgei-dato__texto">Trámites pendientes</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-megaphone"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['avisos'] ?></span><span class="sgei-dato__texto">Avisos activos</span></div>
        </div>
    </div>
    <div class="col-6 col-sm-4">
        <div class="sgei-dato sgei-dato--blanco">
            <span class="sgei-dato__icono" aria-hidden="true"><i class="bi bi-calendar-check"></i></span>
            <div><span class="sgei-dato__numero"><?= (int) $resumen['turnos'] ?></span><span class="sgei-dato__texto">Turnos de hoy</span></div>
        </div>
    </div>
</div>

<section class="card mb-4" aria-labelledby="tituloTurnos">
    <div class="card-header"><i class="bi bi-calendar-check" aria-hidden="true"></i><h2 id="tituloTurnos">Turnos de atención de hoy</h2></div>
    <div class="table-responsive">
        <table class="table table-hover table-sgei tabla-apilable">
            <caption class="visually-hidden">Turnos de atención del día</caption>
            <thead><tr><th scope="col">Hora</th><th scope="col">Solicitante</th><th scope="col">Área</th><th scope="col">Motivo</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <?php foreach ($turnosHoy as $t): ?>
                    <tr>
                        <td data-label="Hora"><?= e($t['hora']) ?></td>
                        <td data-label="Solicitante" class="fw-semibold"><?= e($t['solicitante']) ?></td>
                        <td data-label="Área"><?= e($t['area']) ?></td>
                        <td data-label="Motivo"><?= e($t['motivo']) ?></td>
                        <td data-label="Estado"><span class="badge-estado <?= e($tonoTurno[$t['estado']]) ?>"><?= e($t['estado']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="alert alert-info" role="note">
    <i class="bi bi-info-circle" aria-hidden="true"></i>
    <div>Las pantallas de Secretaría (trámites, avisos, turnos) todavía no están en el menú. Se suman en <code>config/routes.php</code> cuando la coordinación las defina.</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
