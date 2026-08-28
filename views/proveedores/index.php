<?php
// views/proveedores/index.php - Módulo de Proveedores (Con Layout Sidebar)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Proveedor.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SESSION['usuario_rol'] != 1) {
    $_SESSION['error'] = "Acceso restringido: Las Vendedoras solo pueden consultar productos y registrar ventas.";
    header('Location: ../dashboard/admin.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$proveedorModel = new Proveedor($conn);
$proveedores = $proveedorModel->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedores | El Dorado Insumos</title>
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
                
                <!-- Encabezado con Botón de Modal -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold brand-font text-dark mb-1">
                            <i class="bi bi-truck text-warning me-2"></i>Proveedores y Distribuidores
                        </h2>
                        <p class="text-muted mb-0">Gestión de contactos, teléfonos y empresas proveedoras de insumos.</p>
                    </div>
                    <button type="button" class="btn btn-gold-action" data-bs-toggle="modal" data-bs-target="#modalAgregarProveedor">
                        <i class="bi bi-plus-lg me-1"></i> Agregar Nuevo Proveedor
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
                    <div class="col-md-6 col-lg-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Total Proveedores</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1"><?= count($proveedores) ?></h3>
                            </div>
                            <div class="kpi-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Red de Distribuidores</small>
                                <h3 class="fw-bold text-success mb-0 mt-1 fs-5">Activa</h3>
                            </div>
                            <div class="kpi-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-building-check"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla Completa de Proveedores -->
                <div class="card-table-container">
                    <div class="table-header-bar">
                        <h5 class="fw-bold text-dark mb-0 brand-font">Directorio de Proveedores</h5>
                        <div class="d-flex align-items-center gap-2" style="max-width: 300px;">
                            <input type="text" id="inputBuscarProv" class="form-control form-control-sm" placeholder="Buscar por empresa o contacto...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle" id="tablaProveedores">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Empresa Proveedora</th>
                                    <th>Contacto Principal</th>
                                    <th>Teléfono</th>
                                    <th>Dirección</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($proveedores)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-2 text-muted"></i>
                                            No hay proveedores registrados aún. ¡Haz clic en <strong>+ Agregar Nuevo Proveedor</strong> arriba!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($proveedores as $prov): ?>
                                    <tr>
                                        <td class="fw-bold text-warning">#<?= $prov['id_proveedor'] ?></td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($prov['nombre_empresa']) ?></div>
                                        </td>
                                        <td class="text-muted"><?= htmlspecialchars($prov['contacto'] ?: 'Sin contacto') ?></td>
                                        <td class="fw-bold text-success"><?= htmlspecialchars($prov['telefono'] ?: 'N/A') ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($prov['direccion'] ?: 'N/A') ?></td>
                                        <td class="text-end">
                                            <a href="../../controllers/ProveedorController.php?action=eliminar&id=<?= $prov['id_proveedor'] ?>" 
                                               class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                               onclick="return confirm('¿Deseas eliminar este proveedor?')"
                                               title="Eliminar Proveedor">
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

    <!-- MODAL AGREGAR PROVEEDOR -->
    <div class="modal fade" id="modalAgregarProveedor" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-building-add text-warning me-2"></i>Registrar Nuevo Proveedor
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/ProveedorController.php?action=crear" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="nombre_empresa" class="form-label fw-bold">Nombre de la Empresa *</label>
                            <input type="text" name="nombre_empresa" id="nombre_empresa" class="form-control" placeholder="Ej: AgroInsumos del Valle S.A.S." required>
                        </div>
                        <div class="mb-3">
                            <label for="contacto" class="form-label fw-bold">Persona de Contacto</label>
                            <input type="text" name="contacto" id="contacto" class="form-control" placeholder="Ej: Carlos Ramírez (Asesor)">
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label fw-bold">Teléfono de Contacto</label>
                            <input type="text" name="telefono" id="telefono" class="form-control" placeholder="Ej: 310 123 4567">
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label fw-bold">Dirección Física</label>
                            <input type="text" name="direccion" id="direccion" class="form-control" placeholder="Ej: Calle 10 # 5-20">
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-save me-1"></i> Guardar Proveedor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('inputBuscarProv').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaProveedores tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
