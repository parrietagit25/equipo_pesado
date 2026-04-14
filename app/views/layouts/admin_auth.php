<?php
/** @var string $content */
/** @var string $title */
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title ?? 'Acceso') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= h(base_url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="vp-body">
  <div class="min-vh-100 d-flex align-items-center py-5">
    <div class="container" style="max-width: 460px;">
      <?= $content ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
