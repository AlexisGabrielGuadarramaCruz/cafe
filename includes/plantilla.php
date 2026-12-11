<?php
// Encabezado y pie compartidos por las páginas PHP
function encabezado(string $titulo): void { ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> | Café Aroma</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="barra">
    <a class="logo" href="index.html">Café Aroma</a>
    <nav aria-label="Navegación principal">
      <a href="index.html">Inicio</a>
      <a href="index.html#menu">Menú</a>
      <a href="index.html#contacto">Contacto</a>
      <?php if (!empty($_SESSION['usuario_id'])): ?>
        <a href="pedidos.php">Pedidos</a>
        <a href="cuenta.php">Mi cuenta</a>
        <a class="boton boton-claro" href="logout.php">Cerrar sesión</a>
      <?php else: ?>
        <a href="registro.php">Crear cuenta</a>
        <a class="boton boton-claro" href="login.php">Iniciar sesión</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="contenedor">
<?php }

function pie(): void { ?>
  </main>
  <footer class="pie"><p>© 2026 Café Aroma. Proyecto escolar.</p></footer>
</body>
</html>
<?php }
