<?php
// views/usuarios/index.php - Gestor de Usuarios (Con Layout Sidebar)
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Usuario.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 1) {
    $_SESSION['error'] = "Solo las Administradoras tienen acceso al Gestor de Usuarios.";
    header('Location: ../dashboard/admin.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$rolUsuario = 'Administradora';

$usuarioModel = new Usuario($conn);
$usuarios = $usuarioModel->obtenerTodos();

$totalUsuarios = count($usuarios);
$totalAdmins = 0;
$totalVendedoras = 0;
foreach ($usuarios as $u) {
    if ($u['id_rol'] == 1) $totalAdmins++;
    if ($u['id_rol'] == 2) $totalVendedoras++;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | El Dorado</title>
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
                
                <!-- Encabezado con Botón de Agregar Modal -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold brand-font mb-1" style="color: #f3e5ab; letter-spacing: 1px;">
                            <i class="bi bi-person-gear text-warning me-2"></i>Gestor de Personal & Sommeliers
                        </h2>
                        <p class="text-muted mb-0">Gestión de cuentas, asignación de perfiles (Administración Sommelier / Vendedora) y permisos de acceso a Cava.</p>
                    </div>
                    <button type="button" class="btn btn-gold-action" data-bs-toggle="modal" data-bs-target="#modalAgregarUsuario">
                        <i class="bi bi-person-plus-fill me-1"></i> Registrar Usuario
                    </button>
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
                                <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 1px;">Total Cuentas</small>
                                <h3 class="fw-bold text-white mb-0 mt-1"><?= $totalUsuarios ?></h3>
                            </div>
                            <div class="kpi-icon text-warning" style="background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4);">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.3);">
                            <div>
                                <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 1px;">Administradoras</small>
                                <h3 class="fw-bold text-white mb-0 mt-1"><?= $totalAdmins ?></h3>
                            </div>
                            <div class="kpi-icon text-warning" style="background: rgba(212, 175, 55, 0.15); border: 1px solid rgba(212, 175, 55, 0.4);">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card" style="background: #121216; border: 1px solid rgba(16, 185, 129, 0.3);">
                            <div>
                                <small class="text-success fw-bold text-uppercase" style="letter-spacing: 1px;">Vendedoras POS</small>
                                <h3 class="fw-bold text-success mb-0 mt-1"><?= $totalVendedoras ?></h3>
                            </div>
                            <div class="kpi-icon text-success" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4);">
                                <i class="bi bi-shop"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla Completa de Usuarios -->
                <div class="card-table-container">
                    <div class="table-header-bar">
                        <h5 class="fw-bold text-dark mb-0 brand-font">Listado de Usuarios Registrados</h5>
                        <div class="d-flex align-items-center gap-2" style="max-width: 300px;">
                            <input type="text" id="inputBuscarUsuario" class="form-control form-control-sm" placeholder="Buscar usuario por nombre o correo...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle" id="tablaUsuarios">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre Completo</th>
                                    <th>Correo Electrónico</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($usuarios)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-person-x display-4 d-block mb-2 text-muted"></i>
                                            No hay usuarios registrados en el sistema.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($usuarios as $user): ?>
                                    <tr>
                                        <td class="fw-bold text-warning">#<?= $user['id_usuario'] ?></td>
                                        <td class="fw-bold text-dark fs-6"><?= htmlspecialchars($user['nombre_completo']) ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($user['correo']) ?></td>
                                        <td>
                                            <?php if ($user['id_rol'] == 1): ?>
                                                <span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill px-3 py-2">
                                                    <i class="bi bi-shield-fill-check me-1"></i><?= htmlspecialchars($user['nombre_rol']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($user['nombre_rol']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($user['estado'] === 'activo'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Activo
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-2">
                                                    <i class="bi bi-x-circle-fill me-1"></i>Inactivo
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" 
                                                    class="btn btn-outline-warning btn-sm rounded-circle p-2 me-1 btn-editar-user"
                                                    data-id="<?= $user['id_usuario'] ?>"
                                                    data-nombre="<?= htmlspecialchars($user['nombre_completo']) ?>"
                                                    data-correo="<?= htmlspecialchars($user['correo']) ?>"
                                                    data-rol="<?= $user['id_rol'] ?>"
                                                    data-estado="<?= $user['estado'] ?>"
                                                    title="Editar Usuario">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <?php if ($user['id_usuario'] != $_SESSION['usuario_id']): ?>
                                                <a href="../../controllers/UsuarioController.php?action=eliminar&id=<?= $user['id_usuario'] ?>" 
                                                   class="btn btn-outline-danger btn-sm rounded-circle p-2"
                                                   onclick="return confirm('¿Deseas eliminar este usuario?')"
                                                   title="Eliminar Usuario">
                                                    <i class="bi bi-trash-fill"></i>
                                                </a>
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

    <!-- MODAL AGREGAR USUARIO -->
    <div class="modal fade" id="modalAgregarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-person-plus-fill text-warning me-2"></i>Registrar Nuevo Usuario
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/UsuarioController.php?action=crear" method="POST">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" class="form-control" placeholder="Ej: María Gómez" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo Electrónico *</label>
                            <input type="email" name="correo" class="form-control" placeholder="maria@eldorado.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rol en el Sistema *</label>
                            <select name="id_rol" class="form-select" required>
                                <option value="2" selected>Vendedora</option>
                                <option value="1">Administradora</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contraseña Inicial *</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-save me-1"></i> Guardar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR USUARIO -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header modal-header-navy">
                    <h5 class="modal-title fw-bold brand-font">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Editar Usuario
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../controllers/UsuarioController.php?action=actualizar" method="POST">
                    <input type="hidden" name="id_usuario" id="edit_id_usuario">

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" name="nombre_completo" id="edit_nombre_completo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo Electrónico *</label>
                            <input type="email" name="correo" id="edit_correo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rol *</label>
                            <select name="id_rol" id="edit_id_rol" class="form-select" required>
                                <option value="2">Vendedora</option>
                                <option value="1">Administradora</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado *</label>
                            <select name="estado" id="edit_estado" class="form-select" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nueva Contraseña (Opcional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar">
                        </div>
                    </div>
                    <div class="modal-footer bg-light p-3">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-gold-action">
                            <i class="bi bi-arrow-repeat me-1"></i> Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const modalEditar = new bootstrap.Modal(document.getElementById('modalEditarUsuario'));

        document.querySelectorAll('.btn-editar-user').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit_id_usuario').value = this.dataset.id;
                document.getElementById('edit_nombre_completo').value = this.dataset.nombre;
                document.getElementById('edit_correo').value = this.dataset.correo;
                document.getElementById('edit_id_rol').value = this.dataset.rol;
                document.getElementById('edit_estado').value = this.dataset.estado;

                modalEditar.show();
            });
        });

        document.getElementById('inputBuscarUsuario').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaUsuarios tbody tr');
            filas.forEach(fila => {
                let texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(filtro) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
