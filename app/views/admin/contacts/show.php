<?php /** @var array<string,mixed> $row */ ?>
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Mensaje #<?= (int) $row['id'] ?></h1>
    <div class="text-secondary"><?= h((string) $row['creado_en']) ?></div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= h(base_url('admin/contactos')) ?>">Volver</a>
</div>

<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6">
        <div class="text-secondary small">Nombre</div>
        <div class="fw-semibold"><?= h((string) $row['nombre']) ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">Correo</div>
        <div class="fw-semibold"><a href="mailto:<?= h((string) $row['email']) ?>"><?= h((string) $row['email']) ?></a></div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">Teléfono</div>
        <div class="fw-semibold"><?= h((string) $row['telefono']) ?></div>
      </div>
      <div class="col-md-6">
        <div class="text-secondary small">IP</div>
        <div class="fw-semibold"><?= h((string) ($row['ip_origen'] ?? '')) ?></div>
      </div>
      <div class="col-12">
        <div class="text-secondary small">Asunto</div>
        <div class="fw-semibold"><?= h((string) $row['asunto']) ?></div>
      </div>
      <div class="col-12">
        <div class="text-secondary small">Mensaje</div>
        <div class="border rounded p-3 bg-light"><?= nl2br(h((string) $row['mensaje'])) ?></div>
      </div>
    </div>
  </div>
</div>

<form method="post" action="<?= h(base_url('admin/contactos/marcar-leido')) ?>" class="d-inline">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
  <button class="btn btn-outline-primary" type="submit">Marcar como leído</button>
</form>
