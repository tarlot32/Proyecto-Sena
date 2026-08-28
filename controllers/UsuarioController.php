<?php
// controllers/UsuarioController.php - Controlador de Usuarios
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

$usuarioModel = new Usuario($conn);
$action = $_GET['action'] ?? '';

// Solo Administradoras (rol 1) pueden gestionar usuarios
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 1) {
    $_SESSION['error'] = "Solo la Administradora tiene acceso a la gestión de usuarios.";
    header('Location: ../views/dashboard/admin.php');
    exit;
}

// Acción: Crear Usuario
if ($action === 'crear') {
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $id_rol = intval($_POST['id_rol'] ?? 2);

    if (empty($nombre) || empty($correo) || empty($password)) {
        $_SESSION['error'] = 'Nombre, correo y contraseña son campos obligatorios.';
        header('Location: ../views/usuarios/index.php');
        exit;
    }

    if ($usuarioModel->obtenerPorCorreo($correo)) {
        $_SESSION['error'] = 'El correo electrónico ya se encuentra registrado.';
        header('Location: ../views/usuarios/index.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    if ($usuarioModel->registrar($nombre, $correo, $hash, $id_rol)) {
        $_SESSION['mensaje'] = "¡Usuario Registrado! Se ha registrado al usuario '{$nombre}' ({$correo}) exitosamente.";
    } else {
        $_SESSION['error'] = "No se pudo registrar el usuario.";
    }

    header('Location: ../views/usuarios/index.php');
    exit;
}

// Acción: Actualizar Usuario
if ($action === 'actualizar') {
    $id_usuario = intval($_POST['id_usuario'] ?? 0);
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $id_rol = intval($_POST['id_rol'] ?? 2);
    $estado = trim($_POST['estado'] ?? 'activo');
    $password = trim($_POST['password'] ?? '');

    if ($id_usuario <= 0 || empty($nombre) || empty($correo)) {
        $_SESSION['error'] = 'Todos los campos obligatorios deben estar completos.';
        header('Location: ../views/usuarios/index.php');
        exit;
    }

    $hash = !empty($password) ? password_hash($password, PASSWORD_BCRYPT) : null;

    if ($usuarioModel->actualizar($id_usuario, $nombre, $correo, $id_rol, $estado, $hash)) {
        $_SESSION['mensaje'] = "Usuario actualizado con éxito.";
    } else {
        $_SESSION['error'] = "No se pudo actualizar el usuario.";
    }

    header('Location: ../views/usuarios/index.php');
    exit;
}

// Acción: Eliminar Usuario
if ($action === 'eliminar') {
    $id = intval($_GET['id'] ?? 0);
    
    // Evitar auto-eliminación de la cuenta actual
    if ($id === intval($_SESSION['usuario_id'])) {
        $_SESSION['error'] = "No puedes eliminar tu propia cuenta en uso.";
        header('Location: ../views/usuarios/index.php');
        exit;
    }

    if ($id > 0) {
        $usuarioModel->eliminar($id);
        $_SESSION['mensaje'] = "Usuario eliminado correctamente.";
    }
    header('Location: ../views/usuarios/index.php');
    exit;
}
?>
