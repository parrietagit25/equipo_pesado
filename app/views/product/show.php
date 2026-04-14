<?php
/** @var array<string,string> $config */
/** @var array<string,mixed> $product */
/** @var list<array<string,mixed>> $images */
/** @var list<array<string,mixed>> $related */
$c = $config;
$p = $product;
$waNum = preg_replace('/\D+/', '', (string) ($c['whatsapp_numero'] ?? ''));
$pre = rawurlencode('Hola, consulto por: ' . (string) $p['nombre'] . ' (ID ' . (int) $p['id'] . ')');
$waHref = $waNum !== '' ? ('https://wa.me/' . $waNum . '?text=' . $pre) : '#';
$main = media_url((string) $p['imagen_principal']);
$gallery = [];
foreach ($images as $im) {
    $gallery[] = media_url((string) $im['ruta']);
}
if ($gallery === []) {
    $gallery = [$main];
}
?>
<section class="vp-breadcrumb-bar py-3 border-bottom border-secondary border-opacity-25">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="<?= h(base_url('')) ?>">Inicio</a></li>
        <li class="breadcrumb-item"><a href="<?= h(base_url('catalogo')) ?>">Catálogo</a></li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 52vw;" aria-current="page"><?= h((string) $p['nombre']) ?></li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-4 py-lg-5 vp-section">
  <div class="container">
    <div class="row g-4 g-xl-5 align-items-start">
      <div class="col-lg-7">
        <div class="vp-card vp-product-gallery p-2 p-sm-3">
          <div class="vp-product-gallery__frame ratio ratio-16x9 rounded-4 overflow-hidden">
            <img id="vp-main-img" src="<?= h($main) ?>" alt="<?= h((string) $p['nombre']) ?>" class="w-100 h-100 vp-product-gallery__img">
          </div>
          <?php if (count($gallery) > 1): ?>
            <div class="vp-product-gallery__thumbs d-flex gap-2 flex-wrap mt-3" role="tablist" aria-label="Miniaturas">
              <?php foreach ($gallery as $idx => $src): ?>
                <button type="button" class="vp-product-thumb <?= $idx === 0 ? 'is-active' : '' ?>" data-vp-img="<?= h($src) ?>" aria-label="Ver imagen <?= (int) ($idx + 1) ?>">
                  <img src="<?= h($src) ?>" alt="">
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="vp-product-aside">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="vp-pill"><?= h((string) $p['categoria_nombre']) ?></span>
            <span class="vp-pill vp-pill--muted"><?= h(disponibilidad_label((string) $p['disponibilidad'])) ?></span>
            <span class="vp-pill vp-pill--outline"><?= h(condicion_label((string) $p['estado_condicion'])) ?></span>
          </div>
          <h1 class="h2 fw-bold text-white mb-2 vp-product-title"><?= h((string) $p['nombre']) ?></h1>
          <div class="vp-product-meta text-white-50 mb-4">
            <?= h((string) $p['marca_nombre']) ?> · Modelo <?= h((string) $p['modelo']) ?> · Año <?= h((string) ($p['anio'] ?? '—')) ?>
          </div>
          <div class="vp-card vp-spec-card p-4 mb-3">
            <div class="row g-3 small">
              <div class="col-6">
                <div class="vp-spec-label">Ubicación</div>
                <div class="vp-spec-value"><?= h((string) $p['ubicacion']) ?></div>
              </div>
              <div class="col-6">
                <div class="vp-spec-label">Disponibilidad</div>
                <div class="vp-spec-value"><?= h(disponibilidad_label((string) $p['disponibilidad'])) ?></div>
              </div>
              <div class="col-12">
                <div class="vp-spec-label">Precio</div>
                <div class="vp-spec-price">
                  <?php if ((int) ($p['mostrar_precio'] ?? 0) === 1 && $p['precio'] !== null): ?>
                    <?= h(money_ve((float) $p['precio'])) ?>
                  <?php else: ?>
                    Consultar precio
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="d-grid gap-2">
            <?php if ($waNum !== ''): ?>
              <a class="btn vp-btn-gold btn-lg vp-btn-shine" href="<?= h($waHref) ?>" target="_blank" rel="noopener">WhatsApp</a>
            <?php endif; ?>
            <a class="btn vp-btn-outline btn-lg" href="<?= h(base_url('contacto')) ?>">Solicitar información</a>
          </div>
          <p class="text-white-50 small mt-3 mb-0">Operaciones de alto valor: agende inspección y validación documental con nuestro equipo comercial.</p>
        </div>
      </div>
    </div>

    <div class="row g-4 g-lg-5 mt-1 mt-lg-2">
      <div class="col-lg-7">
        <div class="vp-card vp-prose-card p-4 p-lg-5 h-100">
          <h2 class="h4 text-white fw-bold mb-3 d-flex align-items-center gap-2">Descripción</h2>
          <div class="vp-prose text-white-50"><?= nl2br(h((string) ($p['descripcion_completa'] ?? $p['descripcion_corta']))) ?></div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="vp-card vp-prose-card p-4 p-lg-5 h-100">
          <h2 class="h4 text-white fw-bold mb-3">Especificaciones técnicas</h2>
          <pre class="vp-spec-pre text-white-50 small mb-0"><?= h((string) ($p['especificaciones'] ?? '—')) ?></pre>
        </div>
      </div>
    </div>

    <?php if (count($related) > 0): ?>
      <div class="mt-5 pt-lg-2">
        <div class="d-flex align-items-end justify-content-between gap-3 mb-4">
          <h2 class="h3 fw-bold text-white mb-0">Relacionados</h2>
          <a class="small text-white-50 text-decoration-none" href="<?= h(base_url('catalogo?categoria=' . (int) $p['categoria_id'])) ?>">Ver categoría</a>
        </div>
        <div class="row g-4">
          <?php foreach ($related as $r): ?>
            <div class="col-6 col-md-6 col-lg-3">
              <a class="text-decoration-none d-block h-100" href="<?= h(base_url('producto/' . (int) $r['id'])) ?>">
                <article class="vp-card vp-product-card vp-product-card--compact h-100">
                  <div class="vp-product-card__media ratio ratio-4x3">
                    <img src="<?= h(media_url((string) $r['imagen_principal'])) ?>" alt="" loading="lazy">
                  </div>
                  <div class="vp-product-card__body p-3">
                    <div class="fw-bold text-white small vp-product-card__title"><?= h((string) $r['nombre']) ?></div>
                    <div class="small text-white-50"><?= h((string) $r['marca_nombre']) ?> · <?= h((string) $r['modelo']) ?></div>
                  </div>
                </article>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<script>
(() => {
  const main = document.getElementById('vp-main-img');
  document.querySelectorAll('.vp-product-thumb[data-vp-img]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!main) return;
      const src = btn.getAttribute('data-vp-img');
      if (src) main.src = src;
      document.querySelectorAll('.vp-product-thumb').forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
    });
  });
})();
</script>
