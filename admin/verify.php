<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

$token = (string)($_GET['token'] ?? '');
$hash = token_hash($token);

$stmt = db()->prepare('
    SELECT id, email FROM admin_magic_links
    WHERE token_hash = :token_hash AND used_at IS NULL AND expires_at > NOW()
    LIMIT 1
');
$stmt->execute([':token_hash' => $hash]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(403);
    echo 'Magic link is invalid or expired.';
    exit;
}

db()->prepare('UPDATE admin_magic_links SET used_at = NOW() WHERE id = :id')->execute([':id' => $row['id']]);
$_SESSION['admin_email'] = $row['email'];

header('Location: dashboard.php');
exit;
