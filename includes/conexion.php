<?php
// Conexión a MySQL con PDO (valores por defecto de XAMPP)
$host     = 'localhost';
$base     = 'cafe_aroma';
$usuarioBD = 'root';
$claveBD   = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$base;charset=utf8mb4", $usuarioBD, $claveBD, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No fue posible conectar con la base de datos. Revisa que MySQL esté activo.');
}
