<?php
require 'includes/sesion.php';
require 'includes/plantilla.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html#contacto');
    exit;
}

$nombre  = trim($_POST['nombre'] ?? '');
$correo  = trim($_POST['correo'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');
$ok = false;

if ($nombre !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL) && $mensaje !== ''
    && strlen($nombre) <= 120 && strlen($mensaje) <= 2000) {
    // Manejo de archivos: cada mensaje se agrega como una línea JSON
    $registro = json_encode([
        'fecha' => date('Y-m-d H:i:s'), 'nombre' => $nombre,
        'correo' => $correo, 'mensaje' => $mensaje,
    ], JSON_UNESCAPED_UNICODE);
    $ok = file_put_contents(__DIR__ . '/datos/mensajes.txt', $registro . "\n", FILE_APPEND | LOCK_EX) !== false;
}

encabezado('Contacto'); ?>
<h1>Contacto</h1>
<?php if ($ok): ?>
  <p class="aviso exito" role="status">¡Gracias, <?= e($nombre) ?>! Recibimos tu mensaje.</p>
<?php else: ?>
  <p class="aviso error" role="alert">No se pudo enviar. Revisa los datos e inténtalo de nuevo.</p>
<?php endif; ?>
<p class="centrado"><a class="boton" href="index.html">Volver al inicio</a></p>
<?php pie();
