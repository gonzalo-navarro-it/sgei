<?php
/**
 * SGEI – config/config.php
 * Constantes generales del sistema.
 * La dirección base de los links se calcula sola (sgei_url() en
 * views/layouts/header.php), así el sistema funciona en cualquier carpeta
 * del hosting sin cambiar nada.
 */
define('APP_NOMBRE', 'SGEI – Sistema de Gestión Educativa Integral');
define('APP_ZONA_HORARIA', 'America/Argentina/Buenos_Aires');
date_default_timezone_set(APP_ZONA_HORARIA);
