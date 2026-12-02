<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/src/Security.php';
require_once dirname(__DIR__) . '/src/AuthService.php';
require_once dirname(__DIR__) . '/src/CartService.php';

Security::ensureSession();
$cfg = appConfig();
$currentUser = AuthService::currentUser();
$isAdmin = AuthService::isAdmin();
$cartCount = CartService::count();
$flash = Security::pullFlash();
$activePage = $activePage ?? 'inicio';
$pageTitle = $pageTitle ?? $cfg['business']['name'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= Security::e($pageTitle) ?> | <?= Security::e($cfg['business']['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="algeri-header">
    <div class="container">
      <div class="algeri-banner-wrap">
        <img src="assets/img/brand/banner-algeri.png" alt="Algeri Coffee - Café de Algeciras, Huila" class="algeri-banner">
      </div>
      <nav class="navbar navbar-expand-lg algeri-navbar" data-bs-theme="dark" aria-label="Navegación principal">
        <div class="container-fluid px-3">
          <a class="navbar-brand d-flex align-items-center gap-2 text-nowrap" href="index.php">
            <img src="assets/img/brand/logo-colibri.jpg" alt="Logo Algeri Coffee" class="brand-avatar">
            <span>Algeri Coffee</span>
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#algeriNav" aria-controls="algeriNav" aria-expanded="false" aria-label="Alternar navegación">
            <i class="bi bi-list fs-3 text-white"></i>
          </button>
          <div class="collapse navbar-collapse" id="algeriNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link text-nowrap <?= $activePage === 'inicio' ? 'active' : '' ?>" href="index.php">
                  <i class="bi bi-house-door me-1"></i>Inicio
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-nowrap <?= $activePage === 'productos' ? 'active' : '' ?>" href="productos.php">
                  <i class="bi bi-cup-hot me-1"></i>Productos
                </a>
              </li>
              <?php if ($isAdmin): ?>
              <li class="nav-item">
                <a class="nav-link text-nowrap <?= $activePage === 'cargar' ? 'active' : '' ?>" href="cargar.php">
                  <i class="bi bi-cloud-arrow-up me-1"></i>Gestionar
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-nowrap <?= $activePage === 'reporte' ? 'active' : '' ?>" href="reporte.php">
                  <i class="bi bi-file-earmark-bar-graph me-1"></i>Reportes
                </a>
              </li>
              <?php endif; ?>
              <li class="nav-item">
                <a class="nav-link text-nowrap" href="index.php#quienes-somos">
                  <i class="bi bi-info-circle me-1"></i>Nosotros
                </a>
              </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
              <a class="btn btn-cart <?= $activePage === 'carrito' ? 'active' : '' ?>" href="mostrarcarrito.php">
                <i class="bi bi-bag-check me-1"></i>Carrito
                <span class="badge rounded-pill bg-warning text-dark ms-1"><?= $cartCount ?></span>
              </a>
              <?php if ($currentUser !== null): ?>
                <div class="dropdown">
                  <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-1"></i><?= Security::e($currentUser['nomUser']) ?>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted"><?= $isAdmin ? 'Rol: Administrador' : 'Rol: Cliente' ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <?php if ($isAdmin): ?>
                      <li><a class="dropdown-item" href="cargar.php">Panel de productos</a></li>
                      <li><a class="dropdown-item" href="reporte.php">Reporte de ventas</a></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item text-danger" href="logout.php">Cerrar sesión</a></li>
                  </ul>
                </div>
              <?php else: ?>
                <a class="btn btn-outline-light btn-sm" href="login.php">
                  <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <main class="container py-4">
    <?php if ($flash !== null): ?>
      <div class="alert alert-<?= Security::e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= Security::e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
    <?php endif; ?>
