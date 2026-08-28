<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | El Dorado Insumos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: 100vh;" class="d-flex align-items-center justify-content-center py-5">

    <div class="container" style="max-width: 480px;">
        <!-- Card Flotante Estilo Glassmorphism -->
        <div class="card border-0 p-4 p-sm-5 shadow-lg rounded-4" style="background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(20px); border-top: 5px solid var(--gold-primary) !important;">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-dark text-warning rounded-circle mb-3 shadow" style="width: 70px; height: 70px; font-size: 2rem;">
                    <i class="fa-solid fa-wine-glass"></i>
                </div>
                <h3 class="fw-bold brand-font text-dark mb-1">CREAR CUENTA</h3>
                <p class="text-muted small">Registro de nuevos usuarios | Licorería & Cava El Dorado</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2 rounded-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="../../controllers/AuthController.php?action=register" method="POST">
                <div class="mb-3">
                    <label for="nombre_completo" class="form-label fw-bold text-secondary fs-7">NOMBRE COMPLETO</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" name="nombre_completo" id="nombre_completo" class="form-control bg-light border-start-0 py-2" placeholder="Juan Pérez" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label fw-bold text-secondary fs-7">CORREO ELECTRÓNICO</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" id="correo" class="form-control bg-light border-start-0 py-2" placeholder="correo@ejemplo.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="id_rol" class="form-label fw-bold text-secondary fs-7">ROL ASIGNADO</label>
                    <select name="id_rol" id="id_rol" class="form-select bg-light py-2">
                        <option value="1">Administradora</option>
                        <option value="2" selected>Vendedora</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold text-secondary fs-7">CONTRASEÑA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control bg-light border-start-0 py-2" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label fw-bold text-secondary fs-7">CONFIRMAR CONTRASEÑA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control bg-light border-start-0 py-2" placeholder="••••••••" required>
                    </div>
                </div>

                <!-- Botón Principal: Registrarse -->
                <button type="submit" class="btn btn-gold w-100 py-3 fw-bold shadow-sm mb-3">
                    <i class="bi bi-check-circle me-1"></i> Registrar Cuenta
                </button>
            </form>

            <div class="text-center pt-3 border-top">
                <p class="text-muted small mb-2">¿Ya tienes una cuenta registrada?</p>
                <!-- Botón Secundario: Iniciar Sesión -->
                <a href="login.php" class="btn btn-outline-dark w-100 py-2 fw-bold mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Ya tengo cuenta / Iniciar Sesión
                </a>

                <a href="../../public/index.php" class="text-decoration-none text-muted fs-7">
                    <i class="bi bi-arrow-left me-1"></i> Volver a la página principal
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
