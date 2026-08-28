<?php
// views/historial_ventas/index.php - Módulo Independiente de Historial de Ventas (Con Footer Interno)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Venta.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = ($_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$ventaModel = new Venta($conn);
$ventas = $ventaModel->obtenerTodas();

// KPIs
$totalVentas = count($ventas);
$montoTotalVentas = 0;
$ventasNequi = 0;
$ventasEfectivo = 0;

foreach ($ventas as $v) {
    $val = floatval($v['total']);
    $montoTotalVentas += $val;
    if ($v['metodo_pago'] === 'nequi') {
        $ventasNequi++;
    } else {
        $ventasEfectivo++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Ventas | El Dorado Insumos</title>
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
                
                <!-- Encabezado Principal -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold brand-font text-dark mb-1">
                            <i class="bi bi-journal-bookmark-fill text-warning me-2"></i>Historial de Ventas
                        </h2>
                        <p class="text-muted mb-0">Listado histórico completo de todas las ventas y comprobantes registrados.</p>
                    </div>
                    <a href="../ventas/index.php" class="btn btn-gold-action">
                        <i class="bi bi-cart-plus me-1"></i> Ir a Terminal Ventas
                    </a>
                </div>

                <!-- Alertas de Sesión -->
                <?php if (isset($_SESSION['mensaje'])): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Tabla Completa de Historial de Ventas -->
                <div class="card-table-container">
                    <div class="table-header-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <h5 class="fw-bold text-dark mb-0 brand-font">Registro Histórico de Comprobantes</h5>
                        <div class="d-flex align-items-center gap-2" style="max-width: 320px;">
                            <input type="text" id="inputBuscarHistorial" class="form-control form-control-sm" placeholder="Buscar por recibo o vendedor...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle" id="tablaHistorialVentas">
                            <thead>
                                <tr>
                                    <th>Recibo #</th>
                                    <th>Fecha / Hora</th>
                                    <th>Vendedor</th>
                                    <th>Método de Pago</th>
                                    <th>Total Venta</th>
                                    <th>Comprobante Nequi</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($ventas)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-receipt-cutoff display-4 d-block mb-2 text-muted"></i>
                                            No hay registros de ventas almacenados en el historial aún.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($ventas as $v): ?>
                                    <tr>
                                        <td class="fw-bold text-warning fs-6"><?= htmlspecialchars($v['numero_recibo']) ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($v['fecha_hora']) ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($v['vendedor']) ?></td>
                                        <td>
                                            <?php if ($v['metodo_pago'] === 'nequi'): ?>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-phone-fill me-1"></i>Nequi
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-cash me-1"></i>Efectivo
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold text-success fs-6">$<?= number_format($v['total'], 2) ?></td>
                                        <td>
                                            <?php if (!empty($v['evidencia_nequi'])): ?>
                                                <a href="../../<?= htmlspecialchars($v['evidencia_nequi']) ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                                    <i class="bi bi-image me-1"></i>Ver Foto Nequi
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success rounded-pill px-3 py-2"><?= htmlspecialchars(strtoupper($v['estado'])) ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Component Inside Body -->
                <?php include_once __DIR__ . '/../layouts/footer.php'; ?>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS & Script de Filtro -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('inputBuscarHistorial').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaHistorialVentas tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
