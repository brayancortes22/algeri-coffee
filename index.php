<?php
declare(strict_types=1);

require_once __DIR__ . '/src/ProductRepository.php';

$pageTitle = 'Inicio';
$activePage = 'inicio';
$featuredProducts = ProductRepository::featured(3);

$carouselSlides = [
    [
        'src' => 'assets/img/productos/foto11.jpeg',
        'alt' => 'Café especial empacado Algeri Coffee de Algeciras, Huila',
        'caption' => 'Café de origen cultivado en las montañas de Algeciras, Huila',
    ],
    [
        'src' => 'assets/img/productos/foto12.jpeg',
        'alt' => 'Preparación artesanal en método Chemex Algeri Coffee',
        'caption' => 'Extracciones artesanales y bebidas de especialidad',
    ],
    [
        'src' => 'assets/img/galeria/feria-huila-finalista.jpg',
        'alt' => 'Finalista 1er Concurso de Cafés de Alta Calidad del Huila',
        'caption' => 'Tradición cafetera reconocida en ferias del Huila',
    ],
];

require __DIR__ . '/templates/header.php';
?>

<section class="row align-items-center g-4 mb-5">
  <div class="col-lg-5">
    <span class="badge rounded-pill badge-cat mb-2">Algeciras, Huila • Café Especial</span>
    <h1 class="display-5 fw-bold mb-3">Del grano huilense a tu mesa, con alma artesanal</h1>
    <p class="lead text-muted mb-4">
      Descubre bebidas calientes, frappés, aromáticas tradicionales y café empacado de origen. Arma tu pedido en línea y confírmalo al instante por WhatsApp.
    </p>
    <div class="d-flex flex-wrap gap-2">
      <a href="productos.php" class="btn btn-algeri btn-lg px-4">
        <i class="bi bi-cup-hot me-2"></i>Explorar menú
      </a>
      <a href="mostrarcarrito.php" class="btn btn-outline-dark btn-lg px-4">
        <i class="bi bi-bag me-2"></i>Ver carrito
      </a>
    </div>
  </div>
  <div class="col-lg-7">
    <div id="algeriCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" style="background: linear-gradient(135deg, #1c120d 0%, #3b2316 100%);">
      <div class="carousel-indicators">
        <?php foreach ($carouselSlides as $idx => $slide): ?>
          <button type="button" data-bs-target="#algeriCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-label="Diapositiva <?= $idx + 1 ?>"></button>
        <?php endforeach; ?>
      </div>
      <div class="carousel-inner">
        <?php foreach ($carouselSlides as $idx => $slide): ?>
          <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
            <img src="<?= Security::e($slide['src']) ?>" class="d-block w-100" style="object-fit: contain;" alt="<?= Security::e($slide['alt']) ?>">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded-3 px-3 py-2">
              <p class="mb-0 small"><?= Security::e($slide['caption']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#algeriCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#algeriCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </div>
</section>

<section class="mb-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h3 mb-1">Favoritos de la casa</h2>
      <p class="text-muted mb-0">Selección destacada de nuestra carta cafetera</p>
    </div>
    <a href="productos.php" class="btn btn-outline-dark btn-sm">Ver carta completa &rarr;</a>
  </div>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php
    $returnTo = 'index.php';
    foreach ($featuredProducts as $product) {
        require __DIR__ . '/templates/product_card.php';
    }
    ?>
  </div>
</section>

<section id="quienes-somos" class="story-section shadow-sm">
  <div class="row align-items-center g-4">
    <div class="col-md-4 text-center">
      <img src="assets/img/brand/logo-colibri.jpg" alt="Identidad Algeri Coffee" class="img-fluid rounded-4 shadow-sm" style="max-height: 220px;">
    </div>
    <div class="col-md-8">
      <span class="badge rounded-pill badge-cat mb-2">Nuestra historia</span>
      <h2 class="h3 mb-3">¿Quiénes somos?</h2>
      <p class="mb-2">
        <strong>Algeri Coffee</strong> nace en <strong>Algeciras, Huila</strong>, impulsando la comercialización de café especial y bebidas artesanales de la región con identidad local y estándares de calidad.
      </p>
      <p class="text-muted mb-0">
        Esta plataforma web fue desarrollada originalmente como proyecto formativo técnico en el <strong>SENA</strong> para digitalizar el catálogo, gestionar productos dinámicos y agilizar pedidos directos hacia WhatsApp, unificando hoy la experiencia completa de tienda y administración.
      </p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
