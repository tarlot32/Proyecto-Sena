<?php
// public/index.php - Landing Page El Dorado Insumos
session_start();
require_once __DIR__ . '/../config/database.php';

$systemStatus = "Conectado a BD Dorado";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Dorado | Sistema de Insumos y Ventas</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Estilos El Dorado Premium -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Estilos de Alta Visibilidad para Botones de Iniciar Sesión */
        .btn-nav-login {
            background-color: #f59e0b !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            padding: 10px 24px !important;
            border-radius: 8px !important;
            border: 2px solid #ffffff !important;
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.8) !important;
            font-size: 1rem !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
        }

        .btn-nav-login:hover {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #f59e0b !important;
            transform: scale(1.05);
        }

        .btn-hero-login {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 1.25rem !important;
            padding: 16px 40px !important;
            border-radius: 12px !important;
            border: 3px solid #ffffff !important;
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.6) !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
        }

        .btn-hero-login:hover {
            background: #ffffff !important;
            color: #0f172a !important;
            border-color: #f59e0b !important;
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 15px 35px rgba(255, 255, 255, 0.4) !important;
        }
    </style>
</head>
<body>

    <!-- Navbar Glassmorphism -->
    <nav class="navbar navbar-expand-lg fixed-top py-3" style="background: rgba(7, 7, 9, 0.85); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(212, 175, 55, 0.25);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <i class="fa-solid fa-wine-glass fs-3 text-warning" style="filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.8));"></i>
                <span class="brand-font fw-bold fs-4" style="color: #f3e5ab; letter-spacing: 1.5px;">EL DORADO</span>
            </a>
            <button class="navbar-toggler navbar-dark border-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-bold active me-3" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning opacity-75 hover-gold me-3" href="#cava">Boutique & Cava</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <!-- Único Botón de Acceso: Iniciar Sesión -->
                    <a href="../views/auth/login.php" class="btn btn-gold px-4 py-2">
                        <i class="bi bi-key-fill me-2 fs-5"></i> Iniciar Sesión
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section con Negro Ónix y Dorado Champagne -->
    <section id="inicio" style="background: radial-gradient(circle at center, #16161e 0%, #070709 100%); color: white; padding-top: 170px; padding-bottom: 90px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge border px-3 py-2 rounded-pill mb-3 fs-6" style="background: rgba(212, 175, 55, 0.15); color: #d4af37; border-color: rgba(212, 175, 55, 0.4) !important;">
                        <i class="bi bi-award-fill text-warning me-2"></i>Licorería & Boutique POS Premium
                    </span>
                    <h1 class="display-4 fw-bold mb-4 brand-font" style="color: #ffffff;">
                        Exclusividad & Control <br><span style="color: #d4af37; background: linear-gradient(135deg, #f3e5ab 0%, #d4af37 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Licorería "El Dorado"</span>
                    </h1>
                    <p class="text-light opacity-75 fs-5 mb-4" style="line-height: 1.7;">
                        Gestión distinguida de cavas de licores finos, maltas de reserva, vinos importados, ventas en barra/caja y analítica de caja diario.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="../views/auth/login.php" class="btn btn-gold py-3 px-5 fs-5">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Acceder
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!-- Imagen de la Cava en el Hero -->
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg border" style="border-color: rgba(212, 175, 55, 0.4) !important;">
                        <img src="img/banner_licoreria.jpg" alt="Cava El Dorado" class="img-fluid w-100" style="height: 380px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(0deg, rgba(7, 7, 9, 0.95) 0%, transparent 100%);">
                            <h5 class="fw-bold brand-font mb-1" style="color: #f3e5ab;"><i class="bi bi-shield-check me-2 text-warning"></i>Boutique Cava & Bar POS</h5>
                            <p class="small text-light opacity-75 mb-0">Control total de existencias, botellas de reserva y arqueos diarios.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Cava de Selección (Imágenes Destacadas en Index) -->
    <section id="cava" class="py-5" style="background: #0a0a0c; border-top: 1px solid rgba(212, 175, 55, 0.2);">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-warning small text-uppercase fw-bold" style="letter-spacing: 2px;">Nuestra Selección Exclusiva</span>
                <h2 class="display-6 fw-bold brand-font text-white" style="letter-spacing: 1px;">Colección & Cava El Dorado</h2>
                <div class="mx-auto mt-2" style="width: 60px; height: 3px; background: var(--gold-gradient);"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 rounded-4 overflow-hidden shadow-lg position-relative h-100" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.3) !important;">
                        <img src="img/whisky_card.jpg" alt="Scotch Whisky" class="img-fluid w-100" style="height: 280px; object-fit: cover;">
                        <div class="card-body p-4 text-center">
                            <h4 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Whiskies & Destilados Finos</h4>
                            <p class="text-muted small mb-0">Single Malt de 21 años, selecciones escocesas y reservas especiales con inventario controlado en tiempo real.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 rounded-4 overflow-hidden shadow-lg position-relative h-100" style="background: #121216; border: 1px solid rgba(212, 175, 55, 0.3) !important;">
                        <img src="img/champagne_card.jpg" alt="Champagne & Espumosos" class="img-fluid w-100" style="height: 280px; object-fit: cover;">
                        <div class="card-body p-4 text-center">
                            <h4 class="fw-bold brand-font mb-2" style="color: #f3e5ab;">Champagne & Vinos de Reserva</h4>
                            <p class="text-muted small mb-0">Líneas exclusivas de champagne y espumosos listos para despacho en punto de venta y servicio de bar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
