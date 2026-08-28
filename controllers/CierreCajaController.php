<?php
// controllers/CierreCajaController.php - Controlador de Cierres de Caja
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/CierreCaja.php';

$cierreModel = new CierreCaja($conn);
$action = $_GET['action'] ?? '';

if ($action === 'realizar') {
    $id_usuario = $_SESSION['usuario_id'] ?? 0;
    $monto_fisico = floatval($_POST['monto_fisico'] ?? 0);
    $monto_sistema = isset($_POST['monto_sistema']) ? floatval($_POST['monto_sistema']) : null;
    $hora_apertura = trim($_POST['hora_apertura'] ?? '');
    $hora_cierre = trim($_POST['hora_cierre'] ?? '');

    if ($id_usuario <= 0) {
        $_SESSION['error'] = 'Debe haber una sesión activa para realizar el cierre de caja.';
        header('Location: ../views/auth/login.php');
        exit;
    }

    if ($monto_fisico < 0) {
        $_SESSION['error'] = 'El monto físico en caja debe ser un número válido.';
        header('Location: ../views/cierre_caja/index.php');
        exit;
    }

    $id_cierre = $cierreModel->realizarCierre($id_usuario, $monto_fisico, $monto_sistema, $hora_apertura, $hora_cierre);

    if ($id_cierre) {
        $_SESSION['mensaje'] = "¡Cierre de Caja Registrado! Se ha registrado el cierre de caja #{$id_cierre} con un arqueo físico de $" . number_format($monto_fisico, 2) . " exitosamente.";
    }

    header('Location: ../views/cierre_caja/index.php');
    exit;
}
?>
