<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Dashboard</h1>
    <div class="text-secondary">Resumen operativo del catálogo</div>
  </div>
</div>
<?php if (!empty($flash_ok)): ?><div class="alert alert-success"><?= h((string) $flash_ok) ?></div><?php endif; ?>
<?php if (!empty($flash_err)): ?><div class="alert alert-danger"><?= h((string) $flash_err) ?></div><?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="text-secondary small">Productos</div>
        <div class="display-6 fw-bold"><?= (int) $stats['productos'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="text-secondary small">Activos</div>
        <div class="display-6 fw-bold"><?= (int) $stats['productos_activos'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="text-secondary small">Categorías / Marcas</div>
        <div class="fs-3 fw-bold"><?= (int) $stats['categorias'] ?> / <?= (int) $stats['marcas'] ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="text-secondary small">Mensajes sin leer</div>
        <div class="display-6 fw-bold"><?= (int) $stats['mensajes'] ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white fw-semibold">Últimos productos (admin)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Activo</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recent as $r): ?>
          <tr>
            <td><?= (int) $r['id'] ?></td>
            <td><?= h((string) $r['nombre']) ?></td>
            <td><?= (int) $r['activo'] ? 'Sí' : 'No' ?></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= h(base_url('admin/productos/editar/' . (int) $r['id'])) ?>">Editar</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
