<?php
// views/reportes/index.php - Módulo de Reportes & Analítica de Ventas (El Dorado - Cuadros Blancos)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Reporte.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$reporteModel = new Reporte($conn);
$metricas = $reporteModel->obtenerMeticasGenerales();
$productosMasVendidos = $reporteModel->obtenerProductosMasVendidos(10);
$ventasMeses = $reporteModel->obtenerVentasUltimosMeses(6);

// Preparar arrays para el gráfico de Chart.js
$chartLabels = [];
$chartDataVentas = [];
$chartDataOrdenes = [];

foreach ($ventasMeses as $vm) {
    $chartLabels[] = $vm['mes_nombre'];
    $chartDataVentas[] = floatval($vm['total_mes']);
    $chartDataOrdenes[] = intval($vm['cantidad_ventas']);
}

// Calcular max unidades vendidas para la barra de porcentaje
$maxUnidades = 0;
foreach ($productosMasVendidos as $pmv) {
    if ($pmv['total_unidades'] > $maxUnidades) {
        $maxUnidades = $pmv['total_unidades'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | El Dorado Insumos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../public/css/style.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Cuadros Blancos Elegantes para Reportes */
        .report-card {
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .report-card:hover {
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.2);
        }
        .rank-badge {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            font-size: 1.1rem;
        }
        .rank-1 { background: linear-gradient(135deg, #ffe066 0%, #d4af37 100%); color: #030303ff; box-shadow: 0 0 10px rgba(245, 158, 11, 0.6); }
        .rank-2 { background: linear-gradient(135deg, #e2e8f0 0%, #94a3b8 100%); color: #000000ff; }
        .rank-3 { background: linear-gradient(135deg, #f97316 0%, #b45309 100%); color: #ffffff; }
        .rank-default { background: #f1f5f9; color: #b45309; border: 1px solid rgba(212, 175, 55, 0.4); }

        .gold-progress {
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .gold-progress-bar {
            background: linear-gradient(90deg, #f59e0b 0%, #d4af37 100%);
            border-radius: 10px;
        }
    </style>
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
            <main class="app-main-content px-4 py-3">
                
                <!-- Encabezado Principal de Reportes -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <span class="badge border px-3 py-2 rounded-pill mb-2 fw-bold" style="background: rgba(212, 175, 55, 0.15); color: #d4af37; border-color: rgba(212, 175, 55, 0.4) !important;">
                            <i class="bi bi-graph-up-arrow text-warning me-1"></i> Inteligencia de Negocio & Analítica
                        </span>
                        <h2 class="fw-bold brand-font mb-0" style="color: #f3e5ab; letter-spacing: 1px;">Módulo de Reportes</h2>
                        <p class="text-muted small mb-0">Estadísticas completas de productos top en ventas y rendimiento financiero de los últimos meses.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button onclick="window.print()" class="btn btn-outline-warning rounded-3 px-3 py-2 text-warning fw-bold small d-flex align-items-center gap-2" style="border-color: rgba(212, 175, 55, 0.4);">
                            <i class="bi bi-printer-fill"></i> Imprimir Reporte
                        </button>
                    </div>
                </div>

                <!-- Tarjetas de Métricas Rápidas (KPIs Blancos) -->
                <div class="row g-4 mb-4">
                    <!-- KPI 1: Total Recaudado -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="report-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-secondary small text-uppercase fw-bold">Recaudación Total</span>
                                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.15); font-size: 1.3rem;">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold brand-font mb-1" style="font-size: 1.6rem; color: #b45309;">
                                $<?= number_format($metricas['total_historico'], 2, ',', '.') ?>
                            </h3>
                            <span class="small text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i>Ventas confirmadas</span>
                        </div>
                    </div>

                    <!-- KPI 2: Unidades Vendidas -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="report-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-secondary small text-uppercase fw-bold">Unidades Vendidas</span>
                                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.15); font-size: 1.3rem;">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold brand-font text-dark mb-1" style="font-size: 1.6rem;">
                                <?= number_format($metricas['unidades_totales'], 0, ',', '.') ?> <span class="fs-6 text-muted">ud</span>
                            </h3>
                            <span class="small text-muted"><i class="bi bi-bag-check-fill text-warning me-1"></i>En todas las transacciones</span>
                        </div>
                    </div>

                    <!-- KPI 3: Producto Estrella -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="report-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-secondary small text-uppercase fw-bold">Producto Estrella #1</span>
                                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.15); font-size: 1.3rem;">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold brand-font text-truncate mb-1" style="font-size: 1.25rem; color: #b45309;" title="<?= htmlspecialchars($metricas['producto_estrella']) ?>">
                                <?= htmlspecialchars($metricas['producto_estrella']) ?>
                            </h3>
                            <span class="small text-muted"><i class="bi bi-star-fill text-warning me-1"></i>Más demandado</span>
                        </div>
                    </div>

                    <!-- KPI 4: Total de Transacciones -->
                    <div class="col-sm-6 col-xl-3">
                        <div class="report-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-secondary small text-uppercase fw-bold">Órdenes / Recibos</span>
                                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.15); font-size: 1.3rem;">
                                    <i class="bi bi-receipt-cutoff"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold brand-font text-dark mb-1" style="font-size: 1.6rem;">
                                <?= number_format($metricas['total_ordenes'], 0, ',', '.') ?>
                            </h3>
                            <span class="small text-muted"><i class="bi bi-clock-history text-info me-1"></i>Ventas procesadas</span>
                        </div>
                    </div>
                </div>

                <!-- Secciones Principales: Productos Más Vendidos & Diagrama de Barras en Cuadros Blancos -->
                <div class="row g-4">
                    
                    <!-- CUADRO 1: Productos Más Vendidos (Cuadro Blanco) -->
                    <div class="col-lg-6">
                        <div class="report-card p-4 h-100 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-fire text-warning fs-4"></i>
                                    <div>
                                        <h5 class="fw-bold brand-font text-dark mb-0">Productos Más Vendidos</h5>
                                        <span class="text-secondary small">Top licores y bebidas con mayor salida en barra</span>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1">Top 10</span>
                            </div>

                            <?php if (empty($productosMasVendidos)): ?>
                                <div class="text-center py-5 my-auto text-muted">
                                    <i class="bi bi-cup-straw display-4 opacity-50 d-block mb-3 text-warning"></i>
                                    <h6 class="fw-bold text-dark">No hay datos de ventas registrados</h6>
                                    <p class="small mb-0 text-secondary">Realiza ventas en el módulo POS Bar para visualizar el ranking de productos.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive flex-grow-1">
                                    <table class="table table-hover align-middle mb-0" style="background: transparent;">
                                        <thead>
                                            <tr class="text-secondary small text-uppercase" style="border-bottom: 2px solid #e2e8f0;">
                                                <th style="width: 50px;">Pos</th>
                                                <th>Producto / Categoría</th>
                                                <th class="text-center">Unidades</th>
                                                <th class="text-end">Total Recaudado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $index = 1;
                                            foreach ($productosMasVendidos as $prod): 
                                                $rankClass = 'rank-default';
                                                $rankIcon = $index;
                                                if ($index === 1) { $rankClass = 'rank-1'; $rankIcon = '🥇'; }
                                                elseif ($index === 2) { $rankClass = 'rank-2'; $rankIcon = '🥈'; }
                                                elseif ($index === 3) { $rankClass = 'rank-3'; $rankIcon = '🥉'; }

                                                $pct = ($maxUnidades > 0) ? round(($prod['total_unidades'] / $maxUnidades) * 100) : 0;
                                            ?>
                                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                                    <td>
                                                        <span class="rank-badge <?= $rankClass ?>">
                                                            <?= $rankIcon ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($prod['nombre']) ?></div>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="badge bg-light text-dark border small font-monospace"><?= htmlspecialchars($prod['codigo']) ?></span>
                                                            <span class="badge rounded-pill" style="background: rgba(212, 175, 55, 0.15); color: #b45309; border: 1px solid rgba(212, 175, 55, 0.4); font-size: 0.7rem;">
                                                                <?= htmlspecialchars($prod['nombre_categoria'] ?? 'Licores') ?>
                                                            </span>
                                                        </div>
                                                        <!-- Barra de Proporción -->
                                                        <div class="gold-progress mt-2" style="width: 140px;">
                                                            <div class="gold-progress-bar" style="width: <?= $pct ?>%; height: 100%;"></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 fs-6 rounded-3">
                                                            <?= number_format($prod['total_unidades'], 0, ',', '.') ?> ud
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="fw-bold text-dark fs-6">
                                                            $<?= number_format($prod['total_recaudado'], 2, ',', '.') ?>
                                                        </div>
                                                        <small class="text-muted" style="font-size: 0.75rem;">
                                                            P.U: $<?= number_format($prod['precio_venta'], 2, ',', '.') ?>
                                                        </small>
                                                    </td>
                                                </tr>
                                            <?php 
                                                $index++;
                                            endforeach; 
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- CUADRO 2 (Cuadro Aparte Blanco): Diagrama de Barras de Ventas de los Últimos Meses -->
                    <div class="col-lg-6">
                        <div class="report-card p-4 h-100 d-flex flex-column" style="border: 2px solid rgba(212, 175, 55, 0.5) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-bar-chart-fill text-warning fs-4"></i>
                                    <div>
                                        <h5 class="fw-bold brand-font text-dark mb-0">Ventas de los Últimos Meses</h5>
                                        <span class="text-secondary small">Evolución mensual de ingresos acumulados ($ COP)</span>
                                    </div>
                                </div>
                                <span class="badge border px-3 py-1 rounded-pill text-warning" style="background: rgba(212, 175, 55, 0.15); border-color: rgba(212, 175, 55, 0.4) !important; color: #b45309 !important;">
                                    <i class="bi bi-calendar3 me-1"></i> Mensual
                                </span>
                            </div>

                            <div class="flex-grow-1 position-relative d-flex align-items-center justify-content-center" style="min-height: 350px;">
                                <?php if (empty($ventasMeses)): ?>
                                    <div class="text-center py-5 text-muted">
                                        <i class="bi bi-bar-chart-line display-4 opacity-50 d-block mb-3 text-warning"></i>
                                        <h6 class="fw-bold text-dark">Sin historial de ventas mensuales</h6>
                                        <p class="small mb-0 text-secondary">Los datos del diagrama de barras se generarán automáticamente a medida que registres ventas.</p>
                                    </div>
                                <?php else: ?>
                                    <canvas id="chartVentasMensuales" style="max-height: 400px; width: 100%;"></canvas>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Component Inside Body -->
                <?php include_once __DIR__ . '/../layouts/footer.php'; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script de Inicialización de Chart.js -->
    <?php if (!empty($ventasMeses)): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('chartVentasMensuales').getContext('2d');

            // Gradiente Dorado para las Barras en Cuadro Blanco
            const gradientGold = ctx.createLinearGradient(0, 0, 0, 400);
            gradientGold.addColorStop(0, 'rgba(245, 158, 11, 0.9)'); 
            gradientGold.addColorStop(1, 'rgba(217, 119, 6, 0.4)'); 

            const borderGold = '#d97706';

            const labels = <?= json_encode($chartLabels) ?>;
            const dataVentas = <?= json_encode($chartDataVentas) ?>;
            const dataOrdenes = <?= json_encode($chartDataOrdenes) ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventas Totales ($ COP)',
                        data: dataVentas,
                        backgroundColor: gradientGold,
                        borderColor: borderGold,
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.55,
                        categoryPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1500,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: '#0f172a',
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    weight: 'bold',
                                    size: 13
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#f3e5ab',
                            bodyColor: '#ffffff',
                            borderColor: '#d4af37',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let value = context.raw || 0;
                                    let ordenes = dataOrdenes[context.dataIndex] || 0;
                                    let formattedValue = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }).format(value);
                                    return [
                                        ` Total Ingresos: ${formattedValue}`,
                                        ` Órdenes Totales: ${ordenes} transacciones`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(15, 23, 42, 0.06)',
                                borderColor: '#cbd5e1'
                            },
                            ticks: {
                                color: '#334155',
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    weight: '600',
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(15, 23, 42, 0.06)',
                                borderColor: '#cbd5e1'
                            },
                            ticks: {
                                color: '#334155',
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    weight: '600',
                                    size: 11
                                },
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return '$' + (value / 1000000).toFixed(1) + 'M';
                                    } else if (value >= 1000) {
                                        return '$' + (value / 1000).toFixed(0) + 'k';
                                    }
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
