<?php
// controllers/GastoController.php - Controlador del Módulo de Gastos
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Gasto.php';

$gastoModel = new Gasto($conn);
$action = $_GET['action'] ?? '';

// Solo Administradoras (rol 1) pueden administrar el módulo de gastos
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 1) {
    $_SESSION['error'] = "Solo la Administradora tiene acceso a la gestión de gastos.";
    header('Location: ../views/dashboard/admin.php');
    exit;
}

// Acción: Crear Gasto
if ($action === 'crear') {
    $tipo_gasto = trim($_POST['tipo_gasto'] ?? 'gasto_interno');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $monto = floatval($_POST['monto'] ?? 0);
    $id_proveedor = !empty($_POST['id_proveedor']) ? intval($_POST['id_proveedor']) : null;
    $id_usuario = $_SESSION['usuario_id'] ?? 1;

    if (empty($descripcion) || $monto <= 0) {
        $_SESSION['error'] = 'La descripción y el monto mayor a cero son obligatorios.';
        header('Location: ../views/gastos/index.php');
        exit;
    }

    if ($gastoModel->crear($tipo_gasto, $descripcion, $monto, $id_proveedor, $id_usuario)) {
        $_SESSION['mensaje'] = "¡Gasto Registrado! Se ha registrado el gasto '{$descripcion}' por un monto de $" . number_format($monto, 2) . " exitosamente.";
    } else {
        $_SESSION['error'] = "No se pudo registrar el gasto en el sistema.";
    }

    header('Location: ../views/gastos/index.php');
    exit;
}

// Acción: Eliminar Gasto
if ($action === 'eliminar') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $gastoModel->eliminar($id);
        $_SESSION['mensaje'] = "Registro de gasto eliminado correctamente.";
    }
    header('Location: ../views/gastos/index.php');
    exit;
}
?>
