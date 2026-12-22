<?php
require_once __DIR__ . '/DB.php';

class Auth {
    // Verifica usuario/clave contra la tabla `usuarios` (password_hash con password_verify)
    public static function login(string $username, string $password): bool {
        $db = DB::getInstance();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE username = :u AND activo = 1");
        $stmt->execute(['u' => $username]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['rol_id']       = $usuario['rol_id'];
            $_SESSION['persona_id']   = $usuario['persona_id'];
            $_SESSION['tipo_persona'] = $usuario['tipo_persona']; // decide el dashboard a mostrar
            return true;
        }
        return false;
    }

    public static function logout(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
    }

    public static function usuarioActual() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['usuario_id'] ?? null;
    }

    public static function tipoPersonaActual(): ?string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['tipo_persona'] ?? null;
    }
}
