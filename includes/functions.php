<?php
declare(strict_types=1);

if (!defined('SKIP_SESSION_START') && session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

const MAX_UPLOAD_FILES = 10;
const MAX_FILE_BYTES = 5 * 1024 * 1024; // 5 MB
const MAX_IMAGE_PIXELS = 40000000;      // 40 megapixels
const ALLOWED_IMAGE_MIMES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Your session expired. Please refresh the page and try again.');
    }
}

function normalize_email(string $email): string
{
    return strtolower(trim($email));
}

function validate_visitor_input(string $name, string $email): array
{
    $errors = [];
    $cleanName = trim($name);
    $cleanEmail = normalize_email($email);

    if ($cleanName === '' || mb_strlen($cleanName) > 100) {
        $errors[] = 'Please enter your name (1 to 100 characters).';
    }
    if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL) || mb_strlen($cleanEmail) > 190) {
        $errors[] = 'Please enter a valid email address.';
    }

    return [$cleanName, $cleanEmail, $errors];
}

function validate_image_file(string $tmpPath, string $originalName, int $size, int $errorCode): array
{
    if ($errorCode !== UPLOAD_ERR_OK) {
        $messages = [
            UPLOAD_ERR_INI_SIZE   => 'A selected image exceeds the server upload limit.',
            UPLOAD_ERR_FORM_SIZE  => 'A selected image exceeds the form upload limit.',
            UPLOAD_ERR_PARTIAL    => 'A selected image was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'One of the selected files was not received.',
            UPLOAD_ERR_NO_TMP_DIR => 'The server temporary folder is missing.',
            UPLOAD_ERR_CANT_WRITE => 'The server could not write the uploaded photo.',
            UPLOAD_ERR_EXTENSION  => 'A server extension interrupted the upload.',
        ];
        return ['ok' => false, 'error' => $messages[$errorCode] ?? 'An upload error occurred.'];
    }

    if ($size <= 0 || $size > MAX_FILE_BYTES) {
        return ['ok' => false, 'error' => basename($originalName) . ' exceeds the 5 MB file limit.'];
    }

    if (!is_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Uploaded file could not be accessed.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpPath);
    $imageInfo = @getimagesize($tmpPath);

    if (!is_string($mime) || !isset(ALLOWED_IMAGE_MIMES[$mime]) || !$imageInfo) {
        return ['ok' => false, 'error' => basename($originalName) . ' must be a valid JPG, PNG, or WEBP image.'];
    }

    if (($imageInfo[0] * $imageInfo[1]) > MAX_IMAGE_PIXELS) {
        return ['ok' => false, 'error' => basename($originalName) . ' exceeds the 40 megapixel resolution limit.'];
    }

    return ['ok' => true, 'extension' => ALLOWED_IMAGE_MIMES[$mime]];
}

function current_visitor(): ?array
{
    if (empty($_SESSION['visitor_id'])) {
        return null;
    }
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, full_name, email FROM visitors WHERE id = ?');
    $stmt->execute([$_SESSION['visitor_id']]);
    return $stmt->fetch() ?: null;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
