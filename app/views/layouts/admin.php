<?php
/** @var string $content */
/** @var string $title */
/** @var array<string,string> $config */
$c = $config ?? [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — <?= h($title ?? 'Panel') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= h(base_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="vp-admin">
  <div class="d-flex">
    <?php require APP_PATH . '/views/partials/admin_sidebar.php'; ?>
    <div class="vp-admin-content p-3 p-md-4">
      <?= $content ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
