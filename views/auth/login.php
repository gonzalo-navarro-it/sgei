<?php
/**
 * =====================================================================
 * SGEI – views/auth/login.php   (pantalla de ENTRADA al sistema)
 * ---------------------------------------------------------------------
 * - Muestra el formulario de usuario y contraseña.
 * - Cuando se aprieta "Ingresar", se manda a ESTA MISMA página (POST).
 * - Acá arriba se verifica con Auth::login() (core/Auth.php, área directivo),
 *   que busca en la tabla `usuarios` y compara con password_verify.
 * - Si está bien → va al panel de su rol: views/dashboard/{tipo}.php
 * - Si está mal  → muestra el error en rojo y deja el usuario escrito.
 *
 * No usa header.php ni sidebar.php porque todavía no hay nadie logueado.
 * =====================================================================
 */

require_once __DIR__ . '/../../core/Auth.php';

/* ---------------------------------------------------------------------
 * CONFIGURACIÓN
 * MODO_PRUEBA = true  → aparece el selector para entrar a cualquier panel
 *                        sin contraseña (solo mientras armamos pantallas).
 * ¡¡Poner en false antes de entregar el sistema a una escuela!!
 * ------------------------------------------------------------------- */
const MODO_PRUEBA = true;

// Los mismos valores que el campo `tipo_persona` de la tabla usuarios.
// Cada uno tiene su panel en views/dashboard/{clave}.php
$roles = [
    'administrativo' => 'Administrativo',
    'padre'          => 'Padre / Madre / Tutor',
    'docente'        => 'Docente',
    'estudiante'     => 'Estudiante',
    'preceptor'      => 'Preceptor',
    'secretario'     => 'Secretario',
    'directivo'      => 'Directivo',
];

/** Manda al panel del rol y corta la ejecución. */
function irAlPanel(string $tipo): void
{
    header('Location: ../dashboard/' . $tipo . '.php');
    exit;
}

/* ---------------------------------------------------------------------
 * 0) Cerrar sesión: login.php?salir=1 (link "Cerrar sesión" del header)
 * ------------------------------------------------------------------- */
if (isset($_GET['salir'])) {
    Auth::logout();
    header('Location: login.php');
    exit;
}

/* ---------------------------------------------------------------------
 * 1) Si ya hay alguien logueado, no tiene sentido mostrar el login.
 * ------------------------------------------------------------------- */
$tipoActual = Auth::tipoPersonaActual();
if (Auth::usuarioActual() && isset($roles[$tipoActual])) {
    irAlPanel($tipoActual);
}

/* ---------------------------------------------------------------------
 * 2) Modo prueba: ?probar=padre → entra directo al panel de padre.
 * ------------------------------------------------------------------- */
if (MODO_PRUEBA && isset($_GET['probar'], $roles[$_GET['probar']])) {
    irAlPanel($_GET['probar']);
}

/* ---------------------------------------------------------------------
 * 3) Se envió el formulario → verificar usuario y contraseña.
 * ------------------------------------------------------------------- */
