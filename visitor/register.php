<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Visitor Check-In · SnapWall';
$errors = [];
$name = trim($_POST['full_name'] ?? '');
$email = normalize_email($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$name, $email, $errors] = validate_visitor_input($name, $email);

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name FROM visitors WHERE email = ?');
        $stmt->execute([$email]);
        $visitor = $stmt->fetch();

        if ($visitor) {
            $pdo->prepare('UPDATE visitors SET full_name = ?, last_seen_at = NOW() WHERE id = ?')
                ->execute([$name, $visitor['id']]);

            $countStmt = $pdo->prepare(
                "SELECT COUNT(*) FROM photos WHERE visitor_id = ? AND display_status = 'approved' AND consent_status = 1"
            );
            $countStmt->execute([$visitor['id']]);
            $prevCount = (int)$countStmt->fetchColumn();

            $_SESSION['visitor_id'] = (int)$visitor['id'];
            $msg = $prevCount > 0
                ? "Welcome back, {$name}! Your {$prevCount} previous photo(s) remain in the slideshow."
                : "Welcome back, {$name}! Your visitor profile is ready.";
            set_flash('success', $msg);
        } else {
            $pdo->prepare('INSERT INTO visitors (full_name, email, last_seen_at) VALUES (?, ?, NOW())')
                ->execute([$name, $email]);
            $_SESSION['visitor_id'] = (int)$pdo->lastInsertId();
            set_flash('success', "Welcome, {$name}! You are checked in and ready to upload.");
        }

        redirect('upload.php');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="form-layout">
  <aside class="form-aside">
    <span class="eyebrow">VISITOR CHECK-IN</span>
    <h1>First visit or back again?</h1>
    <p>Enter your display name and email address. Returning visitors are automatically matched by email so earlier memories stay part of the slideshow.</p>
    <div class="aside-card">
      <strong>Privacy first</strong>
      <p>Your email is never shown on the TV screen—it is only used to connect your visits and let you manage your gallery.</p>
    </div>
  </aside>

  <section class="form-card">
    <span class="eyebrow">STEP 1 OF 2</span>
    <h2>Tell us who is visiting</h2>
    <p class="muted">Takes 10 seconds to get started.</p>

    <?php foreach ($errors as $error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endforeach; ?>

    <form method="post" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label>
        Display name
        <input type="text" name="full_name" maxlength="100" placeholder="e.g. Aarav Patel" value="<?= h($name) ?>" required>
        <small>Shown as the photo credit on the live slideshow.</small>
      </label>
      <label>
        Email address
        <input type="email" name="email" maxlength="190" placeholder="you@example.com" value="<?= h($email) ?>" required>
        <small>Used to recognize returning visitors and link your previous photos.</small>
      </label>
      <button class="btn btn-primary btn-full" type="submit">Continue to photo upload →</button>
    </form>
  </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
