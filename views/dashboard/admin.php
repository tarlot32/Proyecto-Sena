<?php
// views/dashboard/admin.php - Panel Principal El Dorado (Con Cierre de Caja Independiente)
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = ($_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal | El Dorado Insumos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

    <div class="app-wrapper">
        <!-- Sidebar Layout Component -->
        <?php include_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <!-- Main Wrapper -->
        <div class="w-100">
            <!-- Top Header Component -->
            <?php include_once __DIR__ . '/../layouts/header.php'; ?>

            <!-- Main Content Area -->
            <main class="app-main-content px-4">
                
                <!-- Alertas -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-warning alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="bi bi-shield-exclamation me-2"></i><?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Banner Saludo con Imagen de Fondo Luxury Licorería -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 rounded-4 p-4 p-md-5 text-white shadow-lg position-relative overflow-hidden" style="background: linear-gradient(90deg, rgba(7, 7, 9, 0.95) 0%, rgba(18, 18, 22, 0.75) 100%), url('../../public/img/banner_licoreria.jpg') center/cover no-repeat; border-left: 6px solid #d4af37 !important; border: 1px solid rgba(212, 175, 55, 0.3);">
                            <span class="badge border px-3 py-2 rounded-pill mb-3 d-inline-block fw-bold" style="background: rgba(212, 175, 55, 0.2); color: #f3e5ab; border-color: rgba(212, 175, 55, 0.4) !important; max-width: 220px;">
                                <i class="bi bi-award-fill text-warning me-1"></i> Rol: <?= $rolUsuario ?>
                            </span>
                            <h2 class="fw-bold brand-font mb-2 fs-1" style="color: #f3e5ab; letter-spacing: 1px;">¡Bienvenido a la Cava, <?= htmlspecialchars($nombreUsuario) ?>! 🥃</h2>
                            <p class="mb-0 text-light opacity-90 fs-6" style="max-width: 780px; line-height: 1.6;">
                                <?php if ($esAdmin): ?>
                                    Panel de Control Sommelier: Gestión unificada de licores finos, inventario de reserva, bodegas proveedoras, punto de venta (POS Bar), comprobantes y personal.
                                <?php else: ?>
                                    Panel de Vendedora: Registro expedito de ventas POS Bar, consulta de catálogo de productos, recibos y conciliación diaria de caja.
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tarjetas Módulos con Diseño Luxury -->
                <div class="row g-4 mb-4">
                    
                    <!-- Tarjeta Productos -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-cup-straw"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Productos</h5>
                            <p class="text-muted small mb-4 flex-grow-1"><?= $esAdmin ? 'Gestión de bebidas, licores finos, preciario y stock.' : 'Consulta de catálogo y disponibilidad en cava.' ?></p>
                            <a href="../productos/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-cup-straw me-2"></i><?= $esAdmin ? 'Gestionar Cava' : 'Ver Catálogo' ?>
                            </a>
                        </div>
                    </div>

                    <?php if ($esAdmin): ?>
                    <!-- Tarjeta Proveedores (Solo Admin) -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-truck"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Proveedores</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Directorio de proveedores y casas de licores importados.</p>
                            <a href="../proveedores/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-building me-2"></i>Administrar
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Tarjeta Ventas POS -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-cash-coin"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Ventas / POS Bar</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Registro de órdenes, cobros inmediatos y recibos.</p>
                            <a href="../ventas/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-cash-coin me-2"></i>Terminal Ventas
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta Historial de Ventas -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Historial Recibos</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Auditoría de tickets emitidos y comprobantes Nequi.</p>
                            <a href="../historial_ventas/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-receipt me-2"></i>Ver Historial
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta Cierre de Caja -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-safe2-fill"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Cierre de Caja</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Conciliación de balances, dinero físico y arqueos.</p>
                            <a href="../cierre_caja/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-calculator me-2"></i>Cierre Caja
                            </a>
                        </div>
                    </div>

                    <?php if ($esAdmin): ?>
                    <!-- Tarjeta Reportes & Analítica (Solo Admin) -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-bar-chart-line-fill"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Reportes & Analítica</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Top productos más vendidos y gráfico de ventas mensuales.</p>
                            <a href="../reportes/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-graph-up me-2"></i>Ver Reportes
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta Gastos (Solo Admin) -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Gastos & Egresos</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Registro de compras de lotes y gastos de operación.</p>
                            <a href="../gastos/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-pie-chart me-2"></i>Gestionar Gastos
                            </a>
                        </div>
                    </div>

                    <!-- Tarjeta Usuarios (Solo Admin) -->
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 rounded-4 p-4 text-center shadow-lg position-relative d-flex flex-column" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3 text-warning" style="width: 70px; height: 70px; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.4); font-size: 2rem;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h5 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Usuarios</h5>
                            <p class="text-muted small mb-4 flex-grow-1">Administración de accesos de sommeliers y vendedoras.</p>
                            <a href="../usuarios/index.php" class="btn btn-gold w-100 mt-auto">
                                <i class="bi bi-person-gear me-2"></i>Gestionar Cuentas
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <!-- Footer Component Inside Body -->
                <?php include_once __DIR__ . '/../layouts/footer.php'; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
