<?php
require 'includes/sesion.php';
require 'includes/conexion.php';
require 'includes/plantilla.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $usuario = trim($_POST['usuario'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $clave   = $_POST['contrasena'] ?? '';

    if (!preg_match('/^\w{4,30}$/', $usuario)) {
        $error = 'El usuario debe tener de 4 a 30 letras, números o guion bajo.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escribe un correo válido.';
    } elseif (strlen($clave) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        try {
            $sql = $pdo->prepare('INSERT INTO usuarios (usuario, contrasena, correo) VALUES (?, ?, ?)');
            $sql->execute([$usuario, password_hash($clave, PASSWORD_DEFAULT), $correo]);
            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') { throw $ex; }
            $error = 'Ese usuario o correo ya está registrado.';
        }
    }
}

encabezado('Crear cuenta'); ?>
<h1>Crear cuenta</h1>
<?php if ($error): ?><p class="aviso error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form class="formulario" method="post">
  <input type="hidden" name="csrf" value="<?= token_csrf() ?>">
  <label for="usuario">Usuario</label>
  <input type="text" id="usuario" name="usuario" minlength="4" maxlength="30" autocomplete="username"
         value="<?= e($_POST['usuario'] ?? '') ?>" required>
  <label for="correo">Correo electrónico</label>
  <input type="email" id="correo" name="correo" maxlength="100" autocomplete="email"
         value="<?= e($_POST['correo'] ?? '') ?>" required>
  <label for="contrasena">Contraseña (mínimo 8 caracteres)</label>
  <input type="password" id="contrasena" name="contrasena" minlength="8" autocomplete="new-password" required>
  <button class="boton" type="submit">Registrarme</button>
</form>
<p class="centrado">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
<?php pie();
