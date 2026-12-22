<?php
/**
 * =====================================================================
 * SGEI – core/helpers.php
 * ---------------------------------------------------------------------
 * Funciones comunes. Hoy sirven para el MODO PRUEBA (sin base de datos):
 *   - saber qué pantallas tiene cada rol (salen de config/routes.php),
 *   - saber si una pantalla ya está hecha o sigue "en construcción",
 *   - mostrar el panel provisorio de cada rol y el cartel de las
 *     pantallas que faltan.
 * Las funciones de las vistas, e() y sgei_url(), están en
 * views/layouts/header.php.
 * =====================================================================
 */

/** Todas las pantallas del sistema, por rol (config/routes.php). */
function sgei_rutas_por_rol(): array
{
    static $rutas = null;
    if ($rutas === null) {
        $rutas = require __DIR__ . '/../config/routes.php';
    }
    return $rutas;
}

/** Busca una pantalla por su archivo. Devuelve sus datos + 'rol', o null. */
function sgei_buscar_pantalla(string $archivo): ?array
{
    $raiz = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $url  = ltrim(substr(str_replace('\\', '/', (string) realpath($archivo)), strlen($raiz)), '/');
    foreach (sgei_rutas_por_rol() as $rol => $secciones) {
        foreach ($secciones as $seccion) {
            foreach ($seccion['items'] as $item) {
                if ($item['url'] === $url) {
                    return $item + ['rol' => $rol];
                }
            }
        }
    }
    return null;
}

/** ¿La pantalla ya es la real? (false = sigue el cartel "en construcción"). */
function sgei_esta_lista(string $url): bool
{
    $archivo = __DIR__ . '/../' . $url;
    return is_file($archivo)
        && !str_contains((string) file_get_contents($archivo, false, null, 0, 400), 'SGEI_PENDIENTE');
}

/** Contenido del cartel "Pantalla en construcción" (va entre header y footer). */
function sgei_mostrar_pendiente(array $pantalla): void
{
    ?>
    <div class="sgei-encabezado">
        <div>
            <nav aria-label="Ubicación">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= e(sgei_url('views/dashboard/' . $pantalla['rol'] . '.php')) ?>">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($pantalla['texto']) ?></li>
                </ol>
            </nav>
            <h1 class="sgei-titulo"><?= e($pantalla['texto']) ?></h1>
            <p class="sgei-subtitulo"><code><?= e($pantalla['url']) ?></code></p>
        </div>
    </div>
    <section class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-cone-striped" style="font-size:3rem;color:var(--sgei-amarillo)" aria-hidden="true"></i>
            <h2 class="h4 mt-3">Pantalla en construcción</h2>
            <p class="mb-3"><span class="badge-estado estado-atencion">Responsable: <?= e($pantalla['responsable']) ?></span></p>
            <p class="text-body-secondary mb-0">
                Para terminarla: reemplazá el archivo <code><?= e($pantalla['url']) ?></code>
                por tu pantalla, con el mismo nombre y en la misma carpeta.
            </p>
        </div>
    </section>
    <?php
}

/** Contenido del panel de inicio PROVISORIO de un rol (va entre header y footer). */
function sgei_mostrar_panel(string $rol, string $rolNombre): void
{
    $secciones   = sgei_rutas_por_rol()[$rol] ?? [];
    $inicio      = $secciones[0]['items'][0] ?? ['url' => '', 'responsable' => 'Sin asignar'];
    ?>
    <div class="sgei-encabezado">
        <div>
            <h1 class="sgei-titulo">Panel de <?= e($rolNombre) ?></h1>
            <p class="sgei-subtitulo">Accesos a todas las pantallas del rol.</p>
        </div>
    </div>
    <div class="alert alert-info" role="note">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <div>Panel provisorio. El panel definitivo de este rol lo hace: <strong><?= e($inicio['responsable']) ?></strong>.</div>
    </div>
    <?php foreach ($secciones as $seccion):
        $items = array_filter($seccion['items'], fn(array $i): bool => $i['url'] !== $inicio['url']);
        if (!$items) {
            continue;
        }
        ?>
        <?php if ($seccion['titulo'] !== null): ?>
            <h2 class="sgei-subseccion"><?= e($seccion['titulo']) ?></h2>
        <?php endif; ?>
        <div class="row g-3 mb-4">
            <?php foreach ($items as $item):
                $lista = sgei_esta_lista($item['url']);
                ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="<?= e(sgei_url($item['url'])) ?>" class="card h-100 text-decoration-none">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <strong style="color:var(--sgei-azul-oscuro)">
                                    <i class="bi <?= e($item['icono']) ?> me-1" aria-hidden="true"></i><?= e($item['texto']) ?>
                                </strong>
                                <span class="badge-estado <?= $lista ? 'estado-positivo' : 'estado-atencion' ?>"><?= $lista ? 'Lista' : 'En construcción' ?></span>
                            </div>
                            <code class="small"><?= e($item['url']) ?></code>
                            <div class="small text-body-secondary mt-1">Responsable: <?= e($item['responsable']) ?></div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach;
}
