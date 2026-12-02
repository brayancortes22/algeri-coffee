<?php
declare(strict_types=1);

/**
 * Tarjeta reutilizable de producto con botón seguro para agregar al carrito.
 * Requiere $product (array) y opcionalmente $returnTo (string).
 */
$returnTo = $returnTo ?? 'productos.php';
$imgSrc = is_file(appConfig()['root_path'] . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string) $product['Imagen']))
    ? (string) $product['Imagen']
    : 'assets/img/brand/logo-colibri.jpg';
?>
<div class="col">
  <article class="card h-100 product-card">
    <img src="<?= Security::e($imgSrc) ?>" class="product-card-img" alt="<?= Security::e($product['nomProducto']) ?>" loading="lazy">
    <div class="card-body d-flex flex-column">
      <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
        <span class="badge rounded-pill badge-cat"><?= Security::e($product['categoria'] ?? 'Cafés') ?></span>
        <span class="price-tag">$<?= number_format((int) $product['valProducto'], 0, ',', '.') ?></span>
      </div>
      <h3 class="h5 card-title mb-2"><?= Security::e($product['nomProducto']) ?></h3>
      <p class="card-text text-muted small flex-grow-1"><?= Security::e($product['Description']) ?></p>
      <form action="carrito.php" method="POST" class="mt-3 d-flex gap-2 align-items-center">
        <?= Security::csrfField() ?>
        <?= Security::honeypotField() ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="producto_id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" name="return_to" value="<?= Security::e($returnTo) ?>">
        <input type="number" name="cantidad" value="1" min="1" max="50" class="form-control form-control-sm" style="width: 68px;" aria-label="Cantidad de <?= Security::e($product['nomProducto']) ?>">
        <button type="submit" class="btn btn-algeri btn-sm flex-grow-1">
          <i class="bi bi-cart-plus me-1"></i>Agregar
        </button>
      </form>
    </div>
  </article>
</div>
