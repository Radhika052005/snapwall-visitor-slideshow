<?php
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$stmt = $pdo->query(
    "SELECT p.id, p.filename, p.created_at, v.full_name
     FROM photos p
     INNER JOIN visitors v ON v.id = p.visitor_id
     WHERE p.display_status = 'approved'
       AND p.consent_status = 1
     ORDER BY p.created_at ASC, p.id ASC"
);

$photos = [];
foreach ($stmt->fetchAll() as $row) {
    $photos[] = [
        'id' => (int)$row['id'],
        'filename' => $row['filename'],
        'visitor_name' => $row['full_name'],
        'created_at' => $row['created_at'],
    ];
}

echo json_encode([
    'photos' => $photos,
    'slide_duration_ms' => 8000,
    'poll_interval_ms' => 3000,
], JSON_UNESCAPED_SLASHES);
