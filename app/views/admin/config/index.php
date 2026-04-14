<?php /** @var array<string,string> $config */ $c = $config; ?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Configuración</h1>
    <div class="text-secondary">Empresa, contacto, hero, redes, WhatsApp, logo y banner</div>
  </div>
</div>
<?php if (!empty($flash_ok)): ?><div class="alert alert-success"><?= h((string) $flash_ok) ?></div><?php endif; ?>
<?php if (!empty($flash_err)): ?><div class="alert alert-danger"><?= h((string) $flash_err) ?></div><?php endif; ?>

<form method="post" action="<?= h(base_url('admin/configuracion')) ?>" enctype="multipart/form-data" class="card border-0 shadow-sm">
  <?= csrf_field() ?>
  <div class="card-body">
    <h2 class="h5 fw-bold mb-3">Identidad</h2>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nombre de la empresa</label>
        <input class="form-control" name="empresa_nombre" value="<?= h($c['empresa_nombre'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Tagline</label>
        <input class="form-control" name="empresa_tagline" value="<?= h($c['empresa_tagline'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Logo (archivo)</label>
        <input class="form-control" type="file" name="logo" accept="image/*">
        <?php if (!empty($c['logo_ruta'])): ?>
          <div class="form-text">Actual: <a target="_blank" href="<?= h(media_url($c['logo_ruta'])) ?>">ver</a></div>
        <?php endif; ?>
      </div>
      <div class="col-md-6">
        <label class="form-label">Banner hero (archivo)</label>
        <input class="form-control" type="file" name="banner_hero" accept="image/*">
        <?php if (!empty($c['banner_hero_ruta'])): ?>
          <div class="form-text">Actual: <a target="_blank" href="<?= h(media_url($c['banner_hero_ruta'])) ?>">ver</a></div>
        <?php endif; ?>
      </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold mb-3">Contacto y WhatsApp</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Teléfono</label>
        <input class="form-control" name="telefono" value="<?= h($c['telefono'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">WhatsApp (solo números, incl. país)</label>
        <input class="form-control" name="whatsapp_numero" value="<?= h($c['whatsapp_numero'] ?? '') ?>" placeholder="58412...">
      </div>
      <div class="col-md-4">
        <label class="form-label">Correo</label>
        <input class="form-control" name="email" value="<?= h($c['email'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Mensaje predefinido WhatsApp</label>
        <textarea class="form-control" name="whatsapp_mensaje" rows="2"><?= h($c['whatsapp_mensaje'] ?? '') ?></textarea>
      </div>
      <div class="col-12">
        <label class="form-label">Dirección</label>
        <textarea class="form-control" name="direccion" rows="2"><?= h($c['direccion'] ?? '') ?></textarea>
      </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold mb-3">Hero (inicio)</h2>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label">Título</label>
        <input class="form-control" name="hero_titulo" value="<?= h($c['hero_titulo'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Subtítulo</label>
        <textarea class="form-control" name="hero_subtitulo" rows="3"><?= h($c['hero_subtitulo'] ?? '') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Texto botón catálogo</label>
        <input class="form-control" name="hero_boton_catalogo" value="<?= h($c['hero_boton_catalogo'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Texto botón WhatsApp</label>
        <input class="form-control" name="hero_boton_whatsapp" value="<?= h($c['hero_boton_whatsapp'] ?? '') ?>">
      </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold mb-3">Redes y SEO</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Facebook URL</label>
        <input class="form-control" name="facebook" value="<?= h($c['facebook'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Instagram URL</label>
        <input class="form-control" name="instagram" value="<?= h($c['instagram'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">LinkedIn URL</label>
        <input class="form-control" name="linkedin" value="<?= h($c['linkedin'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Meta descripción</label>
        <textarea class="form-control" name="meta_descripcion" rows="2"><?= h($c['meta_descripcion'] ?? '') ?></textarea>
      </div>
    </div>

    <hr class="my-4">
    <h2 class="h5 fw-bold mb-3">Mapa (contacto)</h2>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label">HTML embebido (iframe)</label>
        <textarea class="form-control" name="mapa_embed" rows="4" placeholder='<iframe ...></iframe>'><?= h($c['mapa_embed'] ?? '') ?></textarea>
        <div class="form-text">Se renderiza en la página de contacto (contenido confiable solo desde administración).</div>
      </div>
    </div>
  </div>
  <div class="card-footer bg-white">
    <button class="btn btn-primary" type="submit">Guardar cambios</button>
  </div>
</form>
