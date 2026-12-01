<?php
require_once __DIR__ . '/../includes/functions.php';

$visitor = current_visitor();
if (!$visitor) {
    redirect('register.php');
}

$pageTitle = 'Upload Photos · SnapWall';
$errors = [];

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM photos WHERE visitor_id = ? AND display_status = 'approved' AND consent_status = 1"
);
$countStmt->execute([$visitor['id']]);
$existingPhotoCount = (int)$countStmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (empty($_POST['consent'])) {
        $errors[] = 'Please confirm public display consent before uploading photos.';
    }

    $files = $_FILES['photos'] ?? null;
    $nonEmptyNames = ($files && isset($files['name']) && is_array($files['name']))
        ? array_filter($files['name'], static fn($n) => $n !== '')
        : [];

    if (count($nonEmptyNames) === 0) {
        $errors[] = 'Select at least one photo to upload.';
    } elseif (count($nonEmptyNames) > MAX_UPLOAD_FILES) {
        $errors[] = 'You can upload up to ' . MAX_UPLOAD_FILES . ' photos in a single batch.';
    }

    $uploadDir = __DIR__ . '/../uploads/photos/';
    $saved = [];

    if (!$errors && !is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errors[] = 'Could not prepare the photo storage directory.';
    }

    if (!$errors) {
        foreach ($files['name'] as $i => $originalName) {
            if ($originalName === '') {
                continue;
            }

            $tmp = $files['tmp_name'][$i] ?? '';
            $errorCode = (int)($files['error'][$i] ?? UPLOAD_ERR_NO_FILE);
            $size = (int)($files['size'][$i] ?? 0);

            if (!is_uploaded_file($tmp) && $errorCode === UPLOAD_ERR_OK) {
                $errors[] = 'Uploaded file could not be verified.';
                break;
            }

            $check = validate_image_file($tmp, (string)$originalName, $size, $errorCode);
            if (!$check['ok']) {
                $errors[] = $check['error'];
                break;
            }

            $filename = bin2hex(random_bytes(16)) . '.' . $check['extension'];
            if (!move_uploaded_file($tmp, $uploadDir . $filename)) {
                $errors[] = 'Failed to save one of the uploaded photos.';
                break;
            }

            $saved[] = [
                'filename' => $filename,
                'original' => mb_substr(basename((string)$originalName), 0, 255),
            ];
        }
    }

    if (!$errors && $saved) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO photos (visitor_id, filename, original_name, consent_status, display_status)
                 VALUES (?, ?, ?, 1, 'approved')"
            );
            foreach ($saved as $photo) {
                $stmt->execute([$visitor['id'], $photo['filename'], $photo['original']]);
            }
            $pdo->commit();

            set_flash('success', count($saved) . ' photo(s) added! They will appear on the live display within 3 seconds.');
            redirect('success.php?count=' . count($saved));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Could not save photo metadata to the database. Please try again.';
        }
    }

    if ($errors) {
        foreach ($saved as $photo) {
            @unlink($uploadDir . $photo['filename']);
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="narrow-page">
  <div class="page-intro">
    <span class="eyebrow">STEP 2 OF 2 · <?= h($visitor['full_name']) ?></span>
    <h1>Upload your photos</h1>
    <p>
      Select up to 10 JPG, PNG, or WEBP images (max 5 MB each).
      <?php if ($existingPhotoCount > 0): ?>
        You also have <strong><?= $existingPhotoCount ?></strong> earlier photo(s) active in the slideshow.
      <?php endif; ?>
    </p>
  </div>

  <section class="upload-card">
    <?php foreach ($errors as $error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endforeach; ?>

    <form method="post" enctype="multipart/form-data" id="uploadForm">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label class="drop-zone" id="dropZone">
        <input type="file" id="photoInput" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden>
        <span class="upload-icon">⬆</span>
        <strong>Drag &amp; drop photos here</strong>
        <span>or <u>choose files from your device</u></span>
        <small>JPG, PNG, WEBP · Up to 5 MB per photo · Max 10 photos per upload</small>
      </label>

      <div id="selectionMessage" class="selection-message" aria-live="polite">No photos selected yet.</div>
      <div id="previewGrid" class="preview-grid"></div>

      <label class="consent-row">
        <input type="checkbox" name="consent" value="1" required>
        <span>I consent to displaying these photos publicly on the SnapWall slideshow screen, and I confirm I have permission from everyone pictured.</span>
      </label>

      <button class="btn btn-primary btn-full" type="submit">Publish to slideshow →</button>
    </form>

    <p class="privacy-note">
      Changed your mind later? Manage or remove any of your uploads anytime in <a href="my_photos.php">My gallery</a>.
    </p>
  </section>

  <p class="center muted">Not <?= h($visitor['full_name']) ?>? <a href="../logout.php">Switch visitor profile</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
