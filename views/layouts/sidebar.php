<?php
/**
 * =====================================================================
 * SGEI – views/layouts/sidebar.php
 * ---------------------------------------------------------------------
 * Menú lateral según el ROL del usuario. Lo incluye header.php:
 * las pantallas NO lo tienen que incluir.
 *
 * - PC y TV: columna fija a la izquierda.
 * - Celular y tableta: se esconde y se abre con el botón ☰ del header
 *   (clase "offcanvas-lg" de Bootstrap).
 *
 * CÓMO AGREGAR UN ÍTEM: se agrega en config/routes.php (no acá).
 *
 * Variables que llegan desde header.php: $rol, $rolNombre, $paginaActiva
 * =====================================================================
 */

/* ---------------------------------------------------------------------
 * 1) MENÚ DE CADA ROL
 *    Sale de config/routes.php (lista única de pantallas). Para agregar
 *    o renombrar una pantalla se cambia SOLO ese archivo.
 * ------------------------------------------------------------------- */
$menuPorRol = require __DIR__ . '/../../config/routes.php';

/* ---------------------------------------------------------------------
 * 2) CONTROL DE PERMISOS
 *    TEMPORAL: por ahora se muestran todos los ítems del rol.
 *    Cuando el profesor conecte core/Permission.php, esta función
 *    tiene que devolver si el usuario tiene ese permiso. Es el único
 *    cambio necesario: el resto del menú ya está preparado.
 * ------------------------------------------------------------------- */
$tienePermiso = static function (?string $permiso): bool {
    return true; // ← TEMPORAL
};

/* ¿La pantalla todavía es el archivo "en construcción"? (muestra la
 * etiqueta "pronto"; cuando se sube la pantalla real, desaparece sola) */
$esPendiente = static function (string $url): bool {
    $archivo = __DIR__ . '/../../' . $url;
    if (!is_file($archivo)) {
        return true;
    }
    return str_contains((string) file_get_contents($archivo, false, null, 0, 400), 'SGEI_PENDIENTE');
};

/* ---------------------------------------------------------------------
 * 3) SE ARMA EL MENÚ DEL ROL ACTUAL (sacando ítems sin permiso y
 *    secciones que quedan vacías)
 * ------------------------------------------------------------------- */
$seccionesMenu = [];
foreach ($menuPorRol[$rol] ?? [] as $seccion) {
    $items = array_filter($seccion['items'], fn(array $item): bool => $tienePermiso($item['permiso'] ?? null));
    if ($items) {
        $seccionesMenu[] = ['titulo' => $seccion['titulo'], 'items' => $items];
    }
}
// ¿El rol tiene algo más que "Inicio"? (si no, avisamos que está en construcción)
$menuEnConstruccion = count($seccionesMenu) <= 1;
?>
<!-- ================= MENÚ LATERAL ================= -->
<aside id="sgeiSidebar" class="offcanvas-lg offcanvas-start sgei-sidebar"
       tabindex="-1" aria-labelledby="sgeiSidebarTitulo">

    <!-- Cabecera: solo se ve en celular/tableta (Bootstrap la oculta en PC) -->
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="sgeiSidebarTitulo">Menú</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                data-bs-target="#sgeiSidebar" aria-label="Cerrar menú"></button>
    </div>

    <div class="offcanvas-body">
        <!-- Con qué rol entró el usuario -->
        <div class="sgei-menu__rol">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            <div>
                <small>Ingresaste como</small>
                <strong><?= e($rolNombre) ?></strong>
            </div>
        </div>

        <nav aria-label="Menú principal">
            <?php foreach ($seccionesMenu as $seccion): ?>
                <?php if ($seccion['titulo'] !== null): ?>
                    <p class="sgei-menu__titulo"><?= e($seccion['titulo']) ?></p>
                <?php endif; ?>

                <ul class="sgei-menu">
                    <?php foreach ($seccion['items'] as $item):
                        $activo = ($item['url'] === $paginaActiva);
                        ?>
                        <li>
                            <a class="sgei-menu__link<?= $activo ? ' active' : '' ?>"
                               href="<?= e(sgei_url($item['url'])) ?>"
                               <?= $activo ? 'aria-current="page"' : '' ?>>
                                <i class="bi <?= e($item['icono']) ?>" aria-hidden="true"></i>
                                <span><?= e($item['texto']) ?></span>
                                <?php if ($esPendiente($item['url'])): ?>
                                    <span class="sgei-menu__pronto">pronto</span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>

            <?php if ($rol === ''): ?>
                <p class="sgei-menu__vacio">No se reconoce el rol del usuario. Volvé a iniciar sesión.</p>
            <?php elseif ($menuEnConstruccion): ?>
                <p class="sgei-menu__vacio">
                    <i class="bi bi-cone-striped me-1" aria-hidden="true"></i>
                    El menú de <?= e($rolNombre) ?> lo está armando su área.
                </p>
            <?php endif; ?>
        </nav>
    </div>
</aside>
