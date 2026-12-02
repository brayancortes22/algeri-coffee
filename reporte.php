<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Security.php';
require_once __DIR__ . '/src/AuthService.php';
require_once __DIR__ . '/src/OrderService.php';

AuthService::requireAdmin();

$pageTitle = 'Reporte de Ventas';
$activePage = 'reporte';
$orders = OrderService::getSalesReport();
$grandRevenue = 0;
foreach ($orders as $order) {
    $grandRevenue += (int) $order['Total'];
}

require __DIR__ . '/templates/header.php';
?>

<section>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h1 class="h2 mb-1">Informe de Ventas — Algeri Coffee</h1>
      <p class="text-muted mb-0">Resumen consolidado de pedidos registrados en plataforma</p>
    </div>
    <button type="button" class="btn btn-algeri no-print" onclick="window.print()">
      <i class="bi bi-printer me-2"></i>Imprimir / Guardar PDF
    </button>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <div class="card border shadow-sm rounded-4 p-3">
        <span class="text-muted small">Pedidos registrados</span>
        <strong class="fs-3"><?= count($orders) ?></strong>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card border shadow-sm rounded-4 p-3">
        <span class="text-muted small">Ingresos acumulados</span>
        <strong class="fs-3 text-success">$<?= number_format($grandRevenue, 0, ',', '.') ?> COP</strong>
      </div>
    </div>
  </div>

  <div class="card border shadow-sm rounded-4 p-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th># Pedido</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Canal / Estado</th>
            <th>Detalle de productos</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($orders === []): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">Aún no hay pedidos registrados.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td class="fw-bold">#<?= (int) $order['id'] ?></td>
                <td class="small"><?= Security::e($order['Fecha']) ?></td>
                <td>
                  <div class="fw-semibold"><?= Security::e($order['cliente_nombre'] ?: ($order['nomUser'] . ' ' . $order['apeUser'])) ?></div>
                  <div class="small text-muted"><?= Security::e($order['Email']) ?></div>
                </td>
                <td>
                  <span class="badge bg-light text-dark border"><?= Security::e($order['canal']) ?></span>
                  <span class="badge bg-success-subtle text-success"><?= Security::e($order['estado']) ?></span>
                </td>
                <td class="small">
                  <?php foreach ($order['detalles'] as $det): ?>
                    <div><?= (int) $det['cantidad'] ?>x <?= Security::e($det['nomProducto']) ?> ($<?= number_format((int) $det['subTotal'], 0, ',', '.') ?>)</div>
                  <?php endforeach; ?>
                </td>
                <td class="text-end fw-bold">$<?= number_format((int) $order['Total'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/footer.php'; ?>
