<?php
declare(strict_types=1);

require_once __DIR__ . '/src/ProductRepository.php';

$pageTitle = 'Productos';
$activePage = 'productos';
$search = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['categoria'] ?? ''));

$categories = ProductRepository::categories();
$products = ProductRepository::all($search, $category);

require __DIR__ . '/templates/header.php';
?>

<section class="mb-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
      <h1 class="h2 mb-1">Nuestra Carta</h1>
      <p class="text-muted mb-0">Explora <?= count($products) ?> producto(s) disponibles en Algeri Coffee</p>
    </div>
    <form method="GET" action="productos.php" class="row g-2 align-items-center">
      <div class="col-sm-auto">
        <input type="search" name="q" value="<?= Security::e($search) ?>" class="form-control" placeholder="Buscar café, frappé...">
      </div>
      <div class="col-sm-auto">
        <select name="categoria" class="form-select" aria-label="Filtrar por categoría">
          <option value="">Todas las categorías</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= Security::e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>>
              <?= Security::e($cat) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-algeri">Filtrar</button>
        <?php if ($search !== '' || $category !== ''): ?>
          <a href="productos.php" class="btn btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <?php if ($products === []): ?>
    <div class="alert alert-light border text-center py-5">
      <p class="mb-2 fw-semibold">No encontramos productos para esa búsqueda.</p>
      <a href="productos.php" class="btn btn-algeri btn-sm">Ver todos los productos</a>
    </div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
      <?php
      $returnTo = 'productos.php' . ($search !== '' || $category !== '' ? '?' . http_build_query(['q' => $search, 'categoria' => $category]) : '');
      foreach ($products as $product) {
          require __DIR__ . '/templates/product_card.php';
      }
      ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
