<?php
require_once __DIR__ . '/../includes/functions.php';

$visitor = current_visitor();
if (!$visitor) {
    redirect('register.php');
}

$pageTitle = 'My Gallery · SnapWall';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $photoId = (int)($_POST['photo_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT id, filename FROM photos WHERE id = ? AND visitor_id = ? AND display_status <> 'deleted'");
    $stmt->execute([$photoId, $visitor['id']]);
    $photo = $stmt->fetch();

    if ($photo) {
        $pdo->prepare("UPDATE photos SET display_status = 'deleted' WHERE id = ? AND visitor_id = ?")
            ->execute([$photoId, $visitor['id']]);
        $filePath = __DIR__ . '/../uploads/photos/' . $photo['filename'];
        if (is_file($filePath)) {
            @unlink($filePath);
        }
        set_flash('success', 'Photo removed from your gallery and the live slideshow.');
    } else {
        set_flash('error', 'Photo not found in your profile.');
    }
    redirect('my_photos.php');
}

$stmt = $pdo->prepare(
    "SELECT id, filename, original_name, created_at
     FROM photos
     WHERE visitor_id = ? AND display_status <> 'deleted'
     ORDER BY created_at DESC, id DESC"
);
$stmt->execute([$visitor['id']]);
$photos = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="narrow-page">
  <div class="page-intro">
    <span class="eyebrow">VISITOR ARCHIVE</span>
    <h1>My gallery</h1>
    <p>Signed in as <strong><?= h($visitor['full_name']) ?></strong> (<?= h($visitor['email']) ?>). All active uploads below play across visits.</p>
  </div>

  <?php if (!$photos): ?>
    <div class="empty-gallery">
      <h2>No active photos yet</h2>
      <p>Photos you upload will appear here and stay in rotation when you return.</p>
      <a class="btn btn-primary" href="upload.php">Upload photos →</a>
    </div>
  <?php else: ?>
    <div class="my-photo-grid">
      <?php foreach ($photos as $photo): ?>
        <article class="my-photo-card">
          <img src="../uploads/photos/<?= h(rawurlencode($photo['filename'])) ?>" alt="<?= h($photo['original_name']) ?>">
          <div class="my-photo-meta">
            <div class="meta-text">
              <strong title="<?= h($photo['original_name']) ?>"><?= h($photo['original_name']) ?></strong>
              <small><?= h(date('M j, Y · g:i A', strtotime($photo['created_at']))) ?></small>
            </div>
            <form method="post" onsubmit="return confirm('Remove this photo from the public slideshow?')">
              <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
              <input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>">
              <button class="remove-photo" type="submit">Remove</button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <p class="center"><a href="upload.php">← Upload more photos</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
