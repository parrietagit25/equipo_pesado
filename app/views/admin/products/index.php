<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Productos</h1>
    <div class="text-secondary">CRUD completo, destacados y disponibilidad</div>
  </div>
  <a class="btn btn-primary" href="<?= h(base_url('admin/productos/nuevo')) ?>">Nuevo</a>
</div>
<?php if (!empty($flash_ok)): ?><div class="alert alert-success"><?= h((string) $flash_ok) ?></div><?php endif; ?>
<?php if (!empty($flash_err)): ?><div class="alert alert-danger"><?= h((string) $flash_err) ?></div><?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Imagen</th>
          <th>Nombre</th>
          <th>Categoría</th>
          <th>Marca</th>
          <th>Dest.</th>
          <th>Activo</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int) $r['id'] ?></td>
            <td style="width:84px">
              <img src="<?= h(media_url((string) $r['imagen_principal'])) ?>" alt="" style="width:72px;height:48px;object-fit:cover;border-radius:8px;">
            </td>
            <td><?= h((string) $r['nombre']) ?></td>
            <td><?= h((string) $r['categoria_nombre']) ?></td>
            <td><?= h((string) $r['marca_nombre']) ?></td>
            <td><?= (int) $r['destacado'] ? 'Sí' : 'No' ?></td>
            <td><?= (int) $r['activo'] ? 'Sí' : 'No' ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?= h(base_url('admin/productos/editar/' . (int) $r['id'])) ?>">Editar</a>
              <form class="d-inline" method="post" action="<?= h(base_url('admin/productos/eliminar/' . (int) $r['id'])) ?>" onsubmit="return confirm('¿Eliminar producto?');">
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
