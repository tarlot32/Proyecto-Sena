<?php
// controllers/AuthController.php - Controlador de autenticación y registro
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

$action = $_GET['action'] ?? '';
$usuarioModel = new Usuario($conn);

// Acción: REGISTRO DE USUARIOS
if ($action === 'register') {
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $id_rol = intval($_POST['id_rol'] ?? 2); // 1 = Administradora, 2 = Vendedora

    if (empty($nombre) || empty($correo) || empty($password)) {
        $_SESSION['error'] = 'Todos los campos obligatorios deben llenarse.';
        header('Location: ../views/auth/register.php');
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Las contraseñas no coinciden.';
        header('Location: ../views/auth/register.php');
        exit;
    }

    // Verificar si el correo ya existe
    if ($usuarioModel->obtenerPorCorreo($correo)) {
        $_SESSION['error'] = 'El correo electrónico ya está registrado.';
        header('Location: ../views/auth/register.php');
        exit;
    }

    // Encriptar contraseña y registrar
    $hash = password_hash($password, PASSWORD_BCRYPT);
    if ($usuarioModel->registrar($nombre, $correo, $hash, $id_rol)) {
        $_SESSION['mensaje'] = "¡Cuenta Registrada! La cuenta de '{$nombre}' ({$correo}) ha sido creada exitosamente. Ya puedes acceder.";
        header('Location: ../views/auth/login.php');
        exit;
    } else {
        $_SESSION['error'] = 'Ocurrió un error al registrar el usuario.';
        header('Location: ../views/auth/register.php');
        exit;
    }
}

// Acción: INICIO DE SESIÓN
if ($action === 'login') {
    $correo = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($correo) || empty($password)) {
        $_SESSION['error'] = 'Por favor ingresa tu correo y contraseña.';
        header('Location: ../views/auth/login.php');
        exit;
    }

    $usuario = $usuarioModel->obtenerPorCorreo($correo);

    if ($usuario && password_verify($password, $usuario['contrasena_hash'])) {
        if ($usuario['estado'] !== 'activo') {
            $_SESSION['error'] = 'Tu cuenta se encuentra inactiva.';
            header('Location: ../views/auth/login.php');
            exit;
        }

        // Crear Sesión
        $_SESSION['usuario_id'] = $usuario['id_usuario'];
        $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
        $_SESSION['usuario_rol'] = $usuario['id_rol'];

        // Redirigir al Panel Principal del Administrador
        header('Location: ../views/dashboard/admin.php');
        exit;
    } else {
        $_SESSION['error'] = 'Correo o contraseña incorrectos.';
        header('Location: ../views/auth/login.php');
        exit;
    }
}

// Acción: CERRAR SESIÓN (Redirige directamente al Login)
if ($action === 'logout') {
    session_destroy();
    session_start();
    $_SESSION['mensaje'] = 'Has cerrado sesión correctamente.';
    header('Location: ../views/auth/login.php');
    exit;
}
?>
