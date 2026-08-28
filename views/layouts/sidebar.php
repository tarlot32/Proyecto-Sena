<?php
// views/layouts/sidebar.php - Barra Lateral de Navegación (Con Cierre de Caja Independiente)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<aside class="app-sidebar shadow-lg">
    <!-- Brand Header -->
    <div class="sidebar-brand" style="height: 70px; display: flex; align-items: center; padding: 0 24px; background: rgba(0, 0, 0, 0.6); border-bottom: 2px solid #d4af37;">
        <i class="fa-solid fa-wine-glass text-warning fs-2 me-2" style="filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.8));"></i>
        <div class="brand-text">
            <span class="fw-bold brand-font fs-5 text-white d-block" style="letter-spacing: 1px; color: #f3e5ab !important;">EL DORADO</span>
            <small class="text-warning fs-7 fw-bold" style="font-size: 0.68rem; display: block; margin-top: -2px; letter-spacing: 1.5px;">VINOS, LICORERÍA & BOUTIQUE</small>
        </div>
    </div>

    <!-- User Profile Badge -->
    <div class="sidebar-user px-3 py-3 mx-3 my-3 rounded-3" style="background: rgba(212, 175, 55, 0.08); border: 1px solid rgba(212, 175, 55, 0.25);">
        <div class="d-flex align-items-center gap-3">
            <div class="user-avatar text-warning rounded-circle p-2 fs-5 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4);">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="overflow-hidden">
                <h6 class="text-white mb-0 fw-bold text-truncate" style="font-size: 0.95rem; font-family: var(--font-body);"><?= htmlspecialchars($nombreUsuario) ?></h6>
                <span class="badge fs-7 px-2 py-1 mt-1 rounded-pill fw-bold" style="background: #d4af37; color: #0a0a0c; font-size: 0.68rem; letter-spacing: 0.5px;"><?= $rolUsuario ?></span>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="sidebar-menu list-unstyled px-3 mb-0" style="flex-grow: 1; overflow-y: auto;">
        
        <li class="menu-header text-uppercase fs-7 fw-bold px-3 mb-2" style="color: #d4af37; font-size: 0.68rem; letter-spacing: 1px;">Gestión de Cava</li>

        <li class="mb-1">
            <a href="../dashboard/admin.php" class="sidebar-link <?= ($currentDir === 'dashboard') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-3"></i>
                <span>Panel Principal</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="../productos/index.php" class="sidebar-link <?= ($currentDir === 'productos' || $currentDir === 'categorias') ? 'active' : '' ?>">
                <i class="bi bi-cup-straw me-3"></i>
                <span>Productos</span>
            </a>
        </li>

        <?php if ($esAdmin): ?>
        <li class="mb-1">
            <a href="../proveedores/index.php" class="sidebar-link <?= ($currentDir === 'proveedores') ? 'active' : '' ?>">
                <i class="bi bi-truck me-3"></i>
                <span>Proveedores</span>
            </a>
        </li>
        <?php endif; ?>

        <li class="mb-1">
            <a href="../ventas/index.php" class="sidebar-link <?= ($currentDir === 'ventas') ? 'active' : '' ?>">
                <i class="bi bi-cash-coin me-3"></i>
                <span>Ventas / POS Bar</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="../historial_ventas/index.php" class="sidebar-link <?= ($currentDir === 'historial_ventas') ? 'active' : '' ?>">
                <i class="bi bi-journal-bookmark-fill me-3"></i>
                <span>Historial Recibos</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="../cierre_caja/index.php" class="sidebar-link <?= ($currentDir === 'cierre_caja') ? 'active' : '' ?>">
                <i class="bi bi-safe2-fill me-3"></i>
                <span>Cierre Caja</span>
            </a>
        </li>

        <?php if ($esAdmin): ?>
        <li class="menu-header text-uppercase fs-7 fw-bold px-3 mt-4 mb-2" style="color: #d4af37; font-size: 0.68rem; letter-spacing: 1px;">Administración Cava</li>

        <li class="mb-1">
            <a href="../reportes/index.php" class="sidebar-link <?= ($currentDir === 'reportes') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-line-fill me-3 text-warning"></i>
                <span>Reportes</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="../gastos/index.php" class="sidebar-link <?= ($currentDir === 'gastos') ? 'active' : '' ?>">
                <i class="bi bi-wallet2 me-3"></i>
                <span>Gastos & Finanzas</span>
            </a>
        </li>

        <li class="mb-1">
            <a href="../usuarios/index.php" class="sidebar-link <?= ($currentDir === 'usuarios') ? 'active' : '' ?>">
                <i class="bi bi-people-fill me-3"></i>
                <span>Usuarios</span>
            </a>
        </li>
        <?php endif; ?>

    </ul>

    <!-- Logout Footer -->
    <div class="sidebar-footer p-3 mt-auto" style="border-top: 1px solid rgba(212,175,55,0.15);">
        <a href="../../controllers/AuthController.php?action=logout" class="btn btn-outline-warning w-100 py-2 rounded-3 d-flex align-items-center justify-content-center gap-2 fw-bold" style="font-size: 0.85rem; border-color: rgba(212,175,55,0.4); color: #d4af37;">
            <i class="bi bi-box-arrow-right"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>
