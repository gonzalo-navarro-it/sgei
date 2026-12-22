<?php
/**
 * SGEI – core/DB.php
 * Conexión única a la base (PDO). Toma los datos de config/database.php
 * (lo completa el profesor en el servidor; no viene en este paquete).
 * Si la conexión falla, lanza una excepción y la pantalla muestra un
 * mensaje amable (nunca el error técnico al usuario).
 */
// config/database.php lo arma el profesor en el servidor. Si todavía no
// existe (modo prueba), la conexión queda sin configurar y el login avisa.
if (is_file(__DIR__ . '/../config/database.php')) {
    require_once __DIR__ . '/../config/database.php';
}
foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $constante) {
    if (!defined($constante)) {
        define($constante, '');
    }
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

class DB {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            if (DB_HOST === '' || DB_NAME === '') {
                throw new RuntimeException('La conexión a la base todavía no está configurada.');
            }
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$instance;
    }
}
