<?php
/** @var array<string,string> $config */
/** @var ?string $error */
/** @var ?string $success */
$c = $config;
$waNum = preg_replace('/\D+/', '', (string) ($c['whatsapp_numero'] ?? ''));
$waMsg = rawurlencode((string) ($c['whatsapp_mensaje'] ?? 'Hola, quiero una cotización.'));
$waHref = $waNum !== '' ? ('https://wa.me/' . $waNum . '?text=' . $waMsg) : '#';
$map = trim((string) ($c['mapa_embed'] ?? ''));
?>
<section class="vp-page-head py-5 border-bottom border-secondary border-opacity-25">
  <div class="container position-relative">
    <div class="vp-page-head__accent" aria-hidden="true"></div>
    <div class="vp-kicker mb-2">Contacto</div>
    <h1 class="h1 fw-bold text-white mb-2 vp-section-title vp-page-head__title">Cotización y negociación</h1>
    <p class="vp-page-head__lead text-white-50 mb-0 col-lg-10">Envíenos su consulta o escríbanos por WhatsApp. Respondemos con prioridad comercial.</p>
  </div>
</section>

<section class="py-5 vp-section">
  <div class="container">
    <?php if (!empty($error)): ?>
      <div class="alert alert-warning vp-alert mb-4"><?= h((string) $error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="alert alert-success vp-alert mb-4"><?= h((string) $success) ?></div>
    <?php endif; ?>

    <div class="row g-4 g-lg-5">
      <div class="col-lg-7">
        <div class="vp-card vp-contact-card p-4 p-lg-5 h-100">
          <h2 class="h4 text-white fw-bold mb-4">Formulario</h2>
          <form method="post" action="<?= h(base_url('contacto')) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label vp-form-label">Nombre</label>
                <input class="form-control vp-form-control" name="nombre" required maxlength="120">
              </div>
              <div class="col-md-6">
                <label class="form-label vp-form-label">Correo</label>
                <input class="form-control vp-form-control" type="email" name="email" required maxlength="190">
              </div>
              <div class="col-md-6">
                <label class="form-label vp-form-label">Teléfono</label>
                <input class="form-control vp-form-control" name="telefono" maxlength="40">
              </div>
              <div class="col-md-6">
                <label class="form-label vp-form-label">Asunto</label>
                <input class="form-control vp-form-control" name="asunto" maxlength="200" placeholder="Cotización / visita / equipo">
              </div>
              <div class="col-12">
                <label class="form-label vp-form-label">Mensaje</label>
                <textarea class="form-control vp-form-control" name="mensaje" rows="6" required></textarea>
              </div>
              <div class="col-12 d-flex flex-wrap gap-2 pt-1">
                <button class="btn vp-btn-gold vp-btn-shine px-4" type="submit">Enviar</button>
                <a class="btn vp-btn-ghost" href="<?= h(base_url('catalogo')) ?>">Volver al catálogo</a>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="vp-card vp-aside-card p-4 p-lg-5 mb-4">
          <h2 class="h4 text-white fw-bold mb-4">Datos directos</h2>
          <div class="vp-aside-row mb-3">
            <div class="vp-aside-label">Teléfono</div>
            <div class="text-white"><?= h($c['telefono'] ?? '') ?></div>
          </div>
          <div class="vp-aside-row mb-3">
            <div class="vp-aside-label">Correo</div>
            <div class="text-white text-break"><?= h($c['email'] ?? '') ?></div>
          </div>
          <div class="vp-aside-row mb-4">
            <div class="vp-aside-label">Dirección</div>
            <div class="text-white-50 small"><?= h($c['direccion'] ?? '') ?></div>
          </div>
          <?php if ($waNum !== ''): ?>
            <a class="btn vp-btn-gold w-100 mb-2 vp-btn-shine" href="<?= h($waHref) ?>" target="_blank" rel="noopener">Abrir WhatsApp</a>
          <?php endif; ?>
          <a class="btn vp-btn-outline w-100" href="<?= h(base_url('catalogo')) ?>">Consulta comercial (catálogo)</a>
        </div>

        <?php if ($map !== ''): ?>
          <div class="vp-card vp-map-card p-2">
            <div class="rounded-4 overflow-hidden vp-map-frame">
              <?= $map ?>
            </div>
          </div>
        <?php else: ?>
          <div class="vp-card p-4 text-white-50 small vp-map-placeholder">
            Puede incrustar un mapa desde el panel administrativo (Configuración → mapa embebido).
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
