<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
  <div>
    <h1 class="h3 fw-bold mb-0">Mensajes</h1>
    <div class="text-secondary">Consultas recibidas desde el formulario público</div>
  </div>
</div>
<?php if (!empty($flash_ok)): ?><div class="alert alert-success"><?= h((string) $flash_ok) ?></div><?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Fecha</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Asunto</th>
          <th>Estado</th>
          <th class="text-end"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr class="<?= empty($r['leido']) ? 'table-warning' : '' ?>">
            <td><?= (int) $r['id'] ?></td>
            <td class="small"><?= h((string) $r['creado_en']) ?></td>
            <td><?= h((string) $r['nombre']) ?></td>
            <td><?= h((string) $r['email']) ?></td>
            <td><?= h((string) $r['asunto']) ?></td>
            <td><?= !empty($r['leido']) ? 'Leído' : 'Nuevo' ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?= h(base_url('admin/contactos/ver/' . (int) $r['id'])) ?>">Abrir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
