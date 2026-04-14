<div class="vp-card p-4 p-md-5">
  <div class="text-center mb-4">
    <div class="vp-brand-mark mx-auto mb-3" style="width:52px;height:52px;border-radius:14px;">A</div>
    <h1 class="h4 fw-bold text-white mb-1">Panel administrativo</h1>
    <div class="text-white-50 small">Acceso restringido</div>
  </div>
  <?php if (!empty($error)): ?>
    <div class="alert alert-warning"><?= h((string) $error) ?></div>
  <?php endif; ?>
  <form method="post" action="<?= h(base_url('admin/login')) ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label text-white-50 small">Usuario</label>
      <input class="form-control" name="usuario" autocomplete="username" required>
    </div>
    <div class="mb-3">
      <label class="form-label text-white-50 small">Contraseña</label>
      <input class="form-control" type="password" name="password" autocomplete="current-password" required>
    </div>
    <button class="btn vp-btn-gold w-100" type="submit">Entrar</button>
    <div class="text-center mt-3">
      <a class="text-white-50 small" href="<?= h(base_url('')) ?>">Volver al sitio público</a>
    </div>
  </form>
</div>
