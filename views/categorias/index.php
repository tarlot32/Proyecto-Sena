<?php
// views/categorias/index.php - Módulo de Categorías (Con Layout Sidebar)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/categorias.php';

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
$categoriaModel = new Categoria($conn);
$categorias = $categoriaModel->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías | El Dorado Insumos</title>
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
                            <i class="bi bi-tags-fill text-warning me-2"></i>Categorías de Insumos
                        </h2>
                        <p class="text-muted mb-0">Gestión y clasificación de productos e insumos de la tienda.</p>
                    </div>
                    <button type="button" class="btn btn-gold-action" data-bs-toggle="modal" data-bs-target="#modalAgregarCategoria">
                        <i class="bi bi-plus-lg me-1"></i> Agregar Nueva Categoría
                    </button>
                </div>

                <!-- Alertas -->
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
                                <small class="text-muted fw-bold text-uppercase">Total Categorías</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1"><?= count($categorias) ?></h3>
                            </div>
                            <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-tags-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="kpi-card">
                            <div>
                                <small class="text-muted fw-bold text-uppercase">Estado del Módulo</small>
                                <h3 class="fw-bold text-success mb-0 mt-1 fs-5">Activo & Operativo</h3>
                            </div>
                            <div class="kpi-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla Completa de Categorías -->
                <div class="card-table-container">
                    <div class="table-header-bar">
                        <h5 class="fw-bold text-dark mb-0 brand-font">Listado de Categorías</h5>
                        <div class="d-flex align-items-center gap-2" style="max-width: 300px;">
                            <input type="text" id="inputBuscarCat" class="form-control form-control-sm" placeholder="Buscar categoría...">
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
                                            <i class="bi bi-inbox display-4 d-block mb-2 text-muted"></i>
                                            No hay categorías registradas aún. ¡Haz clic en <strong>+ Agregar Nueva Categoría</strong> arriba!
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

            </main>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('inputBuscarCat').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaCategorias tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
