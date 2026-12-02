<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Security.php';
require_once __DIR__ . '/src/AuthService.php';
require_once __DIR__ . '/src/ProductRepository.php';
require_once __DIR__ . '/src/UploadService.php';

AuthService::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::guardPostRequest('admin_product', 30, 60);
    $action = (string) ($_POST['action'] ?? 'create');

    if ($action === 'delete') {
        $id = (int) ($_POST['producto_id'] ?? 0);
        if (ProductRepository::delete($id)) {
            Security::setFlash('success', 'Producto eliminado correctamente.');
        } else {
            Security::setFlash('danger', 'No se pudo eliminar el producto.');
        }
        Security::redirect('cargar.php');
    }

    $name = trim((string) ($_POST['nomProducto'] ?? ''));
    $price = (int) ($_POST['valProducto'] ?? 0);
    $category = trim((string) ($_POST['categoria'] ?? 'Bebidas Calientes'));
    $description = trim((string) ($_POST['Description'] ?? ''));

    if ($name === '' || $price <= 0 || $description === '') {
        Security::setFlash('danger', 'Nombre, precio mayor a 0 y descripción son obligatorios.');
        Security::redirect('cargar.php');
    }

    $upload = UploadService::saveProductImage($_FILES['foto'] ?? []);
    if (!$upload['ok']) {
        Security::setFlash('danger', $upload['error']);
        Security::redirect('cargar.php');
    }

    $newId = ProductRepository::create($name, $price, $description, $upload['path'], $category);
    Security::setFlash('success', "Producto #{$newId} ({$name}) guardado y publicado en el catálogo.");
    Security::redirect('cargar.php');
}

$pageTitle = 'Gestionar Productos';
$activePage = 'cargar';
$products = ProductRepository::all();
$categories = ['Bebidas Calientes', 'Especialidades', 'Aromáticas', 'Bebidas Frías', 'Repostería', 'Café en Grano / Molido'];

require __DIR__ . '/templates/header.php';
?>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card border shadow-sm rounded-4 p-4">
      <h1 class="h3 mb-1">Cargar nuevo producto</h1>
      <p class="text-muted small mb-4">Agrega un producto con su foto, precio y descripción al catálogo.</p>

      <form action="cargar.php" method="POST" enctype="multipart/form-data" class="d-grid gap-3">
        <?= Security::csrfField() ?>
        <?= Security::honeypotField() ?>
        <input type="hidden" name="action" value="create">

        <div>
          <label for="nomProducto" class="form-label fw-semibold">Nombre del producto</label>
          <input type="text" name="nomProducto" id="nomProducto" class="form-control" maxlength="100" required placeholder="Ej. Mocaccino Especial">
        </div>

        <div class="row g-2">
          <div class="col-sm-6">
            <label for="valProducto" class="form-label fw-semibold">Precio (COP)</label>
            <input type="number" name="valProducto" id="valProducto" class="form-control" min="500" step="100" required placeholder="7500">
          </div>
          <div class="col-sm-6">
            <label for="categoria" class="form-label fw-semibold">Categoría</label>
            <select name="categoria" id="categoria" class="form-select">
              <?php foreach ($categories as $cat): ?>
                <option value="<?= Security::e($cat) ?>"><?= Security::e($cat) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div>
          <label for="Description" class="form-label fw-semibold">Descripción</label>
          <textarea name="Description" id="Description" rows="3" class="form-control" maxlength="500" required placeholder="Notas de sabor, preparación e ingredientes..."></textarea>
        </div>

        <div>
          <label for="foto" class="form-label fw-semibold">Imagen del producto (JPG, PNG o WEBP, máx. 2 MB)</label>
          <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
        </div>

        <button type="submit" class="btn btn-algeri btn-lg">
          <i class="bi bi-cloud-arrow-up me-2"></i>Guardar producto
        </button>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card border shadow-sm rounded-4 p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">Catálogo actual (<?= count($products) ?>)</h2>
        <a href="productos.php" class="btn btn-outline-dark btn-sm">Ver tienda</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead>
            <tr>
              <th>Imagen</th>
              <th>Producto</th>
              <th>Categoría</th>
              <th class="text-end">Precio</th>
              <th class="text-end">Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $prod): ?>
              <tr>
                <td>
                  <img src="<?= Security::e($prod['Imagen']) ?>" alt="<?= Security::e($prod['nomProducto']) ?>" class="rounded" style="width: 44px; height: 44px; object-fit: cover;">
                </td>
                <td class="fw-semibold"><?= Security::e($prod['nomProducto']) ?></td>
                <td><span class="badge rounded-pill badge-cat"><?= Security::e($prod['categoria']) ?></span></td>
                <td class="text-end">$<?= number_format((int) $prod['valProducto'], 0, ',', '.') ?></td>
                <td class="text-end">
                  <form action="cargar.php" method="POST" class="d-inline">
                    <?= Security::csrfField() ?>
                    <?= Security::honeypotField() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="producto_id" value="<?= (int) $prod['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Eliminar <?= Security::e($prod['nomProducto']) ?>">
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
  </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
