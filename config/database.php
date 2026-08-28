<?php
// Configuración de conexión a la base de datos MySQL (Laragon)

$host = '127.0.0.1';
$user = 'root';
$password = '';
$bd = 'bddorado';
$port = 3306; // Puerto por defecto en Laragon (cambiar a 3320 si aplica)

try {
    $conn = new mysqli($host, $user, $password, $bd, $port);
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>
