<?php
$base = (str_contains($_SERVER['PHP_SELF'] ?? '', '/visitor/') || str_contains($_SERVER['PHP_SELF'] ?? '', '/slideshow/'))
    ? '../'
    : '';
$visitor = current_visitor();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle ?? 'SnapWall · Shared Visitor Gallery') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= $base ?>index.php">
    <span class="brand-mark" aria-hidden="true">◈</span>
    <span class="brand-text">snap<strong>wall</strong></span>
  </a>
  <nav aria-label="Primary navigation">
    <a href="<?= $base ?>index.php#how-it-works">How it works</a>
    <a href="<?= $base ?>slideshow/display.php" target="_blank">TV Display ↗</a>
    <?php if ($visitor): ?>
      <a href="<?= $base ?>visitor/my_photos.php">My gallery</a>
    <?php endif; ?>
    <a class="nav-cta" href="<?= $base ?>visitor/register.php">Check in &amp; share</a>
  </nav>
</header>
<main class="site-main">
<?php if ($flash = get_flash()): ?>
  <div class="flash-wrap">
    <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
  </div>
<?php endif; ?>
