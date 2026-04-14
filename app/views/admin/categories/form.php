<?php
/** @var ?array<string,mixed> $row */
$isEdit = $row !== null;
$action = $isEdit ? base_url('admin/categorias/editar/' . (int) $row['id']) : base_url('admin/categorias/nuevo');
$r = $row ?? [];
?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0"><?= $isEdit ? 'Editar categoría' : 'Nueva categoría' ?></h1>
  </div>
  <a class="btn btn-outline-secondary" href="<?= h(base_url('admin/categorias')) ?>">Volver</a>
</div>

<form method="post" action="<?= h($action) ?>" class="card border-0 shadow-sm">
  <?= csrf_field() ?>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nombre</label>
        <input class="form-control" name="nombre" required maxlength="120" value="<?= h((string) ($r['nombre'] ?? '')) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Slug (opcional)</label>
        <input class="form-control" name="slug" maxlength="140" value="<?= h((string) ($r['slug'] ?? '')) ?>" placeholder="auto si vacío">
      </div>
      <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea class="form-control" name="descripcion" rows="4"><?= h((string) ($r['descripcion'] ?? '')) ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Orden</label>
        <input class="form-control" type="number" name="orden" value="<?= h((string) ($r['orden'] ?? '0')) ?>">
      </div>
      <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="activo" id="activo" <?= !isset($r['activo']) || !empty($r['activo']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="activo">Activa</label>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer bg-white d-flex gap-2">
    <button class="btn btn-primary" type="submit">Guardar</button>
    <a class="btn btn-outline-secondary" href="<?= h(base_url('admin/categorias')) ?>">Cancelar</a>
  </div>
</form>
