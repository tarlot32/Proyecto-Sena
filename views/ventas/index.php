<?php
// views/ventas/index.php - Terminal POS con Doble Búsqueda por Código y Nombre de Producto
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Venta.php';
require_once __DIR__ . '/../../models/Producto.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$nombreUsuario = $_SESSION['usuario_nombre'] ?? 'Usuario';
$esAdmin = ($_SESSION['usuario_rol'] == 1);
$rolUsuario = $esAdmin ? 'Administradora' : 'Vendedora';

$ventaModel = new Venta($conn);
$productoModel = new Producto($conn);

$productos = $productoModel->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminal POS | El Dorado Insumos</title>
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
                            <i class="bi bi-cart-check-fill text-warning me-2"></i>Terminal POS - Registrar Venta Rápida
                        </h2>
                        <p class="text-muted mb-0">Selección de insumos con doble filtro (Código / Nombre), cálculo en caja y comprobantes.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="../historial_ventas/index.php" class="btn btn-outline-dark rounded-3 font-semibold">
                            <i class="bi bi-receipt-cutoff me-1"></i> Historial Ventas
                        </a>
                        <a href="../cierre_caja/index.php" class="btn btn-gold-action">
                            <i class="bi bi-calculator-fill me-1"></i> Cierre de Caja
                        </a>
                    </div>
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

                <!-- TERMINAL POS INTERACTIVA CON DOBLE BÚSQUEDA -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="modal-header-navy p-3 px-4">
                        <h5 class="fw-bold text-white mb-0 brand-font">
                            <i class="bi bi-shop text-warning me-2"></i>Caja Registradora POS
                        </h5>
                    </div>
                    <form action="../../controllers/VentaController.php?action=registrar" method="POST" enctype="multipart/form-data" id="formVentaDirecto">
                        <input type="hidden" name="productos_json" id="productos_json">
                        
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <!-- Selección de Insumos (Izquierda) -->
                                <div class="col-lg-5">
                                    <div class="card p-3 border-0 bg-light rounded-3 mb-3">
                                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-search me-2"></i>Selección de Insumo</h6>
                                        
                                        <!-- DOBLE BARRA DE BÚSQUEDA -->
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label fw-bold small text-muted">1. Buscar por Código</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="bi bi-barcode text-warning"></i></span>
                                                    <input type="text" id="inputBuscarCodigo" class="form-control" placeholder="Ej: INS-001">
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fw-bold small text-muted">2. Buscar por Nombre</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white"><i class="bi bi-search text-warning"></i></span>
                                                    <input type="text" id="inputBuscarNombre" class="form-control" placeholder="Ej: Abono">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Producto Seleccionado *</label>
                                            <select id="selectProducto" class="form-select form-select-lg">
                                                <option value="">-- Selecciona un producto --</option>
                                                <?php foreach ($productos as $p): ?>
                                                    <option value="<?= $p['id_producto'] ?>" 
                                                            data-codigo="<?= htmlspecialchars($p['codigo']) ?>"
                                                            data-nombre="<?= htmlspecialchars($p['nombre']) ?>" 
                                                            data-precio="<?= $p['precio_venta'] ?>" 
                                                            data-stock="<?= $p['stock_actual'] ?>">
                                                        [<?= htmlspecialchars($p['codigo']) ?>] <?= htmlspecialchars($p['nombre']) ?> - $<?= number_format($p['precio_venta'], 2) ?> (Stock: <?= $p['stock_actual'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label fw-semibold">Cantidad *</label>
                                                <input type="number" id="inputCantidad" class="form-control form-control-lg" value="1" min="1">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label fw-semibold">Precio Unitario ($)</label>
                                                <input type="text" id="inputPrecio" class="form-control form-control-lg" readonly placeholder="0.00">
                                            </div>
                                        </div>

                                        <button type="button" class="btn btn-warning w-100 py-2 fw-bold text-dark" id="btnAgregarCarrito">
                                            <i class="bi bi-cart-plus me-1"></i> Añadir a la Venta
                                        </button>
                                    </div>

                                    <!-- Método de Pago -->
                                    <div class="card p-3 border-0 bg-light rounded-3">
                                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-credit-card me-2"></i>Método de Pago</h6>
                                        <div class="mb-3">
                                            <select name="metodo_pago" id="selectMetodoPago" class="form-select form-select-lg" required>
                                                <option value="efectivo">Efectivo</option>
                                                <option value="nequi">Nequi (Transferencia)</option>
                                                <option value="otro">Otro</option>
                                            </select>
                                        </div>

                                        <div class="mb-2 d-none" id="divEvidenciaNequi">
                                            <label class="form-label fw-semibold text-primary"><i class="bi bi-image me-1"></i>Evidencia de Pago Nequi (Imagen)</label>
                                            <input type="file" name="evidencia_nequi" class="form-control" accept="image/*">
                                            <small class="text-muted fs-7">Adjunta captura del comprobante Nequi (HU-0013).</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Resumen Carrito de Compras (Derecha) -->
                                <div class="col-lg-7">
                                    <div class="card p-3 border-0 bg-white shadow-sm rounded-3 h-100 d-flex flex-column">
                                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-list-check me-2"></i>Detalle del Recibo de Venta</h6>
                                        
                                        <div class="table-responsive flex-grow-1 mb-3">
                                            <table class="table table-bordered align-middle" id="tablaCarrito">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Producto</th>
                                                        <th>Cant.</th>
                                                        <th>P. Unitario</th>
                                                        <th>Subtotal</th>
                                                        <th class="text-center">Quitar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr id="trVacio">
                                                        <td colspan="5" class="text-center py-5 text-muted">
                                                            <i class="bi bi-cart3 display-4 d-block mb-2 text-muted"></i>
                                                            No hay insumos añadidos aún. Utiliza las barras de búsqueda para añadir productos.
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="border-top pt-3 d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="text-muted fw-bold uppercase">TOTAL DE LA VENTA:</span>
                                                <h2 class="fw-bold text-success mb-0" id="textTotalVenta">$0.00</h2>
                                            </div>
                                            <button type="submit" class="btn btn-gold-action btn-lg px-4" id="btnCompletarVenta" disabled>
                                                <i class="bi bi-check-circle-fill me-1"></i> Confirmar Venta
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Footer Component Inside Body -->
                <?php include_once __DIR__ . '/../layouts/footer.php'; ?>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS y Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const selectProducto = document.getElementById('selectProducto');
        const inputBuscarCodigo = document.getElementById('inputBuscarCodigo');
        const inputBuscarNombre = document.getElementById('inputBuscarNombre');
        const inputCantidad = document.getElementById('inputCantidad');
        const inputPrecio = document.getElementById('inputPrecio');

        // BÚSQUEDA POR CÓDIGO DE PRODUCTO
        inputBuscarCodigo.addEventListener('input', function() {
            let filtroCodigo = this.value.trim().toLowerCase();
            inputBuscarNombre.value = ''; // Limpiar la otra barra de búsqueda
            filtrarYSeleccionar('codigo', filtroCodigo);
        });

        // BÚSQUEDA POR NOMBRE DE PRODUCTO
        inputBuscarNombre.addEventListener('input', function() {
            let filtroNombre = this.value.trim().toLowerCase();
            inputBuscarCodigo.value = ''; // Limpiar la otra barra de búsqueda
            filtrarYSeleccionar('nombre', filtroNombre);
        });

        function filtrarYSeleccionar(tipo, termino) {
            const options = selectProducto.options;
            let primeraCoincidencia = null;

            for (let i = 0; i < options.length; i++) {
                const opt = options[i];
                if (!opt.value) continue;

                let match = false;
                if (tipo === 'codigo') {
                    const codigo = (opt.dataset.codigo || '').toLowerCase();
                    match = codigo.includes(termino);
                } else if (tipo === 'nombre') {
                    const nombre = (opt.dataset.nombre || '').toLowerCase();
                    match = nombre.includes(termino);
                }

                if (termino === '' || match) {
                    opt.style.display = '';
                    if (match && !primeraCoincidencia) {
                        primeraCoincidencia = opt;
                    }
                } else {
                    opt.style.display = 'none';
                }
            }

            // Seleccionar automáticamente si hay coincidencia única o directa
            if (termino !== '' && primeraCoincidencia) {
                selectProducto.value = primeraCoincidencia.value;
                inputPrecio.value = parseFloat(primeraCoincidencia.dataset.precio).toFixed(2);
            } else if (termino === '') {
                selectProducto.value = '';
                inputPrecio.value = '';
            }
        }

        // Cambio manual en el select
        selectProducto.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                inputPrecio.value = parseFloat(selectedOption.dataset.precio).toFixed(2);
            } else {
                inputPrecio.value = '';
            }
        });

        // Lógica Carrito POS
        let carrito = [];
        const btnAgregar = document.getElementById('btnAgregarCarrito');
        const tablaCarrito = document.getElementById('tablaCarrito').querySelector('tbody');
        const textTotal = document.getElementById('textTotalVenta');
        const btnCompletar = document.getElementById('btnCompletarVenta');
        const productosJsonInput = document.getElementById('productos_json');
        const selectMetodoPago = document.getElementById('selectMetodoPago');
        const divEvidenciaNequi = document.getElementById('divEvidenciaNequi');

        selectMetodoPago.addEventListener('change', function() {
            if (this.value === 'nequi') {
                divEvidenciaNequi.classList.remove('d-none');
            } else {
                divEvidenciaNequi.classList.add('d-none');
            }
        });

        btnAgregar.addEventListener('click', function() {
            const id = selectProducto.value;
            const option = selectProducto.options[selectProducto.selectedIndex];

            if (!id) {
                alert('Por favor selecciona un producto.');
                return;
            }

            const nombre = option.dataset.nombre;
            const precio = parseFloat(option.dataset.precio);
            const stockMax = parseInt(option.dataset.stock);
            const cantidad = parseInt(inputCantidad.value);

            if (isNaN(cantidad) || cantidad <= 0) {
                alert('Ingresa una cantidad válida.');
                return;
            }

            if (cantidad > stockMax) {
                alert('La cantidad supera el stock disponible (' + stockMax + ').');
                return;
            }

            const existe = carrito.find(item => item.id_producto == id);
            if (existe) {
                if (existe.cantidad + cantidad > stockMax) {
                    alert('Supera el stock máximo disponible.');
                    return;
                }
                existe.cantidad += cantidad;
                existe.subtotal = existe.cantidad * existe.precio_unitario;
            } else {
                carrito.push({
                    id_producto: id,
                    nombre: nombre,
                    cantidad: cantidad,
                    precio_unitario: precio,
                    subtotal: cantidad * precio
                });
            }

            renderCarrito();
        });

        function renderCarrito() {
            tablaCarrito.innerHTML = '';
            let total = 0;

            if (carrito.length === 0) {
                tablaCarrito.innerHTML = `<tr id="trVacio"><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-cart3 display-4 d-block mb-2 text-muted"></i>No hay insumos añadidos aún. Utiliza las barras de búsqueda para añadir productos.</td></tr>`;
                btnCompletar.disabled = true;
                textTotal.textContent = '$0.00';
                productosJsonInput.value = '[]';
                return;
            }

            carrito.forEach((item, index) => {
                total += item.subtotal;
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="fw-bold">${item.nombre}</td>
                    <td>${item.cantidad}</td>
                    <td>$${item.precio_unitario.toFixed(2)}</td>
                    <td class="fw-bold text-success">$${item.subtotal.toFixed(2)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" onclick="quitarDelCarrito(${index})">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </td>
                `;
                tablaCarrito.appendChild(tr);
            });

            textTotal.textContent = '$' + total.toFixed(2);
            productosJsonInput.value = JSON.stringify(carrito);
            btnCompletar.disabled = false;
        }

        function quitarDelCarrito(index) {
            carrito.splice(index, 1);
            renderCarrito();
        }
    </script>
</body>
</html>
