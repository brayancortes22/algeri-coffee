<?php
declare(strict_types=1);

require_once __DIR__ . '/src/CartService.php';
require_once __DIR__ . '/src/OrderService.php';

$pageTitle = 'Carrito de Compras';
$activePage = 'carrito';
$items = CartService::items();
$total = CartService::total();
$lastOrder = $_SESSION['last_order'] ?? null;
if ($lastOrder !== null) {
    unset($_SESSION['last_order']);
}

require __DIR__ . '/templates/header.php';
?>

<section>
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h2 mb-1">Tu Carrito de Compras</h1>
      <p class="text-muted mb-0">Revisa tu selección antes de confirmar tu pedido</p>
    </div>
    <a href="productos.php" class="btn btn-outline-dark btn-sm">Seguir comprando</a>
  </div>

  <?php if ($lastOrder !== null): ?>
    <div class="card border-success shadow-sm mb-4">
      <div class="card-body p-4">
        <h2 class="h4 text-success mb-2"><i class="bi bi-check-circle-fill me-2"></i>Pedido #<?= (int) $lastOrder['order_id'] ?> guardado en sistema</h2>
        <p class="mb-3">
          Total confirmado: <strong>$<?= number_format((int) $lastOrder['total'], 0, ',', '.') ?> COP</strong>.
          Envía ahora el detalle al asesor por WhatsApp para coordinar la entrega:
        </p>
        <a href="<?= Security::e($lastOrder['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg">
          <i class="bi bi-whatsapp me-2"></i>Enviar pedido por WhatsApp
        </a>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($items === []): ?>
    <div class="card story-section text-center py-5">
      <p class="fs-5 mb-3">Aún no has agregado productos al carrito.</p>
      <div>
        <a href="productos.php" class="btn btn-algeri px-4">Ir al catálogo</a>
      </div>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="table-responsive bg-white rounded-4 border p-3 shadow-sm">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Producto</th>
                <th class="text-center">Precio</th>
                <th class="text-center" style="width: 150px;">Cantidad</th>
                <th class="text-end">Subtotal</th>
                <th class="text-end">Acción</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <?php $subtotal = (int) $item['precio'] * (int) $item['cantidad']; ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-3">
                      <img src="<?= Security::e($item['imagen']) ?>" alt="<?= Security::e($item['nombre']) ?>" class="rounded-3" style="width: 56px; height: 56px; object-fit: cover;">
                      <strong><?= Security::e($item['nombre']) ?></strong>
                    </div>
                  </td>
                  <td class="text-center">$<?= number_format((int) $item['precio'], 0, ',', '.') ?></td>
                  <td class="text-center">
                    <form action="carrito.php" method="POST" class="d-flex gap-1 justify-content-center">
                      <?= Security::csrfField() ?>
                      <?= Security::honeypotField() ?>
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="producto_id" value="<?= (int) $item['id'] ?>">
                      <input type="number" name="cantidad" value="<?= (int) $item['cantidad'] ?>" min="1" max="50" class="form-control form-control-sm" style="width: 64px;" aria-label="Cantidad">
                      <button type="submit" class="btn btn-outline-secondary btn-sm" title="Actualizar cantidad">
                        <i class="bi bi-arrow-repeat"></i>
                      </button>
                    </form>
                  </td>
                  <td class="text-end fw-semibold">$<?= number_format($subtotal, 0, ',', '.') ?></td>
                  <td class="text-end">
                    <form action="carrito.php" method="POST">
                      <?= Security::csrfField() ?>
                      <?= Security::honeypotField() ?>
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="producto_id" value="<?= (int) $item['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Eliminar <?= Security::e($item['nombre']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card border shadow-sm rounded-4 p-4">
          <h2 class="h4 mb-3">Resumen del pedido</h2>
          <div class="d-flex justify-content-between mb-2">
            <span>Productos (<?= CartService::count() ?>)</span>
            <span>$<?= number_format($total, 0, ',', '.') ?></span>
          </div>
          <hr>
          <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
            <span>Total</span>
            <span class="text-success">$<?= number_format($total, 0, ',', '.') ?> COP</span>
          </div>

          <form action="carrito.php" method="POST" class="d-grid gap-3">
            <?= Security::csrfField() ?>
            <?= Security::honeypotField() ?>
            <input type="hidden" name="action" value="checkout">
            <div>
              <label for="cliente_nombre" class="form-label small fw-semibold">Tu nombre para el pedido</label>
              <input type="text" name="cliente_nombre" id="cliente_nombre" class="form-control" maxlength="100" placeholder="Ej. Brayan Cortés" value="<?= Security::e($currentUser ? $currentUser['nomUser'] . ' ' . $currentUser['apeUser'] : '') ?>">
            </div>
            <button type="submit" class="btn btn-success btn-lg">
              <i class="bi bi-bag-check me-2"></i>Confirmar pedido y WhatsApp
            </button>
          </form>

          <form action="carrito.php" method="POST" class="d-grid mt-2">
            <?= Security::csrfField() ?>
            <?= Security::honeypotField() ?>
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn-outline-secondary btn-sm">Vaciar carrito</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
