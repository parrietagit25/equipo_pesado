<?php
/** @var array<string,string> $config */
$c = $config ?? [];
use App\Models\ContactMessage;
$unread = (new ContactMessage())->unreadCount();
$path = trim(str_replace('\\', '/', (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/')), '/');
$scriptDir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir !== '' && str_starts_with($path, $scriptDir)) {
    $path = trim(substr($path, strlen($scriptDir)), '/');
}
$active = fn (string $p): bool => str_starts_with($path . '/', $p . '/');
?>
<aside class="vp-admin-sidebar p-3">
  <div class="d-flex align-items-center gap-2 px-2 py-3 mb-2">
    <span class="vp-brand-mark" style="width:36px;height:36px;border-radius:10px;font-size:.85rem;">A</span>
    <div>
      <div class="fw-bold text-white">Administración</div>
      <div class="small text-white-50"><?= h($c['empresa_nombre'] ?? '') ?></div>
    </div>
  </div>
  <nav class="d-flex flex-column gap-1">
    <a class="<?= $active('admin/dashboard') ? 'active' : '' ?>" href="<?= h(base_url('admin/dashboard')) ?>">Dashboard</a>
    <a class="<?= $active('admin/productos') ? 'active' : '' ?>" href="<?= h(base_url('admin/productos')) ?>">Productos</a>
    <a class="<?= $active('admin/categorias') ? 'active' : '' ?>" href="<?= h(base_url('admin/categorias')) ?>">Categorías</a>
    <a class="<?= $active('admin/marcas') ? 'active' : '' ?>" href="<?= h(base_url('admin/marcas')) ?>">Marcas</a>
    <a class="<?= $active('admin/configuracion') ? 'active' : '' ?>" href="<?= h(base_url('admin/configuracion')) ?>">Configuración</a>
    <a class="<?= $active('admin/contactos') ? 'active' : '' ?>" href="<?= h(base_url('admin/contactos')) ?>">
      Mensajes
      <?php if ($unread > 0): ?>
        <span class="badge text-bg-warning ms-1"><?= (int) $unread ?></span>
      <?php endif; ?>
    </a>
    <hr class="border-secondary opacity-25">
    <a href="<?= h(base_url('')) ?>" target="_blank" rel="noopener">Ver sitio público</a>
    <a href="<?= h(base_url('admin/logout')) ?>">Salir</a>
  </nav>
</aside>
