<?php
require 'includes/sesion.php';
require 'includes/conexion.php';
require 'includes/plantilla.php';

if (!empty($_SESSION['usuario_id'])) {
    header('Location: pedidos.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['contrasena'] ?? '';

    $sql = $pdo->prepare('SELECT id, usuario, contrasena FROM usuarios WHERE usuario = ?');
    $sql->execute([$usuario]);
    $fila = $sql->fetch();

    if ($fila && password_verify($clave, $fila['contrasena'])) {
        session_regenerate_id(true); // evita la fijación de sesión
        $_SESSION['usuario_id'] = $fila['id'];
        $_SESSION['usuario']    = $fila['usuario'];
        header('Location: pedidos.php');
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}

encabezado('Iniciar sesión'); ?>
<h1>Iniciar sesión</h1>
<?php if ($error): ?><p class="aviso error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET['acceso'])): ?><p class="aviso error" role="alert">Debes iniciar sesión para ver esa página.</p><?php endif; ?>
<?php if (isset($_GET['expirada'])): ?><p class="aviso error" role="alert">Tu sesión expiró por inactividad.</p><?php endif; ?>
<?php if (isset($_GET['registrado'])): ?><p class="aviso exito" role="status">Cuenta creada. Ya puedes iniciar sesión.</p><?php endif; ?>
<?php if (isset($_GET['salida'])): ?><p class="aviso exito" role="status">Cerraste sesión correctamente.</p><?php endif; ?>
<form class="formulario" method="post" action="login.php">
  <input type="hidden" name="csrf" value="<?= token_csrf() ?>">
  <label for="usuario">Usuario</label>
  <input type="text" id="usuario" name="usuario" autocomplete="username" required>
  <label for="contrasena">Contraseña</label>
  <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
  <button class="boton" type="submit">Entrar</button>
</form>
<p class="centrado">¿Eres nuevo? <a href="registro.php">Crea tu cuenta</a></p>
<?php pie();
