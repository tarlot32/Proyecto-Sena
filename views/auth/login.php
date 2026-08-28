<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

$error = $_SESSION['error'] ?? '';
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['error'], $_SESSION['mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | El Dorado Insumos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body style="background: linear-gradient(135deg, rgba(7, 7, 9, 0.92) 0%, rgba(18, 18, 22, 0.88) 100%), url('../../public/img/banner_licoreria.jpg') center/cover no-repeat fixed; min-height: 100vh;" class="d-flex align-items-center justify-content-center py-5">

    <div class="container" style="max-width: 440px;">
        <!-- Card Flotante Estilo Licorería Luxury -->
        <div class="card border-0 p-4 p-sm-5 shadow-lg rounded-4 position-relative" style="background: rgba(18, 18, 22, 0.95); backdrop-filter: blur(25px); border: 1px solid rgba(212, 175, 55, 0.35) !important; border-top: 5px solid #d4af37 !important; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.95) !important;">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center text-warning rounded-circle mb-3" style="width: 76px; height: 76px; font-size: 2.2rem; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);">
                    <i class="fa-solid fa-wine-glass"></i>
                </div>
                <h3 class="fw-bold brand-font mb-1" style="color: #f3e5ab; letter-spacing: 1.5px;">EL DORADO</h3>
                <p class="text-warning small text-uppercase fw-semibold" style="letter-spacing: 2px; font-size: 0.72rem;">Vinos, Licorería & Boutique POS</p>
            </div>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2 rounded-3 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($mensaje) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2 rounded-3 mb-3 text-white" style="background: rgba(220, 38, 38, 0.2); border: 1px solid #ef4444 !important;" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="../../controllers/AuthController.php?action=login" method="POST">
                <div class="mb-3">
                    <label for="correo" class="form-label fw-bold text-warning fs-7" style="letter-spacing: 0.5px;">CORREO ELECTRÓNICO</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0" style="background-color: #1a1a22; border-color: rgba(212, 175, 55, 0.3); color: #d4af37;"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" id="correo" class="form-control border-start-0 py-2" placeholder="sommelier@eldorado.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold text-warning fs-7" style="letter-spacing: 0.5px;">CONTRASEÑA</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0" style="background-color: #1a1a22; border-color: rgba(212, 175, 55, 0.3); color: #d4af37;"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 py-2" placeholder="••••••••" required>
                    </div>
                </div>

                <!-- Botón Principal: Iniciar Sesión -->
                <button type="submit" class="btn btn-gold w-100 py-3 fw-bold shadow">
                    <i class="bi bi-key-fill me-2"></i> Acceder a Cava
                </button>
            </form>

            <div class="text-center pt-4 mt-3" style="border-top: 1px solid rgba(212, 175, 55, 0.15);">
                <a href="../../public/index.php" class="text-decoration-none text-muted fs-7 hover-gold">
                    <i class="bi bi-arrow-left me-1"></i> Volver a la boutique principal
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
