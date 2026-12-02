<?php
declare(strict_types=1);

$biz = appConfig()['business'];
?>
  </main>

  <footer class="algeri-footer mt-5">
    <div class="container py-4">
      <div class="row align-items-center gy-3">
        <div class="col-md-5 text-center text-md-start">
          <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
            <img src="assets/img/brand/logo-colibri.jpg" alt="Algeri Coffee" class="brand-avatar">
            <strong class="fs-5"><?= Security::e($biz['name']) ?></strong>
          </div>
          <p class="small text-muted-cream mb-0">
            Café especial y bebidas artesanales de <?= Security::e($biz['location']) ?>.
          </p>
        </div>
        <div class="col-md-4 text-center">
          <p class="small text-uppercase tracking-wide mb-2 text-crema">Redes y pedidos</p>
          <div class="d-flex justify-content-center gap-2">
            <a class="btn btn-outline-light btn-sm rounded-circle social-btn" href="<?= Security::e($biz['facebook']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Algeri Coffee">
              <i class="bi bi-facebook"></i>
            </a>
            <a class="btn btn-outline-light btn-sm rounded-circle social-btn" href="https://wa.me/<?= Security::e($biz['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp de Algeri Coffee">
              <i class="bi bi-whatsapp"></i>
            </a>
            <a class="btn btn-outline-light btn-sm rounded-circle social-btn" href="<?= Security::e($biz['instagram']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram de Algeri Coffee">
              <i class="bi bi-instagram"></i>
            </a>
          </div>
        </div>
        <div class="col-md-3 text-center text-md-end small text-muted-cream">
          <div>Proyecto Técnico SENA — Algeciras</div>
          <div>&copy; <?= date('Y') ?> <?= Security::e($biz['name']) ?></div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
<?php
if (session_status() === PHP_SESSION_ACTIVE && appConfig()['is_serverless']) {
    session_write_close();
}
if (ob_get_level() > 0 && appConfig()['is_serverless']) {
    ob_end_flush();
}
?>
