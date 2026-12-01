<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'SnapWall · Live TV Display';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/slideshow.css">
</head>
<body class="slideshow-body">
  <header class="slideshow-top">
    <div class="top-controls">
      <button class="hud-btn" id="backButton" type="button" title="Back to website">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 18 9 12l6-6M9 12h11" /></svg>
        <span>Exit</span>
      </button>
      <button class="hud-btn" id="fullscreenButton" type="button" title="Toggle fullscreen">
        <span>Fullscreen</span>
      </button>
    </div>
    <div class="display-brand">◈ SNAPWALL EXHIBITION</div>
    <div class="live-badge"><i></i> LIVE SYNC · 8s / SLIDE</div>
  </header>

  <main id="slideshow" class="slideshow-stage" aria-live="polite">
    <div class="empty-state" id="emptyState">
      <div class="empty-symbol">◈</div>
      <h1>Waiting for the first memory</h1>
      <p>Scan or open the visitor portal to check in and upload your photos.</p>
      <small>Checking for new consented uploads every 3 seconds…</small>
    </div>
  </main>

  <footer class="slideshow-bottom">
    <div class="caption-box">
      <span class="caption-label">SHARED BY</span>
      <strong id="captionAuthor">SnapWall Community</strong>
    </div>
    <div class="progress-wrap" aria-hidden="true">
      <div class="progress-bar" id="slideProgress"></div>
    </div>
    <div class="counter-box" id="photoCounter">0 / 0</div>
  </footer>

  <script>
    document.getElementById('backButton').addEventListener('click', () => {
      if (window.history.length > 1) window.history.back();
      else window.location.href = '../index.php';
    });
    document.getElementById('fullscreenButton').addEventListener('click', () => {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen?.().catch(() => {});
      } else {
        document.exitFullscreen?.().catch(() => {});
      }
    });
    window.SLIDESHOW_API = '../api/get_photos.php';
    window.PHOTO_BASE = '../uploads/photos/';
  </script>
  <script src="../assets/js/slideshow.js"></script>
</body>
</html>
