<?php
require 'includes/sesion.php';
requerir_sesion(); // página protegida
require 'includes/conexion.php';
require 'includes/plantilla.php';

$id = $_SESSION['usuario_id'];
$error = $exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $correo = trim($_POST['correo'] ?? '');
    $actual = $_POST['actual'] ?? '';
    $nueva  = $_POST['nueva'] ?? '';

    $sql = $pdo->prepare('SELECT contrasena FROM usuarios WHERE id = ?');
    $sql->execute([$id]);
    $hash = (string)$sql->fetchColumn();

    if (!password_verify($actual, $hash)) {
        $error = 'La contraseña actual no es correcta.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escribe un correo válido.';
    } elseif ($nueva !== '' && strlen($nueva) < 8) {
        $error = 'La contraseña nueva debe tener al menos 8 caracteres.';
    } else {
        try {
            $hash = $nueva !== '' ? password_hash($nueva, PASSWORD_DEFAULT) : $hash;
            $pdo->prepare('UPDATE usuarios SET correo = ?, contrasena = ? WHERE id = ?')
                ->execute([$correo, $hash, $id]);
            session_regenerate_id(true);
            $exito = 'Datos actualizados.';
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') { throw $ex; }
            $error = 'Ese correo ya está registrado.';
        }
    }
}

$sql = $pdo->prepare('SELECT usuario, correo, creado_en FROM usuarios WHERE id = ?');
$sql->execute([$id]);
$datos = $sql->fetch();

encabezado('Mi cuenta'); ?>
<h1>Mi cuenta</h1>
<p class="centrado">Usuario: <strong><?= e($datos['usuario']) ?></strong> · Registrado: <?= e($datos['creado_en']) ?></p>
<?php if ($error): ?><p class="aviso error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if ($exito): ?><p class="aviso exito" role="status"><?= e($exito) ?></p><?php endif; ?>
<form class="formulario" method="post">
  <input type="hidden" name="csrf" value="<?= token_csrf() ?>">
  <label for="correo">Correo electrónico</label>
  <input type="email" id="correo" name="correo" value="<?= e($datos['correo']) ?>" required>
  <label for="nueva">Contraseña nueva (opcional)</label>
  <input type="password" id="nueva" name="nueva" minlength="8" autocomplete="new-password">
  <label for="actual">Contraseña actual</label>
  <input type="password" id="actual" name="actual" autocomplete="current-password" required>
  <button class="boton" type="submit">Guardar cambios</button>
</form>
<?php pie();
