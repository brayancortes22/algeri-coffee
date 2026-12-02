<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Security.php';
require_once __DIR__ . '/src/AuthService.php';

if (AuthService::currentUser() !== null) {
    Security::redirect('index.php');
}

$activeTab = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::guardPostRequest('auth', 15, 60);
    $mode = (string) ($_POST['mode'] ?? 'login');

    if ($mode === 'register') {
        $activeTab = 'register';
        $res = AuthService::register(
            (string) ($_POST['nombre'] ?? ''),
            (string) ($_POST['apellido'] ?? ''),
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? '')
        );
        if ($res['ok']) {
            Security::setFlash('success', 'Cuenta creada. ¡Bienvenido a Algeri Coffee, ' . $res['user']['nomUser'] . '!');
            Security::redirect('productos.php');
        }
        Security::setFlash('danger', $res['error']);
    } else {
        $res = AuthService::login(
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? '')
        );
        if ($res['ok']) {
            Security::setFlash('success', 'Bienvenido de nuevo, ' . $res['user']['nomUser'] . '.');
            Security::redirect((int) $res['user']['rolUser'] === AuthService::ROLE_ADMIN ? 'cargar.php' : 'productos.php');
        }
        Security::setFlash('danger', $res['error']);
    }
}

$pageTitle = 'Ingresar';
$activePage = 'login';
require __DIR__ . '/templates/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="card border shadow-sm rounded-4 overflow-hidden">
      <div class="row g-0">
        <div class="col-md-5 d-none d-md-block">
          <img src="assets/img/productos/foto5.jpeg" alt="Algeri Coffee" class="w-100 h-100" style="object-fit: cover;">
        </div>
        <div class="col-md-7 p-4 p-lg-5">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img src="assets/img/brand/logo-colibri.jpg" alt="Logo" class="brand-avatar">
            <h1 class="h3 mb-0">Algeri Coffee</h1>
          </div>

          <ul class="nav nav-pills mb-4" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link <?= $activeTab === 'login' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#tab-login" type="button" role="tab">Iniciar sesión</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link <?= $activeTab === 'register' ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#tab-register" type="button" role="tab">Registrarse</button>
            </li>
          </ul>

          <div class="tab-content">
            <div class="tab-pane fade <?= $activeTab === 'login' ? 'show active' : '' ?>" id="tab-login" role="tabpanel">
              <form action="login.php" method="POST" class="d-grid gap-3">
                <?= Security::csrfField() ?>
                <?= Security::honeypotField() ?>
                <input type="hidden" name="mode" value="login">
                <div>
                  <label for="login_email" class="form-label fw-semibold">Correo electrónico</label>
                  <input type="email" name="email" id="login_email" class="form-control" required placeholder="admin@algericoffee.local">
                </div>
                <div>
                  <label for="login_password" class="form-label fw-semibold">Contraseña</label>
                  <input type="password" name="password" id="login_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-algeri btn-lg">Ingresar</button>
              </form>
              <div class="alert alert-light border mt-3 mb-0 small">
                <strong>Cuentas demo (entorno local):</strong><br>
                Admin: <code>admin@algericoffee.local</code> / <code>AdminAlgeri2023!</code><br>
                Cliente: <code>cliente@algericoffee.local</code> / <code>ClienteAlgeri2023!</code>
              </div>
            </div>

            <div class="tab-pane fade <?= $activeTab === 'register' ? 'show active' : '' ?>" id="tab-register" role="tabpanel">
              <form action="login.php" method="POST" class="d-grid gap-3">
                <?= Security::csrfField() ?>
                <?= Security::honeypotField() ?>
                <input type="hidden" name="mode" value="register">
                <div class="row g-2">
                  <div class="col-sm-6">
                    <label for="reg_nombre" class="form-label fw-semibold">Nombre</label>
                    <input type="text" name="nombre" id="reg_nombre" class="form-control" maxlength="60" required>
                  </div>
                  <div class="col-sm-6">
                    <label for="reg_apellido" class="form-label fw-semibold">Apellido</label>
                    <input type="text" name="apellido" id="reg_apellido" class="form-control" maxlength="60" required>
                  </div>
                </div>
                <div>
                  <label for="reg_email" class="form-label fw-semibold">Correo electrónico</label>
                  <input type="email" name="email" id="reg_email" class="form-control" maxlength="120" required>
                </div>
                <div>
                  <label for="reg_password" class="form-label fw-semibold">Contraseña (mín. 6 caracteres)</label>
                  <input type="password" name="password" id="reg_password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-algeri btn-lg">Crear cuenta</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/templates/footer.php'; ?>
