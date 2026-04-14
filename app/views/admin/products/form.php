<?php
/** @var ?array<string,mixed> $product */
/** @var list<array<string,mixed>> $images */
/** @var list<array<string,mixed>> $categories */
/** @var list<array<string,mixed>> $brands */
$isEdit = $product !== null;
$action = $isEdit
    ? base_url('admin/productos/editar/' . (int) $product['id'])
    : base_url('admin/productos/nuevo');
$p = $product ?? [];
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0"><?= $isEdit ? 'Editar producto' : 'Nuevo producto' ?></h1>
    <div class="text-secondary">Información comercial y técnica</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= h(base_url('admin/productos')) ?>">Volver</a>
</div>

<form method="post" action="<?= h($action) ?>" enctype="multipart/form-data" class="card border-0 shadow-sm">
  <?= csrf_field() ?>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-lg-8">
        <label class="form-label">Nombre</label>
        <input class="form-control" name="nombre" required maxlength="200" value="<?= h((string) ($p['nombre'] ?? '')) ?>">
      </div>
      <div class="col-lg-4">
        <label class="form-label">Código interno (opcional)</label>
        <input class="form-control" name="codigo_interno" maxlength="64" value="<?= h((string) ($p['codigo_interno'] ?? '')) ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Categoría</label>
        <select class="form-select" name="categoria_id" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (int) ($p['categoria_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= h((string) $c['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Marca</label>
        <select class="form-select" name="marca_id" required>
          <?php foreach ($brands as $b): ?>
            <option value="<?= (int) $b['id'] ?>" <?= (int) ($p['marca_id'] ?? 0) === (int) $b['id'] ? 'selected' : '' ?>><?= h((string) $b['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Modelo</label>
        <input class="form-control" name="modelo" maxlength="120" value="<?= h((string) ($p['modelo'] ?? '')) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Año</label>
        <input class="form-control" name="anio" type="number" min="1970" max="2100" value="<?= h((string) ($p['anio'] ?? '')) ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Condición</label>
        <select class="form-select" name="estado_condicion">
          <?php foreach (['nuevo','semi_nuevo','usado','reacondicionado'] as $e): ?>
            <option value="<?= h($e) ?>" <?= ((string) ($p['estado_condicion'] ?? 'usado')) === $e ? 'selected' : '' ?>><?= h(condicion_label($e)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Disponibilidad</label>
        <select class="form-select" name="disponibilidad">
          <?php foreach (['disponible','reservado','vendido','en_negociacion','proximamente'] as $d): ?>
            <option value="<?= h($d) ?>" <?= ((string) ($p['disponibilidad'] ?? 'disponible')) === $d ? 'selected' : '' ?>><?= h(disponibilidad_label($d)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Precio (opcional)</label>
        <input class="form-control" name="precio" type="number" step="0.01" value="<?= isset($p['precio']) && $p['precio'] !== null ? h((string) $p['precio']) : '' ?>">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="mostrar_precio" id="mostrar_precio" <?= !empty($p['mostrar_precio']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="mostrar_precio">Mostrar precio</label>
        </div>
      </div>

      <div class="col-12">
        <label class="form-label">Ubicación</label>
        <input class="form-control" name="ubicacion" maxlength="200" value="<?= h((string) ($p['ubicacion'] ?? '')) ?>">
      </div>

      <div class="col-12">
        <label class="form-label">Descripción corta</label>
        <input class="form-control" name="descripcion_corta" maxlength="500" value="<?= h((string) ($p['descripcion_corta'] ?? '')) ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Descripción completa</label>
        <textarea class="form-control" name="descripcion_completa" rows="6"><?= h((string) ($p['descripcion_completa'] ?? '')) ?></textarea>
      </div>
      <div class="col-12">
        <label class="form-label">Especificaciones técnicas</label>
        <textarea class="form-control" name="especificaciones" rows="8" placeholder="Una línea por ítem"><?= h((string) ($p['especificaciones'] ?? '')) ?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label">Imagen principal (archivo)</label>
        <input class="form-control" type="file" name="imagen_principal" accept="image/*">
        <div class="form-text">Si no sube archivo, puede pegar URL abajo.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label">URL imagen principal (opcional)</label>
        <input class="form-control" name="imagen_principal_url" value="<?= h((string) ($p['imagen_principal'] ?? '')) ?>" placeholder="https://...">
      </div>

      <div class="col-12">
        <label class="form-label">Galería (agregar imágenes)</label>
        <input class="form-control" type="file" name="galeria[]" accept="image/*" multiple>
        <div class="form-text">Opcional. Tras crear el producto también puede ampliar la galería editándolo.</div>
      </div>

      <div class="col-md-4">
        <label class="form-label">Orden visualización</label>
        <input class="form-control" name="orden_visualizacion" type="number" value="<?= h((string) ($p['orden_visualizacion'] ?? '0')) ?>">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="destacado" id="destacado" <?= !empty($p['destacado']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="destacado">Destacado</label>
        </div>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="activo" id="activo" <?= !isset($p['activo']) || !empty($p['activo']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="activo">Activo (visible en web)</label>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer bg-white d-flex gap-2">
    <button class="btn btn-primary" type="submit">Guardar</button>
    <a class="btn btn-outline-secondary" href="<?= h(base_url('admin/productos')) ?>">Cancelar</a>
  </div>
</form>

<?php if ($isEdit): ?>
  <div class="card border-0 shadow-sm mt-3">
    <div class="card-body">
      <div class="fw-semibold mb-3">Imágenes actuales de la galería</div>
      <div class="row g-2">
        <?php foreach ($images as $im): ?>
          <div class="col-6 col-md-3">
            <div class="border rounded overflow-hidden h-100 d-flex flex-column">
              <div class="ratio ratio-4x3">
                <img src="<?= h(media_url((string) $im['ruta'])) ?>" alt="" class="w-100 h-100" style="object-fit:cover;">
              </div>
              <form method="post" action="<?= h(base_url('admin/productos/eliminar-imagen/' . (int) $im['id'])) ?>" class="p-2 mt-auto" onsubmit="return confirm('¿Eliminar imagen?');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger w-100" type="submit">Eliminar</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (count($images) === 0): ?>
          <div class="text-secondary small">Sin galería adicional.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>
