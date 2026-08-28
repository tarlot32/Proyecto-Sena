<?php
// views/productos/index.php - Módulo Fusionado de Productos y Categorías (Con Layout Sidebar)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Producto.php';
require_once __DIR__ . '/../../models/categorias.php';
require_once __DIR__ . '/../../models/Proveedor.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = ($_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$productoModel = new Producto($conn);
$categoriaModel = new Categoria($conn);
$proveedorModel = new Proveedor($conn);

$productos = $productoModel->obtenerTodos();
$categorias = $categoriaModel->obtenerTodas();
$proveedores = $proveedorModel->obtenerTodos();

$totalProductos = count($productos);
$totalCategorias = count($categorias);
$stockBajoCount = 0;
foreach ($productos as $p) {
    if ($p['stock_actual'] <= $p['stock_minimo']) {
        $stockBajoCount++;
    }
}

// Determinar pestaña activa si se recibe por parámetro URL
$tabActiva = $_GET['tab'] ?? 'productos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos y Categorías | El Dorado</title>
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
                        <h2 class="fw-bold brand-font mb-1" style="color: #f3e5ab; letter-spacing: 1px;">
                            <i class="bi bi-cup-straw text-warning me-2"></i>Gestión de Licores, Productos & Cava
                        </h2>
                        <p class="text-muted mb-0">
                            <?= $esAdmin ? 'Administración unificada del catálogo de licores finos, destilados, maltas, bodegas y control de stock en reserva.' : 'Consulta de disponibilidad de botellas e inventario en cava.' ?>
                        </p>
                    </div>
                </div>

                <!-- Alertas de Sesión -->
                <?php if (isset($_SESSION['mensaje'])): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981 !important;" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?= $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 shadow" style="background: rgba(220, 38, 38, 0.2); color: #ef4444; border: 1px solid #ef4444 !important;" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Tarjetas KPI -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="kpi-card" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.3);">
                            <div>
                                <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 1px;">Total de Productos / Botellas</small>
                                <h3 class="fw-bold text-white mb-0 mt-1"><?= $totalProductos ?></h3>
                            </div>
                            <div class="kpi-icon text-warning" style="background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4);">
                                <i class="bi bi-cup-hot-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card" style="background: #121216; border: 1px solid rgba(239, 68, 68, 0.3);">
                            <div>
                                <small class="text-danger fw-bold text-uppercase" style="letter-spacing: 1px;">Alertas Reserva Baja</small>
                                <h3 class="fw-bold text-danger mb-0 mt-1"><?= $stockBajoCount ?></h3>
                            </div>
                            <div class="kpi-icon text-danger" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4);">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card" style="background: #121216; border: 1px solid rgba(16, 185, 129, 0.3);">
                            <div>
                                <small class="text-success fw-bold text-uppercase" style="letter-spacing: 1px;">Categorías de Licores</small>
                                <h3 class="fw-bold text-success mb-0 mt-1"><?= $totalCategorias ?></h3>
                            </div>
                            <div class="kpi-icon text-success" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4);">
                                <i class="bi bi-tags-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PESTAÑAS NAVEGACIÓN DE SECCIONES (FUSIÓN PRODUCTOS + CATEGORÍAS) -->
                <ul class="nav nav-pills mb-4 gap-2 p-2 rounded-3 shadow border" id="pills-tab" role="tablist" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= ($tabActiva === 'productos') ? 'active' : '' ?> fw-bold px-4 py-2" id="pills-productos-tab" data-bs-toggle="pill" data-bs-target="#pills-productos" type="button" role="tab" style="letter-spacing: 0.5px;">
                            <i class="bi bi-cup-straw me-2"></i>Catálogo de Cava (<?= $totalProductos ?>)
                        </button>
                    </li>
                    <?php if ($esAdmin): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= ($tabActiva === 'categorias') ? 'active' : '' ?> fw-bold px-4 py-2" id="pills-categorias-tab" data-bs-toggle="pill" data-bs-target="#pills-categorias" type="button" role="tab" style="letter-spacing: 0.5px;">
                            <i class="bi bi-tags-fill me-2"></i>Categorías & Tipos (<?= $totalCategorias ?>)
                        </button>
                    </li>
                    <?php endif; ?>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    
                    <!-- TAB 1: PRODUCTOS E INSUMOS -->
                    <div class="tab-pane fade <?= ($tabActiva === 'productos') ? 'show active' : '' ?>" id="pills-productos" role="tabpanel">
                        <div class="card-table-container">
                            <div class="table-header-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <h5 class="fw-bold text-dark mb-0 brand-font">Inventario de Productos</h5>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="text" id="inputBuscarProd" class="form-control form-control-sm" placeholder="Buscar por código o nombre..." style="width: 250px;">
                                    <?php if ($esAdmin): ?>
                                        <button type="button" class="btn btn-gold-action btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregarProducto">
                                            <i class="bi bi-plus-lg me-1"></i> Nuevo Producto
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-modern align-middle" id="tablaProductos">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Producto / Insumo</th>
                                            <th>Categoría</th>
                                            <th>Proveedor</th>
                                            <th>P. Venta</th>
                                            <th>Stock / Mínimo</th>
                                            <th>Estado</th>
                                            <?php if ($esAdmin): ?>
                                                <th class="text-end">Acciones</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($productos)): ?>
                                            <tr>
                                                <td colspan="<?= $esAdmin ? 8 : 7 ?>" class="text-center py-5 text-muted">
                                                    <i class="bi bi-inbox display-4 d-block mb-2 text-muted"></i>
                                                    No hay productos registrados en el sistema.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($productos as $prod): ?>
                                            <tr>
                                                <td class="fw-bold text-warning">#<?= htmlspecialchars($prod['codigo']) ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($prod['nombre']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($prod['descripcion'] ?: 'Sin descripción') ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-2">
                                                        <?= htmlspecialchars($prod['nombre_categoria']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-muted">
                                                    <?= htmlspecialchars($prod['nombre_empresa'] ?: 'Sin asignar') ?>
                                                </td>
                                                <td class="fw-bold text-success fs-6">
                                                    $<?= number_format($prod['precio_venta'], 2) ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold fs-6"><?= $prod['stock_actual'] ?> unidades</div>
                                                    <small class="text-muted">Límite Mín: <?= $prod['stock_minimo'] ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($prod['stock_actual'] <= $prod['stock_minimo']): ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2">
                                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Stock Bajo
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                                            <i class="bi bi-check-circle-fill me-1"></i>Disponible
                                                        </span>
                                                    <?php endif; ?>
                                                </td>

                                                <?php if ($esAdmin): ?>
                                                <td class="text-end">
                                                    <button type="button" 
                                                            class="btn btn-outline-warning btn-sm rounded-circle p-2 me-1 btn-editar-prod"
                                                            data-id="<?= $prod['id_producto'] ?>"
                                                            data-codigo="<?= htmlspecialchars($prod['codigo']) ?>"
                                                            data-nombre="<?= htmlspecialchars($prod['nombre']) ?>"
                                                            data-descripcion="<?= htmlspecialchars($prod['descripcion']) ?>"
                                                            data-categoria="<?= $prod['id_categoria'] ?>"
                                                            data-proveedor="<?= $prod['id_proveedor'] ?>"
                                                            data-precioventa="<?= $prod['precio_venta'] ?>"
                                                            data-stockactual="<?= $prod['stock_actual'] ?>"
                                                            data-stockminimo="<?= $prod['stock_minimo'] ?>"
                                                            title="Editar Producto">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    <a href="../../controllers/ProductoController.php?action=eliminar&id=<?= $prod['id_producto'] ?>" 
                                                       class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                                       onclick="return confirm('¿Deseas eliminar este producto?')"
                                                       title="Eliminar Producto">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </td>
                                                <?php endif; ?>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <?php if ($esAdmin): ?>
                    <!-- TAB 2: GESTIÓN DE CATEGORÍAS (FUSIONADO) -->
                    <div class="tab-pane fade <?= ($tabActiva === 'categorias') ? 'show active' : '' ?>" id="pills-categorias" role="tabpanel">
                        <div class="card-table-container">
                            <div class="table-header-bar d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <h5 class="fw-bold text-dark mb-0 brand-font">Clasificación de Categorías</h5>
                                <div class="d-flex align-items-center gap-3">
                                    <input type="text" id="inputBuscarCat" class="form-control form-control-sm" placeholder="Buscar categoría..." style="width: 250px;">
                                    <button type="button" class="btn btn-gold-action btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregarCategoria">
                                        <i class="bi bi-plus-lg me-1"></i> Nueva Categoría
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-modern align-middle" id="tablaCategorias">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre de la Categoría</th>
                                            <th>Descripción</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($categorias)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
                                                    <i class="bi bi-tags display-4 d-block mb-2 text-muted"></i>
                                                    No hay categorías registradas.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($categorias as $cat): ?>
                                            <tr>
                                                <td class="fw-bold text-warning">#<?= $cat['id_categoria'] ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($cat['nombre_categoria']) ?></div>
                                                </td>
                                                <td class="text-muted"><?= htmlspecialchars($cat['descripcion'] ?: 'Sin descripción') ?></td>
                                                <td class="text-end">
                                                    <a href="../../controllers/CategoriaController.php?action=eliminar&id=<?= $cat['id_categoria'] ?>" 
                                                       class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                                       onclick="return confirm('¿Deseas eliminar esta categoría?')"
                                                       title="Eliminar Categoría">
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
                    </div>
                    <?php endif; ?>

                </div>

                <!-- Footer Component Inside Body -->
                <?php include_once __DIR__ . '/../layouts/footer.php'; ?>
            </main>
        </div>
    </div>

    <?php if ($esAdmin): ?>
    <!-- MODAL AGREGAR PRODUCTO -->
    <div class="modal fade" id="modalAgregarProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-box-seam text-warning me-2"></i>Registrar Nuevo Producto / Insumo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/ProductoController.php?action=crear" method="POST">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Código Único *</label>
                                <input type="text" name="codigo" class="form-control" placeholder="Ej: INS-001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre del Insumo *</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Abono Orgánico 50Kg" required>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label class="form-label fw-bold mb-0">Categoría *</label>
                                    <button type="button" class="btn btn-link btn-sm text-warning p-0 text-decoration-none fw-bold" data-bs-toggle="modal" data-bs-target="#modalAgregarCategoria">
                                        + Nueva Categoría
                                    </button>
                                </div>
                                <select name="id_categoria" class="form-select" required>
                                    <option value="">-- Seleccionar Categoría --</option>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Proveedor Principal</label>
                                <select name="id_proveedor" class="form-select">
                                    <option value="">-- Opcional --</option>
                                    <?php foreach ($proveedores as $prov): ?>
                                        <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre_empresa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Precio Venta ($) *</label>
                                <input type="number" step="0.01" name="precio_venta" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stock Inicial</label>
                                <input type="number" name="stock_actual" class="form-control" value="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stock Mínimo (Alerta RF10)</label>
                                <input type="number" name="stock_minimo" class="form-control" value="5" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="2" placeholder="Detalles u observaciones del producto..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-save me-1"></i> Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR PRODUCTO -->
    <div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Editar Producto / Insumo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/ProductoController.php?action=actualizar" method="POST">
                    <input type="hidden" name="id_producto" id="edit_id_producto">

                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Código Único *</label>
                                <input type="text" name="codigo" id="edit_codigo" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nombre del Insumo *</label>
                                <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Categoría *</label>
                                <select name="id_categoria" id="edit_id_categoria" class="form-select" required>
                                    <option value="">-- Seleccionar Categoría --</option>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre_categoria']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Proveedor Principal</label>
                                <select name="id_proveedor" id="edit_id_proveedor" class="form-select">
                                    <option value="">-- Opcional --</option>
                                    <?php foreach ($proveedores as $prov): ?>
                                        <option value="<?= $prov['id_proveedor'] ?>"><?= htmlspecialchars($prov['nombre_empresa']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Precio Venta ($) *</label>
                                <input type="number" step="0.01" name="precio_venta" id="edit_precio_venta" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stock Actual</label>
                                <input type="number" name="stock_actual" id="edit_stock_actual" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stock Mínimo (Alerta RF10)</label>
                                <input type="number" name="stock_minimo" id="edit_stock_minimo" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Descripción</label>
                                <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-arrow-repeat me-1"></i> Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL AGREGAR CATEGORÍA -->
    <div class="modal fade" id="modalAgregarCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-tags text-warning me-2"></i>Registrar Nueva Categoría
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/CategoriaController.php?action=crear" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="nombre_categoria" class="form-label fw-bold">Nombre de la Categoría *</label>
                            <input type="text" name="nombre_categoria" id="nombre_categoria" class="form-control" placeholder="Ej: Fertilizantes, Herramientas, Semillas" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label fw-bold">Descripción (Opcional)</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="3" placeholder="Detalles de los productos incluidos en esta categoría..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-save me-1"></i> Guardar Categoría
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($esAdmin): ?>
        const modalEditar = new bootstrap.Modal(document.getElementById('modalEditarProducto'));
        document.querySelectorAll('.btn-editar-prod').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit_id_producto').value = this.dataset.id;
                document.getElementById('edit_codigo').value = this.dataset.codigo;
                document.getElementById('edit_nombre').value = this.dataset.nombre;
                document.getElementById('edit_descripcion').value = this.dataset.descripcion;
                document.getElementById('edit_id_categoria').value = this.dataset.categoria;
                document.getElementById('edit_id_proveedor').value = this.dataset.proveedor || '';
                document.getElementById('edit_precio_venta').value = this.dataset.precioventa;
                document.getElementById('edit_stock_actual').value = this.dataset.stockactual;
                document.getElementById('edit_stock_minimo').value = this.dataset.stockminimo;
                modalEditar.show();
            });
        });

        // Búsqueda en vivo de categorías
        const inputBuscarCat = document.getElementById('inputBuscarCat');
        if (inputBuscarCat) {
            inputBuscarCat.addEventListener('keyup', function() {
                let filtro = this.value.toLowerCase();
                let filas = document.querySelectorAll('#tablaCategorias tbody tr');
                filas.forEach(fila => {
                    let texto = fila.textContent.toLowerCase();
                    fila.style.display = texto.includes(filtro) ? '' : 'none';
                });
            });
        }
        <?php endif; ?>

        // Búsqueda en vivo de productos
        document.getElementById('inputBuscarProd').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaProductos tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
