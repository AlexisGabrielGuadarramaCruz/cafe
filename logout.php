<?php
require 'includes/sesion.php';

// Vacía los datos, borra la cookie y destruye la sesión
$_SESSION = [];
$c = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600, 'path' => $c['path'], 'domain' => $c['domain'],
    'secure' => $c['secure'], 'httponly' => $c['httponly'], 'samesite' => $c['samesite'],
]);
session_destroy();
header('Location: login.php?salida=1');
exit;
