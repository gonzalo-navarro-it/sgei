<?php
/**
 * =====================================================================
 * SGEI – views/layouts/header.php
 * ---------------------------------------------------------------------
 * Abre TODAS las pantallas del sistema: <head>, barra superior y menú
 * lateral (incluye sidebar.php). Deja abierto el <main> donde va el
 * contenido de cada pantalla; footer.php lo cierra.
 *
 * CÓMO SE USA (ej. views/alumnos/listado.php):
 *
 *   <?php
 *   $tituloPagina = 'Control de alumnos';
 *   $rol          = 'administrativo';   // TEMPORAL, hasta conectar el login
 *   require __DIR__ . '/../layouts/header.php';
 *   ?>
 *       ... acá va el HTML de la pantalla ...
 *   <?php require __DIR__ . '/../layouts/footer.php'; ?>
 *
 * Variables que la pantalla puede definir ANTES del require (todas opcionales):
 *   $tituloPagina   string  Texto de la pestaña del navegador.
 *   $rol            string  Rol del usuario (define el menú). Ver ROLES abajo.
 *   $usuarioNombre  string  Nombre que se muestra arriba a la derecha.
 *   $paginaActiva   string  Ítem del menú a marcar, ej. 'views/alumnos/listado.php'.
 *                           Si no se define, se detecta solo con la URL actual.
 *   $mostrarSidebar bool    false = pantalla sin menú (ej. login).
 *   $scriptsExtra   array   JS propios de la pantalla (los carga footer.php).
 * =====================================================================
 */

/* ---------------------------------------------------------------------
 * 1) FUNCIONES DE AYUDA
 *    Tienen "if (!function_exists)" para no chocar si el profesor ya
 *    las define en core/helpers.php.
 * ------------------------------------------------------------------- */

if (!function_exists('e')) {
    /** Escapa texto antes de mostrarlo en HTML (evita inyección de código / XSS). */
    function e(?string $texto): string
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sgei_rutas')) {
    /**
     * Calcula UNA sola vez:
     *  - 'base':   la carpeta web del proyecto, ej. '/analistas/escuela/'
     *  - 'actual': la ruta del archivo abierto dentro del proyecto,
     *              ej. 'views/dashboard/ejemplo.php'
     * Así los links funcionan igual en el hosting, en localhost o en
     * cualquier subcarpeta, sin escribir la dirección a mano.
     */
    function sgei_rutas(): array
    {
        static $rutas = null;
        if ($rutas !== null) {
            return $rutas;
        }

        $raiz      = str_replace('\\', '/', (string) realpath(__DIR__ . '/../..'));
        $archivo   = str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME'] ?? ''));
        $urlScript = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/'));

        // Parte de la ruta que está DENTRO del proyecto: '/views/dashboard/ejemplo.php'
        $relativa = ($raiz !== '' && str_starts_with($archivo, $raiz . '/'))
            ? substr($archivo, strlen($raiz))
            : '';

        // Si config.php del profesor ya define BASE_URL, se respeta esa.
        if (defined('BASE_URL')) {
            $base = rtrim((string) BASE_URL, '/') . '/';
        } elseif ($relativa !== '' && str_ends_with($urlScript, $relativa)) {
            // Se le saca esa parte a la URL y queda la carpeta base: '/analistas/escuela/'
            $base = substr($urlScript, 0, -strlen($relativa)) . '/';
        } else {
            $base = '/';
        }

        return $rutas = ['base' => $base, 'actual' => ltrim($relativa, '/')];
    }
}

if (!function_exists('sgei_url')) {
    /** Arma una URL desde la raíz del proyecto: sgei_url('assets/css/style.css') */
    function sgei_url(string $ruta = ''): string
    {
        return sgei_rutas()['base'] . ltrim($ruta, '/');
    }
}

if (!function_exists('sgei_version')) {
    /**
     * Devuelve la fecha de modificación de un archivo, para agregarla
     * como ?v=... Así, cuando se sube una versión nueva por FTP, el
     * navegador no se queda con la vieja guardada en caché.
     */
    function sgei_version(string $ruta): string
    {
        $archivo = __DIR__ . '/../../' . ltrim($ruta, '/');
        return (string) (is_file($archivo) ? filemtime($archivo) : 1);
    }
}

/* ---------------------------------------------------------------------
 * 2) ROLES DEL SISTEMA (mismos nombres que la tabla `roles` de la base)
 * ------------------------------------------------------------------- */
$rolesSgei = [
    'administrativo' => 'Administrativo',
    'padre'          => 'Padre / Madre / Tutor',
    'directivo'      => 'Directivo',
    'docente'        => 'Docente',
    'preceptor'      => 'Preceptor',
    'secretario'     => 'Secretaría',
    'estudiante'     => 'Estudiante',
];

/* ---------------------------------------------------------------------
 * 3) DATOS DEL USUARIO
 *    TEMPORAL: mientras el backend no esté conectado, cada pantalla
 *    define $rol y $usuarioNombre antes de incluir este archivo.
 *    Cuando el profesor conecte core/Auth.php, SOLO hay que cambiar
 *    estas dos líneas por lo que devuelva la sesión.
 * ------------------------------------------------------------------- */
