<?php
// views/layouts/footer.php - Pie de Página Fusionado al Límite de la Pantalla
?>
<footer class="app-footer-full text-white mt-5">
    <div class="footer-top-section p-4 p-md-5" style="background: linear-gradient(180deg, #0a0a0c 0%, #070709 100%); border-top: 2px solid #d4af37; border-left: 1px solid rgba(212, 175, 55, 0.15);">
        <div class="row g-4 px-2">
            
            <!-- Columna 1: Marca y Descripción -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-wine-glass text-warning fs-3" style="filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.6));"></i>
                    <h5 class="fw-bold brand-font text-white mb-0" style="letter-spacing: 1px; color: #f3e5ab !important;">EL DORADO</h5>
                </div>
                <p class="text-light opacity-75 small mb-0" style="line-height: 1.6; max-width: 320px;">
                    Exclusividad y distinción en licores premium, vinos finos y maltas de reserva. Gestión integral de cavas y terminal POS exclusivo.
                </p>
            </div>

            <!-- Columna 2: Enlaces Rápidos -->
            <div class="col-lg-4 col-md-6">
                <h6 class="fw-bold brand-font text-warning mb-3 text-uppercase fs-7" style="letter-spacing: 1.5px;">Secciones Cava</h6>
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2">
                        <a href="../dashboard/admin.php" class="text-light text-decoration-none opacity-75 hover-gold d-inline-block">
                            <i class="bi bi-chevron-right me-1 text-warning fs-8"></i> Panel Principal
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../productos/index.php" class="text-light text-decoration-none opacity-75 hover-gold d-inline-block">
                            <i class="bi bi-chevron-right me-1 text-warning fs-8"></i> Catálogo de Licores & Cava
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../ventas/index.php" class="text-light text-decoration-none opacity-75 hover-gold d-inline-block">
                            <i class="bi bi-chevron-right me-1 text-warning fs-8"></i> Terminal POS Bar
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../reportes/index.php" class="text-light text-decoration-none opacity-75 hover-gold d-inline-block">
                            <i class="bi bi-chevron-right me-1 text-warning fs-8"></i> Reportes & Analítica
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="../historial_ventas/index.php" class="text-light text-decoration-none opacity-75 hover-gold d-inline-block">
                            <i class="bi bi-chevron-right me-1 text-warning fs-8"></i> Historial de Recibos
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Columna 3: Contacto y Redes -->
            <div class="col-lg-4 col-md-12">
                <h6 class="fw-bold brand-font text-warning mb-3 text-uppercase fs-7" style="letter-spacing: 1.5px;">Atención Sommelier</h6>
                <ul class="list-unstyled mb-3 small text-light opacity-75">
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-warning"></i>
                        <span>reserva@licoreriaeldorado.com</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-warning"></i>
                        <span>+57 (310) 987-6543</span>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3 fs-5">
                    <a href="#" class="text-warning opacity-75 hover-gold"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-warning opacity-75 hover-gold"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-warning opacity-75 hover-gold"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

        </div>
    </div>

    <!-- Sub-footer barra inferior de Copyright -->
    <div class="footer-bottom-bar py-3 px-4 text-center text-muted small" style="background-color: #040405; border-top: 1px solid rgba(212, 175, 55, 0.15);">
        <span class="text-light opacity-75">&copy; <?= date('Y') ?> Licorería & Cava El Dorado. Todos los derechos reservados.</span>
    </div>
</footer>

<!-- SweetAlert2 Automatic Luxury System Alert -->
<?php if (isset($_SESSION['mensaje'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '<span style="color: #f3e5ab; font-family: Playfair Display, serif; letter-spacing: 1px;"><i class="fa-solid fa-wine-glass text-warning me-2"></i>¡Registro Exitoso!</span>',
                    html: '<div style="color: #e2e8f0; font-size: 1.05rem; margin-top: 8px; font-weight: 500;"><?= addslashes($_SESSION['mensaje']); ?></div>',
                    icon: 'success',
                    background: '#121216',
                    color: '#ffffff',
                    confirmButtonText: '<i class="bi bi-check2-circle me-1"></i> Aceptar',
                    confirmButtonColor: '#d4af37',
                    customClass: {
                        popup: 'border border-warning shadow-lg rounded-4',
                        confirmButton: 'text-dark fw-bold px-4 py-2 rounded-3'
                    },
                    backdrop: `rgba(7, 7, 9, 0.85)`
                });
            }
        });
    </script>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '<span style="color: #ef4444; font-family: Playfair Display, serif;"><i class="bi bi-exclamation-triangle-fill me-2"></i>Atención</span>',
                    html: '<div style="color: #f87171; font-size: 1rem; margin-top: 8px;"><?= addslashes($_SESSION['error']); ?></div>',
                    icon: 'error',
                    background: '#121216',
                    color: '#ffffff',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'border border-danger shadow-lg rounded-4'
                    }
                });
            }
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
