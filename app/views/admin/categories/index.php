<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Categorías</h1>
    <div class="text-secondary">CRUD + activación</div>
  </div>
  <a class="btn btn-primary" href="<?= h(base_url('admin/categorias/nuevo')) ?>">Nueva</a>
</div>
<?php if (!empty($flash_ok)): ?><div class="alert alert-success"><?= h((string) $flash_ok) ?></div><?php endif; ?>
<?php if (!empty($flash_err)): ?><div class="alert alert-danger"><?= h((string) $flash_err) ?></div><?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Slug</th>
          <th>Activo</th>
          <th>Orden</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int) $r['id'] ?></td>
            <td><?= h((string) $r['nombre']) ?></td>
            <td><code><?= h((string) $r['slug']) ?></code></td>
            <td><?= (int) $r['activo'] ? 'Sí' : 'No' ?></td>
            <td><?= (int) $r['orden'] ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?= h(base_url('admin/categorias/editar/' . (int) $r['id'])) ?>">Editar</a>
              <form class="d-inline" method="post" action="<?= h(base_url('admin/categorias/eliminar/' . (int) $r['id'])) ?>" onsubmit="return confirm('¿Eliminar categoría?');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
