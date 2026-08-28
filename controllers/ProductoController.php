<?php
// controllers/ProductoController.php - Controlador de Productos
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Producto.php';

$productoModel = new Producto($conn);
$action = $_GET['action'] ?? '';

// Acción: Crear Producto
if ($action === 'crear') {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $id_proveedor = !empty($_POST['id_proveedor']) ? intval($_POST['id_proveedor']) : null;
    $precio_venta = floatval($_POST['precio_venta'] ?? 0);
    $stock_actual = intval($_POST['stock_actual'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 0);

    if (empty($codigo) || empty($nombre) || $id_categoria <= 0 || $precio_venta <= 0) {
        $_SESSION['error'] = 'El código, nombre, categoría y precio de venta son obligatorios.';
        header('Location: ../views/productos/index.php');
        exit;
    }

    if ($productoModel->crear($codigo, $nombre, $descripcion, $id_categoria, $id_proveedor, $precio_venta, $stock_actual, $stock_minimo)) {
        $_SESSION['mensaje'] = "¡Producto Registrado! Se ha registrado el producto '{$nombre}' (Código: {$codigo}) exitosamente en la cava.";
    } else {
        $_SESSION['error'] = "No se pudo registrar el producto. Revisa si el código ya existe.";
    }

    header('Location: ../views/productos/index.php');
    exit;
}

// Acción: Actualizar Producto
if ($action === 'actualizar') {
    $id_producto = intval($_POST['id_producto'] ?? 0);
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id_categoria = intval($_POST['id_categoria'] ?? 0);
    $id_proveedor = !empty($_POST['id_proveedor']) ? intval($_POST['id_proveedor']) : null;
    $precio_venta = floatval($_POST['precio_venta'] ?? 0);
    $stock_actual = intval($_POST['stock_actual'] ?? 0);
    $stock_minimo = intval($_POST['stock_minimo'] ?? 0);

    if ($id_producto <= 0 || empty($codigo) || empty($nombre) || $id_categoria <= 0 || $precio_venta <= 0) {
        $_SESSION['error'] = 'Todos los campos obligatorios deben completarse correctamente.';
        header('Location: ../views/productos/index.php');
        exit;
    }

    if ($productoModel->actualizar($id_producto, $codigo, $nombre, $descripcion, $id_categoria, $id_proveedor, $precio_venta, $stock_actual, $stock_minimo)) {
        $_SESSION['mensaje'] = "Producto actualizado con éxito.";
    } else {
        $_SESSION['error'] = "No se pudo actualizar el producto.";
    }

    header('Location: ../views/productos/index.php');
    exit;
}

// Acción: Eliminar Producto
if ($action === 'eliminar') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $productoModel->eliminar($id);
        $_SESSION['mensaje'] = "Producto eliminado correctamente.";
    }
    header('Location: ../views/productos/index.php');
    exit;
}
?>
