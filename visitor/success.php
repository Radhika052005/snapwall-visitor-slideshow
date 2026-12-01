<?php
require_once __DIR__ . '/../includes/functions.php';

$visitor = current_visitor();
if (!$visitor) {
    redirect('register.php');
}

$pageTitle = 'Published · SnapWall';
$count = max(0, (int)($_GET['count'] ?? 0));
require_once __DIR__ . '/../includes/header.php';
?>
<div class="success-wrap">
  <div class="success-icon">✓</div>
  <span class="eyebrow">NOW IN THE QUEUE</span>
  <h1>Thank you, <?= h($visitor['full_name']) ?>!</h1>
  <p><?= $count ?> new photo(s) joined the SnapWall slideshow. Each photo plays for 8 seconds on the display screen.</p>
  <div class="success-actions">
    <a class="btn btn-primary" href="../slideshow/display.php" target="_blank">Open live TV display ↗</a>
    <a class="btn btn-light" href="upload.php">Add more photos</a>
    <a class="btn btn-light" href="my_photos.php">Manage my gallery</a>
  </div>
  <a class="text-link" href="../index.php">Return to SnapWall home</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
