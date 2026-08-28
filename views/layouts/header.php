<?php
// views/layouts/header.php - Barra Superior (Top Header Layout Robusto)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';
?>
<!-- FontAwesome 6 & SweetAlert2 CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<header class="app-top-header d-flex align-items-center justify-content-between px-4" style="height: 70px; margin-left: 270px; position: fixed; top: 0; right: 0; left: 0; z-index: 1030; background: linear-gradient(90deg, #070709 0%, #121216 100%); border-bottom: 1px solid rgba(212, 175, 55, 0.3); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);">
    <div class="d-flex align-items-center gap-3">
        <div class="header-breadcrumb d-flex align-items-center gap-2">
            <i class="fa-solid fa-wine-glass text-warning fs-5" style="filter: drop-shadow(0 0 6px rgba(212, 175, 55, 0.6));"></i>
            <span class="text-warning small fw-bold brand-font" style="letter-spacing: 1px;">BOUTIQUE DE VINOS & LICORERÍA EL DORADO</span>
            <span class="text-secondary fs-6">/</span>
            <span class="fw-bold text-white text-capitalize fs-6" style="letter-spacing: 0.5px;"><?= basename(dirname($_SERVER['PHP_SELF'])) ?></span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge border px-3 py-2 rounded-pill fw-bold" style="background: rgba(212, 175, 55, 0.15); color: #d4af37; border-color: rgba(212, 175, 55, 0.4) !important;">
            <i class="bi bi-shield-lock-fill text-warning me-1"></i> Rol: <?= $rolUsuario ?>
        </span>
    </div>
</header>
