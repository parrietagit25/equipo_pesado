<?php
/** @var string $content */
/** @var string $title */
/** @var array<string,string> $config */
$c = $config ?? [];
$meta = $c['meta_descripcion'] ?? '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title ?? 'Catálogo') ?> — <?= h($c['empresa_nombre'] ?? 'Equipo Pesado') ?></title>
  <?php if ($meta !== ''): ?>
    <meta name="description" content="<?= h($meta) ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= h(base_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="vp-body d-flex flex-column min-vh-100">
  <?php require APP_PATH . '/views/partials/navbar.php'; ?>
  <main class="flex-grow-1">
    <?= $content ?>
  </main>
  <?php require APP_PATH . '/views/partials/footer.php'; ?>
  <?php require APP_PATH . '/views/partials/whatsapp.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= h(base_url('assets/js/app.js')) ?>"></script>
</body>
</html>
