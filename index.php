<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'SnapWall · Shared Visitor Photo Slideshow';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">LIVE COMMUNITY EXHIBITION</span>
    <h1>Put your favorite<br>moments <span>on the wall.</span></h1>
    <p>Check in with your name, upload photos from your visit, and watch them join the live Smart TV slideshow in seconds.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="visitor/register.php">Check in &amp; upload <span>→</span></a>
      <a class="btn btn-light" href="slideshow/display.php" target="_blank">Open TV slideshow ↗</a>
    </div>
    <div class="hero-note">
      <span class="status-dot"></span>
      <span>Live sync every 3 seconds · Returning visitors keep their previous gallery in rotation</span>
    </div>
  </div>
  <div class="hero-art" aria-hidden="true">
    <div class="gallery-mosaic">
      <div class="frame-card frame-tall">
        <div class="frame-art art-sunset">
          <div class="sun-orb"></div>
          <div class="horizon-hill"></div>
        </div>
        <div class="frame-meta">
          <strong>Studio Courtyard</strong>
          <span>Shared by Maya · 8s slide</span>
        </div>
      </div>
      <div class="frame-card frame-wide">
        <div class="frame-art art-evening">
          <div class="arch-glow"></div>
        </div>
        <div class="frame-meta">
          <strong>Welcome Desk</strong>
          <span>Returning guest</span>
        </div>
      </div>
      <div class="live-pill">
        <span class="pulse-ring"></span>
        Now playing on Lobby Screen
      </div>
    </div>
  </div>
</section>

<section class="steps-section" id="how-it-works">
  <div class="section-heading">
    <span class="eyebrow">HOW SNAPWALL WORKS</span>
    <h2>Three quick steps from phone to big screen.</h2>
    <p>Built for smooth check-in, explicit visitor consent, and continuous playback on any display.</p>
  </div>
  <div class="steps-grid">
    <article class="step-card">
      <span class="step-number">STEP 01</span>
      <div class="step-icon">🪪</div>
      <h3>Identify yourself</h3>
      <p>Enter your name and email address. If you have visited before, SnapWall recognizes your profile and keeps your earlier photos active.</p>
    </article>
    <article class="step-card">
      <span class="step-number">STEP 02</span>
      <div class="step-icon">🖼️</div>
      <h3>Select &amp; consent</h3>
      <p>Choose up to 10 JPG, PNG, or WEBP photos (5 MB max each), preview them instantly, and confirm permission to display publicly.</p>
    </article>
    <article class="step-card">
      <span class="step-number">STEP 03</span>
      <div class="step-icon">📺</div>
      <h3>Watch live on TV</h3>
      <p>Your photos appear automatically on the slideshow display for 8 seconds per frame without interrupting the photo currently playing.</p>
    </article>
  </div>
</section>

<section class="trust-strip">
  <div class="trust-item">
    <strong>Returning guests</strong>
    <span>Unique email matching links new uploads with your past visits.</span>
  </div>
  <div class="trust-item">
    <strong>Consent-gated</strong>
    <span>No image enters the display queue without explicit permission.</span>
  </div>
  <div class="trust-item">
    <strong>Safe concurrency</strong>
    <span>Random filenames and isolated sessions prevent multi-user collisions.</span>
  </div>
</section>

<section class="cta-band">
  <div>
    <span class="eyebrow">READY TO SHARE?</span>
    <h2>Add your perspective to today’s wall.</h2>
    <p>Takes less than a minute from check-in to live screen.</p>
  </div>
  <a class="btn btn-dark" href="visitor/register.php">Start sharing photos →</a>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