$error    = '';
$username = $_COOKIE['sgei_usuario'] ?? '';   // "Recordarme" de la vez anterior
$recordar = $username !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $recordar = isset($_POST['recordar']);

    if ($username === '' || $password === '') {
        // Por si alguien saltea la validación del navegador
        $error = 'Completá el usuario y la contraseña.';
    } else {
        try {
            $ok = Auth::login($username, $password);
        } catch (Throwable $e) {
            $ok    = false;
            $error = 'No pudimos conectar con el sistema. Probá de nuevo en unos minutos.';
        }

        if ($ok) {
            session_regenerate_id(true);   // sesión nueva al entrar (seguridad)

            // "Recordarme": guarda SOLO el nombre de usuario 30 días (nunca la clave)
            $opcionesCookie = [
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ];
            setcookie('sgei_usuario', $recordar ? $username : '',
                      ['expires' => $recordar ? time() + 60 * 60 * 24 * 30 : time() - 3600] + $opcionesCookie);

            $tipo = Auth::tipoPersonaActual();
            if (isset($roles[$tipo])) {
                irAlPanel($tipo);
            }
            Auth::logout();   // tipo_persona raro en la base: no dejamos entrar
            $error = 'Tu usuario no tiene un rol válido. Consultá con secretaría.';
        } elseif ($error === '') {
            // Mismo mensaje para usuario o clave mal: no le damos pistas a un intruso
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}

/** Escapa texto para mostrarlo en HTML (evita inyección de código). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · SGEI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body style="background:linear-gradient(135deg,var(--sgei-azul-oscuro) 0%,var(--sgei-azul) 50%,var(--sgei-celeste) 100%);">
<main class="d-flex align-items-center justify-content-center p-3" style="min-height:100dvh">
  <div class="card w-100" style="max-width:26rem;border-top:5px solid var(--sgei-amarillo)">
    <div class="card-body p-4 p-sm-5">

      <!-- Logo y nombre -->
      <div class="text-center mb-4">
        <span class="sgei-marca__sol mx-auto mb-3" style="width:4.5rem;height:4.5rem;font-size:2.4rem"><i class="bi bi-sun-fill" aria-hidden="true"></i></span>
        <h1 class="sgei-marca__nombre h2 mb-1" style="color:var(--sgei-azul-oscuro)">SGEI</h1>
        <p class="text-body-secondary mb-0 small fw-semibold">Sistema de Gestión Educativa Integral</p>
      </div>

      <!-- Error del servidor (usuario/clave mal, sin conexión...) en rojo -->
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger small" role="alert">
          <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> <?= e($error) ?>
        </div>
      <?php endif; ?>

      <!-- Formulario: se manda por POST a esta misma página -->
      <form method="post" action="" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="usuario" class="form-label requerido">Usuario</label>
          <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
            <input id="usuario" name="username" class="form-control" maxlength="50" required
                   autocomplete="username" placeholder="Ej: mfernandez" value="<?= e($username) ?>"
                   <?= $username === '' ? 'autofocus' : '' ?>>
            <div class="invalid-feedback">Escribí tu usuario.</div>
          </div>
        </div>

        <div class="mb-2">
          <label for="clave" class="form-label requerido">Contraseña</label>
          <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
            <input id="clave" name="password" type="password" class="form-control" required
                   autocomplete="current-password" <?= $username !== '' ? 'autofocus' : '' ?>>
            <button type="button" id="verClave" class="btn btn-outline-primary" aria-label="Mostrar contraseña">
              <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            <div class="invalid-feedback">Escribí tu contraseña.</div>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 small">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="recordar" name="recordar" <?= $recordar ? 'checked' : '' ?>>
            <label class="form-check-label" for="recordar">Recordar mi usuario</label>
          </div>
          <a href="#ayudaClave" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="ayudaClave">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="collapse mb-3" id="ayudaClave">
          <div class="alert alert-info small mb-0">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            Pedile a secretaría de la escuela que te genere una contraseña nueva.
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Ingresar
        </button>
      </form>

      <?php if (MODO_PRUEBA): ?>
      <!-- MODO PRUEBA: entrar a un panel sin contraseña (sacar antes de entregar) -->
      <form method="get" action="" class="alert alert-warning mt-4 mb-0 small" role="note">
        <i class="bi bi-cone-striped" aria-hidden="true"></i>
        <div class="w-100">
          <label for="probar"><strong>Modo prueba:</strong> entrar como</label>
          <div class="input-group input-group-sm mt-2">
            <select id="probar" name="probar" class="form-select">
              <?php foreach ($roles as $clave => $nombre): ?>
                <option value="<?= e($clave) ?>"><?= e($nombre) ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Entrar</button>
          </div>
        </div>
      </form>
      <?php endif; ?>

    </div>
    <div class="card-footer text-center small text-body-secondary">Software libre y gratuito para escuelas · <?= date('Y') ?></div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!-- app.js: activa la validación de .needs-validation (campos vacíos en rojo) -->
<script src="../../assets/js/app.js"></script>
<script>
  // Ojito: muestra u oculta la contraseña
  document.getElementById('verClave').addEventListener('click', function () {
    const campo   = document.getElementById('clave');
    const mostrar = campo.type === 'password';
    campo.type = mostrar ? 'text' : 'password';
    this.innerHTML = mostrar ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    this.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
  });
</script>
</body>
</html>
