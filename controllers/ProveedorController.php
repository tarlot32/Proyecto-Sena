<?php
// controllers/ProveedorController.php - Controlador de Proveedores
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Proveedor.php';

$proveedorModel = new Proveedor($conn);
$action = $_GET['action'] ?? '';

// Acción: Crear Proveedor
if ($action === 'crear') {
    $nombre_empresa = trim($_POST['nombre_empresa'] ?? '');
    $contacto = trim($_POST['contacto'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if (!empty($nombre_empresa)) {
        $proveedorModel->crear($nombre_empresa, $contacto, $telefono, $direccion);
        $_SESSION['mensaje'] = "¡Proveedor Registrado! Se ha registrado al proveedor '{$nombre_empresa}' exitosamente.";
    } else {
        $_SESSION['error'] = "El nombre de la empresa proveedora es obligatorio.";
    }
    header('Location: ../views/proveedores/index.php');
    exit;
}

// Acción: Eliminar Proveedor
if ($action === 'eliminar') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $proveedorModel->eliminar($id);
        $_SESSION['mensaje'] = "Proveedor eliminado correctamente.";
    }
    header('Location: ../views/proveedores/index.php');
    exit;
}
?>
