<?php
declare(strict_types=1);

/**
 * Automated CLI verification tests for SnapWall core logic and project files.
 * Run: php tests/run_tests.php
 */

define('SKIP_DB_BOOTSTRAP', true);
define('SKIP_SESSION_START', true);

require_once __DIR__ . '/../includes/functions.php';

$passed = 0;
$failed = 0;
$tmpFiles = [];

function assert_true(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}\n";
    }
}

function make_temp_file(string $bytes): string
{
    global $tmpFiles;
    $path = tempnam(sys_get_temp_dir(), 'snapwall_test_');
    file_put_contents($path, $bytes);
    $tmpFiles[] = $path;
    return $path;
}

// 1. Email normalization & visitor input validation
assert_true(normalize_email('  Maya.Lin@Example.COM ') === 'maya.lin@example.com', 'normalize_email trims and lowercases');

[$name, $email, $errors] = validate_visitor_input('  Aarav Patel ', 'AARAV@Example.com');
assert_true($name === 'Aarav Patel' && $email === 'aarav@example.com' && $errors === [], 'validate_visitor_input accepts valid name and email');

[, , $badNameErrors] = validate_visitor_input('   ', 'user@example.com');
assert_true(count($badNameErrors) === 1, 'validate_visitor_input rejects blank name');

[, , $badEmailErrors] = validate_visitor_input('Aarav', 'not-an-email');
assert_true(count($badEmailErrors) === 1, 'validate_visitor_input rejects invalid email');

// 2. HTML escaping helper
assert_true(h('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;', 'h() escapes XSS payloads');

// 3. Image validation: valid 1x1 PNG (base64 encoded minimal valid PNG)
$validPngBytes = base64_decode(
    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+X2ZkAAAAASUVORK5CYII='
);
$validPngPath = make_temp_file($validPngBytes);
$pngCheck = validate_image_file($validPngPath, 'sample.png', strlen($validPngBytes), UPLOAD_ERR_OK);
assert_true($pngCheck['ok'] === true && ($pngCheck['extension'] ?? '') === 'png', 'validate_image_file accepts real PNG');

// 4. Image validation: fake image (text file renamed to .jpg)
$fakeImgPath = make_temp_file("This is plain text pretending to be a JPG");
$fakeCheck = validate_image_file($fakeImgPath, 'fake.jpg', 40, UPLOAD_ERR_OK);
assert_true($fakeCheck['ok'] === false, 'validate_image_file rejects disguised non-image file');

// 5. Image validation: oversized file (> 5 MB)
$sizeCheck = validate_image_file($validPngPath, 'huge.png', MAX_FILE_BYTES + 1, UPLOAD_ERR_OK);
assert_true($sizeCheck['ok'] === false, 'validate_image_file rejects files over 5 MB');

// 6. Image validation: PHP upload error code handling
$errCheck = validate_image_file($validPngPath, 'broken.png', 100, UPLOAD_ERR_INI_SIZE);
assert_true($errCheck['ok'] === false, 'validate_image_file rejects UPLOAD_ERR_INI_SIZE');

// 7. Required Assignment 1 repository files exist
$requiredFiles = [
    'README.md',
    'ASSUMPTIONS.md',
    'AI_LOG.md',
    'ARCHITECTURE.md',
    'TESTING.md',
    '.env.example',
    'PHP_SETUP.ini.example',
    'database/visitor_slideshow.sql',
    'api/get_photos.php',
    'slideshow/display.php',
    'visitor/register.php',
    'visitor/upload.php',
    'visitor/my_photos.php',
    'visitor/success.php',
];

$root = dirname(__DIR__);
foreach ($requiredFiles as $rel) {
    assert_true(is_file($root . DIRECTORY_SEPARATOR . $rel), "Required file exists: {$rel}");
}

// 8. SQL schema sanity check
$sql = file_get_contents($root . '/database/visitor_slideshow.sql') ?: '';
assert_true(str_contains($sql, 'CREATE TABLE IF NOT EXISTS visitors'), 'SQL schema defines visitors table');
assert_true(str_contains($sql, 'CREATE TABLE IF NOT EXISTS photos'), 'SQL schema defines photos table');
assert_true(str_contains($sql, 'consent_status'), 'SQL schema includes consent_status column');

// Cleanup temp test files
foreach ($tmpFiles as $f) {
    if (is_file($f)) {
        @unlink($f);
    }
}

echo "\nSummary: {$passed} passed, {$failed} failed.\n";
exit($failed > 0 ? 1 : 0);
