<?php
/** @var array<string,string> $config */
/** @var list<array<string,mixed>> $rows */
/** @var list<array<string,mixed>> $categories */
/** @var list<array<string,mixed>> $brands */
/** @var array<string,mixed> $filters */
/** @var int $total */
/** @var int $page */
/** @var int $pages */
$c = $config;
$f = $filters;
$waNum = preg_replace('/\D+/', '', (string) ($c['whatsapp_numero'] ?? ''));
$waMsg = rawurlencode((string) ($c['whatsapp_mensaje'] ?? 'Hola, quiero información sobre un equipo.'));
$waHref = $waNum !== '' ? ('https://wa.me/' . $waNum . '?text=' . $waMsg) : '#';
?>
<section class="vp-page-head py-5 border-bottom border-secondary border-opacity-25">
  <div class="container position-relative">
    <div class="vp-page-head__accent" aria-hidden="true"></div>
    <div class="vp-kicker mb-2">Catálogo</div>
    <h1 class="h1 fw-bold text-white mb-2 vp-section-title vp-page-head__title">Equipos disponibles</h1>
    <p class="vp-page-head__lead text-white-50 mb-0 col-lg-10">Filtre por categoría, marca, condición y disponibilidad. La compra se concreta por contacto directo con asesores comerciales.</p>
  </div>
</section>

<section class="py-4 py-lg-5">
  <div class="container">
    <div class="vp-filter-panel">
      <div class="vp-filter-panel__head d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div class="fw-semibold text-white">Refinar inventario</div>
        <div class="vp-filter-count text-white-50 small"><?= (int) $total ?> resultado(s)</div>
      </div>
      <form class="row g-3 g-lg-2 align-items-end" method="get" action="<?= h(base_url('catalogo')) ?>" data-auto-submit="change">
      <div class="col-lg-4">
        <label class="form-label vp-form-label">Buscar</label>
        <input class="form-control vp-form-control" type="search" name="q" value="<?= h((string) $f['q']) ?>" placeholder="Nombre, modelo, código…" autocomplete="off">
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="form-label vp-form-label">Categoría</label>
        <select class="form-select vp-form-select" name="categoria">
          <option value="0">Todas</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $f['categoria'] === (int) $cat['id'] ? 'selected' : '' ?>><?= h((string) $cat['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="form-label vp-form-label">Marca</label>
        <select class="form-select vp-form-select" name="marca">
          <option value="0">Todas</option>
          <?php foreach ($brands as $b): ?>
            <option value="<?= (int) $b['id'] ?>" <?= (int) $f['marca'] === (int) $b['id'] ? 'selected' : '' ?>><?= h((string) $b['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="form-label vp-form-label">Condición</label>
        <select class="form-select vp-form-select" name="estado">
          <option value="">Todas</option>
          <?php foreach (['nuevo','semi_nuevo','usado','reacondicionado'] as $e): ?>
            <option value="<?= h($e) ?>" <?= (string) $f['estado'] === $e ? 'selected' : '' ?>><?= h(condicion_label($e)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 col-lg-2">
        <label class="form-label vp-form-label">Disponibilidad</label>
        <select class="form-select vp-form-select" name="disponibilidad">
          <option value="">Todas</option>
          <?php foreach (['disponible','reservado','vendido','en_negociacion','proximamente'] as $d0): ?>
            <option value="<?= h($d0) ?>" <?= (string) $f['disponibilidad'] === $d0 ? 'selected' : '' ?>><?= h(disponibilidad_label($d0)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-lg-12 d-flex flex-wrap gap-2 align-items-center pt-1">
        <button class="btn vp-btn-gold vp-btn-shine" type="submit">Aplicar filtros</button>
        <a class="btn vp-btn-ghost" href="<?= h(base_url('catalogo')) ?>">Limpiar</a>
      </div>
    </form>
    </div>
  </div>
</section>

<section class="pb-5 pb-lg-6 vp-section">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <?php foreach ($rows as $p): ?>
        <div class="col-md-6 col-lg-4">
          <article class="vp-card vp-product-card h-100 d-flex flex-column">
            <a class="vp-product-card__media ratio ratio-4x3" href="<?= h(base_url('producto/' . (int) $p['id'])) ?>">
              <img src="<?= h(media_url((string) $p['imagen_principal'])) ?>" alt="<?= h((string) $p['nombre']) ?>" loading="lazy">
            </a>
            <div class="vp-product-card__body p-4 flex-grow-1 d-flex flex-column">
              <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="vp-pill"><?= h((string) $p['categoria_nombre']) ?></span>
                <span class="vp-pill vp-pill--muted"><?= h(disponibilidad_label((string) $p['disponibilidad'])) ?></span>
              </div>
              <h2 class="h5 text-white fw-bold vp-product-card__title"><?= h((string) $p['nombre']) ?></h2>
              <div class="vp-product-meta text-white-50 small mb-2">
                <?= h((string) $p['marca_nombre']) ?> · <?= h((string) $p['modelo']) ?> · Año <?= h((string) ($p['anio'] ?? '—')) ?>
              </div>
              <p class="vp-product-excerpt text-white-50 small mb-3"><?= h((string) $p['descripcion_corta']) ?></p>
              <div class="vp-product-loc small text-white-50 mb-3">
                <span class="text-white-50">Ubicación</span>
                <span class="text-white ms-1"><?= h((string) $p['ubicacion']) ?></span>
              </div>
              <div class="mb-3">
                <?php if ((int) ($p['mostrar_precio'] ?? 0) === 1 && $p['precio'] !== null): ?>
                  <div class="vp-price"><?= h(money_ve((float) $p['precio'])) ?></div>
                <?php else: ?>
                  <span class="vp-pill vp-pill--price">Consultar precio</span>
                <?php endif; ?>
              </div>
              <div class="mt-auto d-grid gap-2">
                <a class="btn vp-btn-gold btn-sm vp-btn-shine" href="<?= h(base_url('producto/' . (int) $p['id'])) ?>">Ver detalle</a>
                <?php if ($waNum !== ''): ?>
                  <a class="btn vp-btn-outline btn-sm" href="<?= h($waHref) ?>" target="_blank" rel="noopener">Contactar</a>
                <?php else: ?>
                  <a class="btn vp-btn-outline btn-sm" href="<?= h(base_url('contacto')) ?>">Contactar</a>
                <?php endif; ?>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-5 d-flex justify-content-center" aria-label="Paginación">
        <ul class="pagination vp-pagination mb-0">
          <?php
          $qs = $_GET;
          for ($i = 1; $i <= $pages; $i++):
            $qs['p'] = (string) $i;
            $href = base_url('catalogo?' . http_build_query($qs));
            ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= h($href) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>

    <?php if (count($rows) === 0): ?>
      <div class="vp-empty-state text-center text-white-50 py-5 px-3">
        <div class="fw-semibold text-white mb-2">Sin resultados</div>
        <div class="small">Pruebe ampliando filtros o use el buscador con términos más generales.</div>
      </div>
    <?php endif; ?>
  </div>
</section>
