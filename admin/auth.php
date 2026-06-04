<?php
declare(strict_types=1);

require_once __DIR__ . '/../app.php';
ensure_admin_schema();
session_start();

function admin_email(): ?string
{
    return $_SESSION['admin_email'] ?? null;
}

function require_admin(): void
{
    if (admin_email() === null) {
        header('Location: index.php');
        exit;
    }
}

function create_admin_magic_link(string $email): string
{
    $token = random_token();
    $stmt = db()->prepare('
        INSERT INTO admin_magic_links (email, token_hash, expires_at)
        VALUES (:email, :token_hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))
    ');
    $stmt->execute([
        ':email' => $email,
        ':token_hash' => token_hash($token),
    ]);

    return rtrim(SITE_URL, '/') . '/admin/verify.php?token=' . urlencode($token);
}

function send_magic_link(string $email, string $link): bool
{
    $subject = 'Your Cake admin login link';
    $message = "Open this link to sign in:\n\n{$link}\n\nThe link expires in 30 minutes.";
    $headers = "From: no-reply@" . parse_url(SITE_URL, PHP_URL_HOST);
    return mail($email, $subject, $message, $headers);
}
