<?php
// views/gastos/index.php - Módulo de Gastos (Con Layout Sidebar)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Gasto.php';
require_once __DIR__ . '/../../models/Proveedor.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 1) {
    $_SESSION['error'] = "Solo las Administradoras tienen acceso al Módulo de Gastos.";
    header('Location: ../dashboard/admin.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$gastoModel = new Gasto($conn);
$proveedorModel = new Proveedor($conn);

$gastos = $gastoModel->obtenerTodos();
$proveedores = $proveedorModel->obtenerTodos();

$totalMontoGastos = 0;
$montoProveedores = 0;
$montoInternos = 0;

foreach ($gastos as $g) {
    $val = floatval($g['monto']);
    $totalMontoGastos += $val;
    if ($g['tipo_gasto'] === 'pedido_proveedor') {
        $montoProveedores += $val;
    } else {
        $montoInternos += $val;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Gastos | El Dorado Insumos</title>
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
                
                <!-- Encabezado con Botón Registrar Gasto -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold brand-font text-dark mb-1">
                            <i class="bi bi-wallet2 text-warning me-2"></i>Gestión de Gastos e Inversiones
                        </h2>
                        <p class="text-muted mb-0">Control de pedidos a proveedores, egresos operativos e inversiones internas.</p>
                    </div>
                    <button type="button" class="btn btn-gold-action" data-bs-toggle="modal" data-bs-target="#modalAgregarGasto">
                        <i class="bi bi-plus-circle me-1"></i> Registrar Nuevo Gasto
                    </button>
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

                <!-- Tarjetas KPI -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Gastos Acumulados</small>
                                <h3 class="fw-bold text-danger mb-0 mt-1">$<?= number_format($totalMontoGastos, 2) ?></h3>
                            </div>
                            <div class="kpi-icon bg-danger bg-opacity-10 text-danger">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Pedidos a Proveedores</small>
                                <h3 class="fw-bold text-warning mb-0 mt-1">$<?= number_format($montoProveedores, 2) ?></h3>
                            </div>
                            <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Gastos Internos</small>
                                <h3 class="fw-bold text-info mb-0 mt-1">$<?= number_format($montoInternos, 2) ?></h3>
                            </div>
                            <div class="kpi-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-receipt"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla Completa de Gastos -->
                <div class="card-table-container">
                    <div class="table-header-bar">
                        <h5 class="fw-bold text-dark mb-0 brand-font">Historial de Egresos y Compras</h5>
                        <div class="d-flex align-items-center gap-2" style="max-width: 300px;">
                            <input type="text" id="inputBuscarGasto" class="form-control form-control-sm" placeholder="Buscar por concepto o proveedor...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle" id="tablaGastos">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tipo de Gasto</th>
                                    <th>Descripción / Concepto</th>
                                    <th>Proveedor</th>
                                    <th>Monto</th>
                                    <th>Registrado Por</th>
                                    <th>Fecha</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($gastos)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="bi bi-wallet2 display-4 d-block mb-2 text-muted"></i>
                                            No hay gastos o egresos registrados aún.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($gastos as $g): ?>
                                    <tr>
                                        <td class="fw-bold text-warning">#<?= $g['id_gasto'] ?></td>
                                        <td>
                                            <?php if ($g['tipo_gasto'] === 'pedido_proveedor'): ?>
                                                <span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill px-3 py-2">
                                                    <i class="bi bi-truck me-1"></i>Pedido Proveedor
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-receipt me-1"></i>Gasto Interno
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($g['descripcion']) ?></div>
                                        </td>
                                        <td class="text-muted fw-semibold">
                                            <?= htmlspecialchars($g['proveedor']) ?>
                                        </td>
                                        <td class="fw-bold text-danger fs-6">
                                            $<?= number_format($g['monto'], 2) ?>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($g['registrado_por']) ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= htmlspecialchars($g['fecha']) ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="../../controllers/GastoController.php?action=eliminar&id=<?= $g['id_gasto'] ?>" 
                                               class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                               onclick="return confirm('¿Deseas eliminar este registro de gasto?')"
                                               title="Eliminar Gasto">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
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

    <!-- MODAL REGISTRAR GASTO -->
    <div class="modal fade" id="modalAgregarGasto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-plus-circle text-warning me-2"></i>Registrar Nuevo Gasto / Compra
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/GastoController.php?action=crear" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Gasto *</label>
                            <select name="tipo_gasto" id="selectTipoGasto" class="form-select" required>
                                <option value="gasto_interno">Gasto Operativo Interno (Servicios, Mantenimiento)</option>
                                <option value="pedido_proveedor">Pedido / Compra a Proveedor</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="divProveedorSelect">
                            <label class="form-label fw-bold">Proveedor Asociado</label>
                            <select name="id_proveedor" class="form-select">
                                <option value="">-- Seleccionar Proveedor --</option>
                                <?php foreach ($proveedores as $prov): ?>
                                    <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre_empresa']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción / Concepto *</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej: Compra lote fertilizante / Pago energía" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Monto Total ($) *</label>
                            <input type="number" step="0.01" name="monto" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-save me-1"></i> Guardar Gasto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const selectTipo = document.getElementById('selectTipoGasto');
        const divProv = document.getElementById('divProveedorSelect');

        selectTipo.addEventListener('change', function() {
            if (this.value === 'pedido_proveedor') {
                divProv.classList.remove('d-none');
            } else {
                divProv.classList.add('d-none');
            }
        });

        document.getElementById('inputBuscarGasto').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaGastos tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
