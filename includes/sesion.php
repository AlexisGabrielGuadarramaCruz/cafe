<?php
// Sesión segura y funciones de control de acceso
date_default_timezone_set('America/Mexico_City');
const TIEMPO_INACTIVIDAD = 900; // 15 minutos

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']), // true cuando el sitio use HTTPS
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

// Cierre automático por inactividad
if (isset($_SESSION['usuario_id'], $_SESSION['ultima_actividad'])
    && time() - $_SESSION['ultima_actividad'] > TIEMPO_INACTIVIDAD) {
    session_unset();
    session_destroy();
    header('Location: login.php?expirada=1');
    exit;
}
$_SESSION['ultima_actividad'] = time();

// Protege una página: sin sesión se envía al login
function requerir_sesion(): void {
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php?acceso=denegado');
        exit;
    }
    header('Cache-Control: no-store'); // evita verla con el botón "Atrás" al salir
}

// Escapa texto antes de mostrarlo (previene XSS)
function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// Token contra falsificación de peticiones (CSRF)
function token_csrf(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function validar_csrf(): void {
    if (!hash_equals(token_csrf(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Solicitud no válida. Recarga la página.');
    }
}
