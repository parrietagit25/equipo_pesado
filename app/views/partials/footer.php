<?php
/** @var array<string,string> $config */
$c = $config ?? [];
$empresa = $c['empresa_nombre'] ?? 'Equipo Pesado';
$telDigits = preg_replace('/\D+/', '', (string) ($c['telefono'] ?? ''));
?>
<footer class="vp-footer mt-auto">
  <div class="vp-footer__glow" aria-hidden="true"></div>
  <div class="container py-5 vp-footer__inner position-relative">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-5">
        <div class="vp-footer-brand fw-bold text-white mb-2"><?= h($empresa) ?></div>
        <p class="vp-footer-lead text-white-50 mb-0"><?= h($c['empresa_tagline'] ?? '') ?></p>
      </div>
      <div class="col-md-4 col-lg-3">
        <div class="vp-footer-title">Contacto</div>
        <?php if ($telDigits !== ''): ?>
          <a class="vp-footer-link d-block" href="tel:<?= h($telDigits) ?>"><?= h($c['telefono'] ?? '') ?></a>
        <?php else: ?>
          <div class="vp-footer-muted small"><?= h($c['telefono'] ?? '') ?></div>
        <?php endif; ?>
        <?php if (trim((string) ($c['email'] ?? '')) !== ''): ?>
          <a class="vp-footer-link d-block" href="mailto:<?= h($c['email'] ?? '') ?>"><?= h($c['email'] ?? '') ?></a>
        <?php endif; ?>
        <div class="vp-footer-muted small mt-2"><?= h($c['direccion'] ?? '') ?></div>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="vp-footer-title">Enlaces</div>
        <a class="vp-footer-link d-block" href="<?= h(base_url('catalogo')) ?>">Catálogo</a>
        <a class="vp-footer-link d-block" href="<?= h(base_url('contacto')) ?>">Cotización</a>
      </div>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="vp-footer-title">Redes</div>
        <?php if (!empty($c['instagram'])): ?><a class="vp-footer-link d-block" href="<?= h($c['instagram']) ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
        <?php if (!empty($c['facebook'])): ?><a class="vp-footer-link d-block" href="<?= h($c['facebook']) ?>" target="_blank" rel="noopener">Facebook</a><?php endif; ?>
        <?php if (!empty($c['linkedin'])): ?><a class="vp-footer-link d-block" href="<?= h($c['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn</a><?php endif; ?>
      </div>
    </div>
    <hr class="vp-footer-divider my-4 my-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 vp-footer-bottom">
      <div>© <span id="vp-year"></span> <?= h($empresa) ?>. Todos los derechos reservados.</div>
      <div>Catálogo comercial — cierre por contacto directo.</div>
    </div>
  </div>
</footer>
