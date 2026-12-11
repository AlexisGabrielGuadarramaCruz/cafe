<?php
require 'includes/sesion.php';
requerir_sesion(); // página protegida
require 'includes/conexion.php';
require 'includes/plantilla.php';

$menu = ['Café americano' => 35, 'Capuchino' => 50, 'Frappé de moka' => 65, 'Concha artesanal' => 25];
$id = $_SESSION['usuario_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    if (isset($_POST['cancelar'])) {
        // Solo se puede borrar un pedido propio
        $sql = $pdo->prepare('DELETE FROM pedidos WHERE id = ? AND usuario_id = ?');
        $sql->execute([(int)$_POST['cancelar'], $id]);
        header('Location: pedidos.php?cancelado=1');
        exit;
    }
    $producto = $_POST['producto'] ?? '';
    $cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT,
                           ['options' => ['min_range' => 1, 'max_range' => 20]]);
    if (!isset($menu[$producto]) || $cantidad === false) {
        $error = 'Elige un producto y una cantidad de 1 a 20.';
    } else {
        $total = $menu[$producto] * $cantidad; // el precio lo decide el servidor
        $sql = $pdo->prepare('INSERT INTO pedidos (usuario_id, producto, cantidad, total) VALUES (?, ?, ?, ?)');
        $sql->execute([$id, $producto, $cantidad, $total]);

        // Manejo de archivos: bitácora de pedidos
        $linea = date('Y-m-d H:i:s') . " | {$_SESSION['usuario']} | $producto x $cantidad | $$total\n";
        file_put_contents(__DIR__ . '/datos/pedidos.txt', $linea, FILE_APPEND | LOCK_EX);

        header('Location: pedidos.php?ok=1');
        exit;
    }
}

$sql = $pdo->prepare('SELECT id, producto, cantidad, total, creado_en FROM pedidos WHERE usuario_id = ? ORDER BY id DESC');
$sql->execute([$id]);
$pedidos = $sql->fetchAll();

encabezado('Pedidos'); ?>
<h1>Hola, <?= e($_SESSION['usuario']) ?></h1>
<?php if ($error): ?><p class="aviso error" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET['ok'])): ?><p class="aviso exito" role="status">¡Pedido registrado!</p><?php endif; ?>
<?php if (isset($_GET['cancelado'])): ?><p class="aviso exito" role="status">Pedido cancelado.</p><?php endif; ?>
<form class="formulario" method="post">
  <input type="hidden" name="csrf" value="<?= token_csrf() ?>">
  <label for="producto">Producto</label>
  <select id="producto" name="producto" required>
    <?php foreach ($menu as $nombre => $precio): ?>
      <option value="<?= e($nombre) ?>"><?= e($nombre) ?> - $<?= $precio ?></option>
    <?php endforeach; ?>
  </select>
  <label for="cantidad">Cantidad</label>
  <input type="number" id="cantidad" name="cantidad" min="1" max="20" value="1" required>
  <button class="boton" type="submit">Realizar pedido</button>
</form>

<h2>Mis pedidos</h2>
<?php if (!$pedidos): ?>
  <p class="centrado">Todavía no tienes pedidos.</p>
<?php else: ?>
<div class="tabla-scroll">
<table>
  <tr><th>Producto</th><th>Cantidad</th><th>Total</th><th>Fecha</th><th>Acción</th></tr>
  <?php foreach ($pedidos as $p): ?>
  <tr>
    <td><?= e($p['producto']) ?></td>
    <td><?= (int)$p['cantidad'] ?></td>
    <td>$<?= e($p['total']) ?></td>
    <td><?= e($p['creado_en']) ?></td>
    <td>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= token_csrf() ?>">
        <button class="boton boton-borde" name="cancelar" value="<?= (int)$p['id'] ?>">Cancelar</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php endif; ?>
<?php pie();