$rol           = $rol ?? 'administrativo';          // ← TEMPORAL (rol simulado)
$usuarioNombre = $usuarioNombre ?? 'Usuario de prueba';

// Si llega un rol que no existe, no se muestra ningún menú (por seguridad).
if (!array_key_exists($rol, $rolesSgei)) {
    $rol = '';
}
$rolNombre = $rolesSgei[$rol] ?? 'Sin rol';

// Iniciales para el circulito del usuario: "Usuario de Prueba" → "UP"
$iniciales = '';
foreach (preg_split('/\s+/', trim($usuarioNombre)) as $palabra) {
    if (mb_strlen($palabra) > 2 && mb_strlen($iniciales) < 2) {
        $iniciales .= mb_strtoupper(mb_substr($palabra, 0, 1));
    }
}
$iniciales = $iniciales !== '' ? $iniciales : 'U';

/* ---------------------------------------------------------------------
 * 4) OTRAS OPCIONES DE LA PANTALLA
 * ------------------------------------------------------------------- */
$tituloPagina   = $tituloPagina ?? 'Inicio';
$mostrarSidebar = $mostrarSidebar ?? true;
$paginaActiva   = $paginaActiva ?? sgei_rutas()['actual'];
?>
<!DOCTYPE html>
<html lang="es-AR" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#75AAD7">
    <title><?= e($tituloPagina) ?> · SGEI</title>

    <!-- Ícono de la pestaña: el sol (SVG embebido, no necesita archivo) -->
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%2314486C'/%3E%3Ccircle cx='16' cy='16' r='7' fill='%23F6B40E'/%3E%3Cg stroke='%23F6B40E' stroke-width='2.5' stroke-linecap='round'%3E%3Cpath d='M16 3.5v4M16 24.5v4M3.5 16h4M24.5 16h4M7.2 7.2l2.8 2.8M22 22l2.8 2.8M7.2 24.8l2.8-2.8M22 10l2.8-2.8'/%3E%3C/g%3E%3C/svg%3E">

    <!-- Tipografía de títulos (Montserrat). Si no carga, usa la del sistema. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&display=swap">

    <!-- Bootstrap 5.3 e íconos (CDN oficial, con verificación de integridad) -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+"
          crossorigin="anonymous">

    <!-- Estilo único del SGEI: SIEMPRE después de Bootstrap para poder pisarlo -->
    <link rel="stylesheet" href="<?= e(sgei_url('assets/css/style.css')) ?>?v=<?= e(sgei_version('assets/css/style.css')) ?>">
</head>
<body>

<!-- Accesibilidad: con Tab aparece este link para ir directo al contenido -->
<a class="sgei-saltar" href="#contenido">Saltar al contenido</a>

<!-- ================= BARRA SUPERIOR ================= -->
<header class="sgei-topbar">

    <?php if ($mostrarSidebar): ?>
        <!-- Botón hamburguesa: solo se ve en celular y tableta (d-lg-none) -->
        <button class="sgei-btn-menu d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sgeiSidebar"
                aria-controls="sgeiSidebar" aria-label="Abrir menú">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
    <?php endif; ?>

    <!-- Logo: vuelve al inicio -->
    <a class="sgei-marca" href="<?= e(sgei_url('index.php')) ?>" aria-label="SGEI, ir al inicio">
        <span class="sgei-marca__sol" aria-hidden="true"><i class="bi bi-sun-fill"></i></span>
        <span class="sgei-marca__textos">
            <span class="sgei-marca__nombre">SGEI</span>
            <span class="sgei-marca__detalle d-none d-md-block">Sistema de Gestión Educativa Integral</span>
        </span>
    </a>

    <!-- Usuario: en celular solo el circulito; en PC también nombre y rol -->
    <div class="sgei-usuario dropdown">
        <button class="sgei-usuario__boton dropdown-toggle" type="button"
                data-bs-toggle="dropdown" aria-expanded="false"
                aria-label="Opciones de <?= e($usuarioNombre) ?>">
            <span class="sgei-avatar" aria-hidden="true"><?= e($iniciales) ?></span>
            <span class="sgei-usuario__datos d-none d-md-flex">
                <span class="sgei-usuario__nombre"><?= e($usuarioNombre) ?></span>
                <span class="sgei-usuario__rol"><?= e($rolNombre) ?></span>
            </span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><h2 class="dropdown-header h6 mb-0"><?= e($usuarioNombre) ?><br><small><?= e($rolNombre) ?></small></h2></li>
            <li><hr class="dropdown-divider"></li>
            <!-- Los links reales los define el profesor en config/routes.php -->
            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2" aria-hidden="true"></i>Mi perfil</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-key me-2" aria-hidden="true"></i>Cambiar contraseña</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= e(sgei_url('views/auth/login.php?salir=1')) ?>"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Cerrar sesión</a></li>
        </ul>
    </div>
</header>

<!-- ================= CUERPO: menú + contenido ================= -->
<div class="sgei-layout">

    <?php
    if ($mostrarSidebar) {
        require __DIR__ . '/sidebar.php';
    }
    ?>

    <div class="sgei-contenido">
        <main id="contenido" class="sgei-main" tabindex="-1">
<!-- ↓↓↓ acá empieza el contenido de cada pantalla ↓↓↓ -->
