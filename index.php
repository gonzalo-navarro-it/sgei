<?php
/**
 * SGEI – index.php
 * Punto de entrada: si hay sesión va al panel de su rol; si no, al login.
 */
// El sistema necesita PHP 8 o más. Si el hosting tiene uno más viejo,
// avisa acá en vez de dar "Error 500".
if (PHP_VERSION_ID < 80000) {
    header('Content-Type: text/plain; charset=utf-8');
    echo 'SGEI necesita PHP 8 o superior. Este servidor tiene PHP ' . PHP_VERSION . '. Cambialo en cPanel (Seleccionar versión de PHP).';
    exit;
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Auth.php';

$roles = ['administrativo', 'padre', 'directivo', 'docente', 'preceptor', 'secretario', 'estudiante'];
$tipo  = Auth::tipoPersonaActual();

if (Auth::usuarioActual() && in_array($tipo, $roles, true)) {
    header('Location: views/dashboard/' . $tipo . '.php');
} else {
    header('Location: views/auth/login.php');
}
exit;
