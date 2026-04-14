<?php
/** @var array<string,string> $config */
/** @var list<array<string,mixed>> $featured */
/** @var list<array<string,mixed>> $categories */
$c = $config;
$banner = trim((string) ($c['banner_hero_ruta'] ?? ''));
$waNum = preg_replace('/\D+/', '', (string) ($c['whatsapp_numero'] ?? ''));
$waMsg = rawurlencode((string) ($c['whatsapp_mensaje'] ?? 'Hola, quiero información.'));
$waHref = $waNum !== '' ? ('https://wa.me/' . $waNum . '?text=' . $waMsg) : '#';
?>
<section class="vp-hero vp-hero--tall">
  <?php if ($banner !== ''): ?>
    <div class="vp-hero__bg" style="background-image:url('<?= h(media_url($banner)) ?>');"></div>
    <div class="vp-hero__overlay"></div>
  <?php else: ?>
    <div class="vp-hero__bg" style="background-image:url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1600&q=80');"></div>
    <div class="vp-hero__overlay"></div>
  <?php endif; ?>
  <div class="vp-hero__grid" aria-hidden="true"></div>
  <div class="container py-5 py-lg-6 vp-hero__content">
    <div class="row align-items-stretch g-4 g-xl-5">
      <div class="col-lg-7 d-flex flex-column justify-content-center">
        <div class="vp-kicker mb-3">Transporte y maquinaria de alto valor</div>
        <h1 class="vp-hero-title display-5 fw-bold text-white mb-3"><?= h($c['hero_titulo'] ?? 'Soluciones en equipo pesado') ?></h1>
        <p class="vp-hero-lead lead text-white-50 mb-4"><?= h($c['hero_subtitulo'] ?? '') ?></p>
        <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-3">
          <a class="btn vp-btn-gold btn-lg px-4 vp-btn-shine" href="<?= h(base_url('catalogo')) ?>"><?= h($c['hero_boton_catalogo'] ?? 'Ver catálogo') ?></a>
          <?php if ($waNum !== ''): ?>
            <a class="btn vp-btn-outline btn-lg px-4" href="<?= h($waHref) ?>" target="_blank" rel="noopener"><?= h($c['hero_boton_whatsapp'] ?? 'WhatsApp') ?></a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="vp-card vp-hero-card h-100 p-4 p-lg-5">
          <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
              <div class="vp-hero-card__eyebrow text-white-50 small text-uppercase">Inventario curado</div>
              <div class="vp-hero-card__title fs-4 fw-bold text-white mt-1">Inspección y transparencia</div>
            </div>
            <span class="vp-pill vp-pill--accent">Asesoría</span>
          </div>
          <hr class="vp-hero-card__rule">
          <ul class="vp-hero-card__list text-white-50 small mb-0 ps-3">
            <li class="mb-2">Documentación y trazabilidad del equipo</li>
            <li class="mb-2">Negociación directa con especialistas</li>
            <li>Ideal para proyectos industriales y logística pesada</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 vp-section">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-1">
      <div>
        <div class="vp-kicker mb-2">Destacados</div>
        <h2 class="h1 fw-bold text-white vp-section-title mb-0">Equipos seleccionados</h2>
      </div>
      <a class="btn vp-btn-outline px-4" href="<?= h(base_url('catalogo')) ?>">Ver catálogo completo</a>
    </div>
    <div class="row g-4 g-lg-5">
      <?php foreach ($featured as $p): ?>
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
              <h3 class="h5 text-white fw-bold vp-product-card__title"><?= h((string) $p['nombre']) ?></h3>
              <div class="vp-product-meta text-white-50 small mb-3"><?= h((string) $p['marca_nombre']) ?> · <?= h((string) $p['modelo']) ?> · <?= h((string) ($p['anio'] ?? '')) ?></div>
              <div class="mt-auto d-grid gap-2">
                <a class="btn vp-btn-gold btn-sm vp-btn-shine" href="<?= h(base_url('producto/' . (int) $p['id'])) ?>">Ver detalle</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
      <?php if (count($featured) === 0): ?>
        <div class="col-12 text-white-50">Aún no hay productos destacados.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="py-5 border-top border-secondary border-opacity-25 vp-section">
  <div class="container">
    <div class="vp-kicker mb-2">Categorías</div>
    <h2 class="h1 fw-bold text-white mb-4 vp-section-title">Tipos de equipos</h2>
    <div class="row g-3 g-md-4">
      <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-lg-4 col-xl-2">
          <a class="text-decoration-none vp-cat-tile-link" href="<?= h(base_url('catalogo?categoria=' . (int) $cat['id'])) ?>">
            <div class="vp-card vp-cat-tile p-4 text-center h-100">
              <div class="vp-cat-tile__name fw-bold text-white"><?= h((string) $cat['nombre']) ?></div>
              <div class="vp-cat-tile__hint small text-white-50 mt-2">Ver equipos</div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="py-5 vp-section">
  <div class="container">
    <div class="vp-kicker mb-2">Por qué nosotros</div>
    <h2 class="h1 fw-bold text-white mb-4 vp-section-title">Ventajas comerciales</h2>
    <div class="row g-4">
      <?php
      $items = [
        ['title' => 'Cierre asistido', 'text' => 'Acompañamiento en inspección, documentación y coordinación logística.'],
        ['title' => 'Equipos de alto valor', 'text' => 'Inventario orientado a industria, energía y transporte especial.'],
        ['title' => 'Respuesta rápida', 'text' => 'Canales directos para cotización, reserva y negociación comercial.'],
        ['title' => 'Transparencia', 'text' => 'Fichas técnicas claras, estado del activo y disponibilidad visible.'],
      ];
      foreach ($items as $it): ?>
        <div class="col-md-6 col-lg-3">
          <div class="vp-card p-4 h-100">
            <div class="vp-feature-icon mb-3">✓</div>
            <div class="fw-bold text-white mb-2"><?= h($it['title']) ?></div>
            <div class="text-white-50 small"><?= h($it['text']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="py-5 border-top border-secondary border-opacity-25 vp-section">
  <div class="container">
    <div class="vp-kicker mb-2">Referencias</div>
    <h2 class="h1 fw-bold text-white mb-4 vp-section-title">Testimonios</h2>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="vp-testimonial p-4 h-100">
          <div class="text-white-50 small mb-3">“Cerramos una cama baja para un proyecto eléctrico. Proceso serio y rápido.”</div>
          <div class="fw-bold text-white">Ing. R. Salazar</div>
          <div class="small text-white-50">Logística industrial (demo)</div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="vp-testimonial p-4 h-100">
          <div class="text-white-50 small mb-3">“Buen nivel de detalle en la ficha técnica y visita guiada al patio.”</div>
          <div class="fw-bold text-white">Mantenimiento Orion</div>
          <div class="small text-white-50">Servicios mineros (demo)</div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="vp-testimonial p-4 h-100">
          <div class="text-white-50 small mb-3">“Nos ayudaron a dimensionar transporte especial sin improvisaciones.”</div>
          <div class="fw-bold text-white">Proyectos Kappa</div>
          <div class="small text-white-50">Energía (demo)</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 vp-section">
  <div class="container">
    <div class="vp-cta-banner vp-card p-4 p-md-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
      <div>
        <div class="h3 fw-bold text-white mb-2">¿Listo para cotizar?</div>
        <div class="text-white-50 mb-0">Hable con un asesor comercial y reciba opciones alineadas a su operación.</div>
      </div>
      <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-3 flex-shrink-0">
        <a class="btn vp-btn-gold btn-lg px-4 vp-btn-shine" href="<?= h(base_url('contacto')) ?>">Formulario de contacto</a>
        <?php if ($waNum !== ''): ?>
          <a class="btn vp-btn-outline btn-lg px-4" href="<?= h($waHref) ?>" target="_blank" rel="noopener">WhatsApp</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
