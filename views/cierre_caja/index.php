<?php
// views/cierre_caja/index.php - Módulo Independiente de Cierre de Caja y Arqueo
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/CierreCaja.php';
require_once __DIR__ . '/../../models/Venta.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = ($_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$cierreModel = new CierreCaja($conn);

$cierres = $cierreModel->obtenerTodos();
$conteoVentasHoy = $cierreModel->obtenerConteoVentasHoy();
$totalVentasTurno = $cierreModel->obtenerTotalVentasTurno();
$totalGastosTurno = $cierreModel->obtenerTotalGastosTurno();
$montoSistemaHoy = $cierreModel->obtenerMontoSistemaHoy();
$horaAperturaHoy = $cierreModel->obtenerHoraAperturaHoy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cierre de Caja | El Dorado Insumos</title>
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
                            <i class="bi bi-calculator-fill text-warning me-2"></i>Gestión de Cierre de Caja
                        </h2>
                        <p class="text-muted mb-0">Conciliación de caja por turno, balance neto (Ventas (-) Gastos) e historial de arqueos.</p>
                    </div>
                    <button type="button" class="btn btn-gold-action" data-bs-toggle="modal" data-bs-target="#modalCierreCaja">
                        <i class="bi bi-cash-register me-1"></i> Realizar Cierre de Caja
                    </button>
                </div>

                <!-- Alertas de Sesión Bootstrap 5 -->
                <?php if (isset($_SESSION['mensaje'])): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 me-3 text-success"></i>
                        <div>
                            <strong>¡Operación Exitosa!</strong> <?= $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 me-3 text-danger"></i>
                        <div>
                            <strong>¡Atención!</strong> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Tarjetas KPI Cierres, Ventas, Gastos y Neto del Turno -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="kpi-card border-start border-4 border-success">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Ventas Brutas (+)</small>
                                <h4 class="fw-bold text-success mb-0 mt-1">$<?= number_format($totalVentasTurno, 2) ?></h4>
                                <small class="text-muted"><?= $conteoVentasHoy ?> ventas en turno</small>
                            </div>
                            <div class="kpi-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="kpi-card border-start border-4 border-danger">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Gastos Acumulados (-)</small>
                                <h4 class="fw-bold text-danger mb-0 mt-1">$<?= number_format($totalGastosTurno, 2) ?></h4>
                                <small class="text-muted">Descontado del turno</small>
                            </div>
                            <div class="kpi-icon bg-danger bg-opacity-10 text-danger">
                                <i class="bi bi-wallet2"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="kpi-card border-start border-4 border-primary">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Monto Neto en Sistema (=)</small>
                                <h4 class="fw-bold text-primary mb-0 mt-1">$<?= number_format($montoSistemaHoy, 2) ?></h4>
                                <small class="text-muted">Neto esperado en caja</small>
                            </div>
                            <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-calculator"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="kpi-card border-start border-4 border-warning">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Cierres Realizados</small>
                                <h4 class="fw-bold text-dark mb-0 mt-1"><?= count($cierres) ?> cierres</h4>
                                <small class="text-muted">Historial acumulado</small>
                            </div>
                            <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-file-earmark-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Historial de Cierres de Caja -->
                <div class="card-table-container">
                    <div class="table-header-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0 brand-font">Historial de Cierres de Caja</h5>
                            <small class="text-muted">Cada cierre incluye el descuento de gastos acumulados y reinicia las cifras del turno a $0.00.</small>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <input type="text" id="inputBuscarCierre" class="form-control form-control-sm" placeholder="Buscar cierre..." style="width: 250px;">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle" id="tablaCierres">
                            <thead>
                                <tr>
                                    <th>ID #</th>
                                    <th>Fecha</th>
                                    <th>Hora Apertura</th>
                                    <th>Hora Cierre</th>
                                    <th>Responsable</th>
                                    <th>Gastos Acumulados (-)</th>
                                    <th>Monto Sistema (Neto)</th>
                                    <th>Monto Físico</th>
                                    <th>Diferencia (Auto)</th>
                                    <th>Estado Cierre</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($cierres)): ?>
                                    <tr>
                                        <td colspan="10" class="text-center py-5 text-muted">
                                            <i class="bi bi-calculator display-4 d-block mb-2 text-muted"></i>
                                            No hay cierres de caja registrados aún. ¡Haz clic en <strong>+ Realizar Cierre de Caja</strong> arriba!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($cierres as $c): ?>
                                    <tr>
                                        <td class="fw-bold text-warning">#<?= $c['id_cierre'] ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($c['fecha']) ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($c['hora_apertura'] ?: 'N/A') ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($c['hora_cierre']) ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($c['responsable']) ?></td>
                                        <td class="fw-bold text-danger">-$<?= number_format($c['total_gastos'] ?? 0, 2) ?></td>
                                        <td class="fw-bold text-dark">$<?= number_format($c['monto_sistema'], 2) ?></td>
                                        <td class="fw-bold text-primary">$<?= number_format($c['monto_fisico'], 2) ?></td>
                                        <td class="fw-bold <?= ($c['diferencia'] < 0) ? 'text-danger' : (($c['diferencia'] > 0) ? 'text-warning' : 'text-success') ?>">
                                            $<?= number_format($c['diferencia'], 2) ?>
                                        </td>
                                        <td>
                                            <?php if ($c['estado_cierre'] === 'cuadrado'): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i>CUADRADO</span>
                                            <?php elseif ($c['estado_cierre'] === 'faltante'): ?>
                                                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="bi bi-exclamation-triangle me-1"></i>FALTANTE</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="bi bi-graph-up-arrow me-1"></i>SOBRANTE</span>
                                            <?php endif; ?>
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

    <!-- MODAL REALIZAR CIERRE DE CAJA -->
    <div class="modal fade" id="modalCierreCaja" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-cash-register text-warning me-2"></i>Realizar Cierre / Arqueo de Caja
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/CierreCajaController.php?action=realizar" method="POST">
                    <input type="hidden" name="monto_sistema" value="<?= $montoSistemaHoy ?>">

                    <div class="modal-body p-4">
                        
                        <!-- Desglose de Ventas (-) Gastos (=) Monto Sistema -->
                        <div class="card p-3 border-0 bg-light rounded-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Ventas Brutas Turno (+):</span>
                                <span class="fw-bold text-success">$<?= number_format($totalVentasTurno, 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Gastos Acumulados Turno (-):</span>
                                <span class="fw-bold text-danger">-$<?= number_format($totalGastosTurno, 2) ?></span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="fw-bold text-dark">MONTO NETO EN SISTEMA (=):</span>
                                <h4 class="fw-bold text-primary mb-0">$<?= number_format($montoSistemaHoy, 2) ?></h4>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">Hora Apertura *</label>
                                <input type="datetime-local" name="hora_apertura" class="form-control" value="<?= $horaAperturaHoy ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Hora Cierre *</label>
                                <input type="datetime-local" name="hora_cierre" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Monto Físico Contado en Caja ($) *</label>
                            <input type="number" step="0.01" name="monto_fisico" id="inputMontoFisico" class="form-control form-control-lg" placeholder="0.00" required>
                        </div>

                        <!-- Comparación y Diferencia Automática -->
                        <div class="p-3 rounded-3 bg-white border mb-3" id="divResumenCierre">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted fw-semibold">Diferencia Automática:</span>
                                <span class="fw-bold fs-6" id="lblDiferencia">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted fw-semibold">Estado Resultado:</span>
                                <span class="fw-bold badge bg-secondary" id="badgeEstadoCierre">PENDIENTE</span>
                            </div>
                        </div>

                        <!-- Alerta Dinámica Bootstrap 5 en Modal -->
                        <div id="alertBoxModalCierre" class="alert alert-info d-flex align-items-center border-0 shadow-sm rounded-3 py-2 px-3 mb-0" role="alert">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <span id="alertMsgModalCierre" class="small fw-semibold">Ingresa el monto contado en caja física para calcular el balance.</span>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-check-circle-fill me-1"></i> Confirmar Cierre de Caja
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const montoSistema = <?= $montoSistemaHoy ?>;
        const inputFisico = document.getElementById('inputMontoFisico');
        const lblDiferencia = document.getElementById('lblDiferencia');
        const badgeEstado = document.getElementById('badgeEstadoCierre');
        const alertBoxModal = document.getElementById('alertBoxModalCierre');
        const alertMsgModal = document.getElementById('alertMsgModalCierre');

        if (inputFisico) {
            inputFisico.addEventListener('input', function() {
                const fisico = parseFloat(this.value) || 0;
                const dif = fisico - montoSistema;
                
                lblDiferencia.textContent = '$' + dif.toFixed(2);

                if (Math.abs(dif) < 0.01) {
                    lblDiferencia.className = 'fw-bold text-success fs-6';
                    badgeEstado.className = 'fw-bold badge bg-success px-3 py-2';
                    badgeEstado.textContent = 'CUADRADO';

                    alertBoxModal.className = 'alert alert-success d-flex align-items-center border-0 shadow-sm rounded-3 py-2 px-3 mb-0';
                    alertMsgModal.innerHTML = '<i class="bi bi-check-circle-fill me-2 fs-5"></i> <strong>¡Excelente!</strong> El dinero en caja física coincide exactamente con el monto del sistema.';
                } else if (dif < 0) {
                    lblDiferencia.className = 'fw-bold text-danger fs-6';
                    badgeEstado.className = 'fw-bold badge bg-danger px-3 py-2';
                    badgeEstado.textContent = 'FALTANTE';

                    alertBoxModal.className = 'alert alert-danger d-flex align-items-center border-0 shadow-sm rounded-3 py-2 px-3 mb-0';
                    alertMsgModal.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> <strong>¡Alerta de Faltante!</strong> Hace falta <strong>$' + Math.abs(dif).toFixed(2) + '</strong> en caja respecto al sistema.';
                } else {
                    lblDiferencia.className = 'fw-bold text-warning fs-6';
                    badgeEstado.className = 'fw-bold badge bg-warning text-dark px-3 py-2';
                    badgeEstado.textContent = 'SOBRANTE';

                    alertBoxModal.className = 'alert alert-warning text-dark d-flex align-items-center border-0 shadow-sm rounded-3 py-2 px-3 mb-0';
                    alertMsgModal.innerHTML = '<i class="bi bi-exclamation-circle-fill me-2 fs-5"></i> <strong>Sobrante detectado:</strong> Hay <strong>$' + dif.toFixed(2) + '</strong> más en caja que lo registrado en el sistema.';
                }
            });
        }

        document.getElementById('inputBuscarCierre').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaCierres tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
