<?php
// controllers/CategoriaController.php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/categorias.php';

$categoriaModel = new Categoria($conn);
$action = $_GET['action'] ?? '';

// Acción: Crear Categoría
if ($action === 'crear') {
    $nombre = trim($_POST['nombre_categoria'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (!empty($nombre)) {
        $categoriaModel->crear($nombre, $descripcion);
        $_SESSION['mensaje'] = "¡Categoría Registrada! Se ha registrado la categoría '{$nombre}' exitosamente.";
    } else {
        $_SESSION['error'] = "El nombre de la categoría es obligatorio.";
    }
    header('Location: ../views/categorias/index.php');
    exit;
}

// Acción: Eliminar Categoría
if ($action === 'eliminar') {
    $id = $_GET['id'] ?? 0;
    if ($id > 0) {
        $categoriaModel->eliminar($id);
        $_SESSION['mensaje'] = "Categoría eliminada.";
    }
    header('Location: ../views/categorias/index.php');
    exit;
}
?>
