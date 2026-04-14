<?php
/** @var array<string,string> $config */
$c = $config ?? [];
$empresa = $c['empresa_nombre'] ?? 'Equipo Pesado';
$logo = trim((string) ($c['logo_ruta'] ?? ''));
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($scriptDir !== '' && str_starts_with((string) $path, $scriptDir)) {
    $path = substr((string) $path, strlen($scriptDir)) ?: '/';
}
$path = trim((string) $path, '/');
$is = fn (string $p): bool => $p === '' ? ($path === '') : str_starts_with($path . '/', $p . '/');
?>
<nav class="navbar navbar-expand-lg navbar-dark vp-navbar sticky-top" aria-label="Principal">
  <div class="container vp-navbar__inner">
    <a class="navbar-brand d-flex align-items-center gap-2 text-white vp-navbar-brand" href="<?= h(base_url('')) ?>">
      <?php if ($logo !== ''): ?>
        <span class="vp-navbar-logo-wrap d-inline-flex align-items-center justify-content-center">
          <img src="<?= h(media_url($logo)) ?>" alt="<?= h($empresa) ?>" class="vp-navbar-logo">
        </span>
      <?php else: ?>
        <span class="vp-brand-mark">VP</span>
      <?php endif; ?>
      <span class="vp-navbar-brand-text fw-bold"><?= h($empresa) ?></span>
    </a>
    <button class="navbar-toggler vp-navbar-toggler rounded-3 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#vpNav" aria-controls="vpNav" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse vp-navbar-collapse" id="vpNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link vp-nav-link <?= $is('') ? 'active' : '' ?>" href="<?= h(base_url('')) ?>">Inicio</a></li>
        <li class="nav-item"><a class="nav-link vp-nav-link <?= $is('catalogo') ? 'active' : '' ?>" href="<?= h(base_url('catalogo')) ?>">Catálogo</a></li>
        <li class="nav-item"><a class="nav-link vp-nav-link <?= $is('contacto') ? 'active' : '' ?>" href="<?= h(base_url('contacto')) ?>">Contacto</a></li>
        <li class="nav-item dropdown ms-lg-2 mt-2 mt-lg-0">
          <a class="nav-link dropdown-toggle vp-lang-toggle d-inline-flex align-items-center gap-2 py-lg-2"
             href="#"
             id="vpMenuIdioma"
             role="button"
             data-bs-toggle="dropdown"
             data-bs-auto-close="true"
             aria-expanded="false"
             aria-haspopup="true"
             aria-label="Seleccionar idioma (próximamente)">
            <span class="vp-lang-icon" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </span>
            <span class="vp-lang-current fw-semibold">ES</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end vp-lang-menu shadow-lg" role="menu" aria-labelledby="vpMenuIdioma">
            <li role="none"><span class="dropdown-item vp-lang-item active" role="menuitemradio" aria-checked="true">Español</span></li>
            <li role="none"><span class="dropdown-item vp-lang-item" role="menuitemradio" aria-checked="false">English</span></li>
          </ul>
        </li>
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <a class="btn vp-btn-gold btn-sm px-4 vp-nav-cta" href="<?= h(base_url('catalogo')) ?>">Ver equipos</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
