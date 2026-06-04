<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

if (admin_email() !== null) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(clean_text($_POST['email'] ?? '', 190));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email.';
    } elseif (!admin_email_allowed($email)) {
        $error = 'This email is not allowed. Add it to ADMIN_EMAILS in config.php.';
    } else {
        $link = create_admin_magic_link($email);
        send_magic_link($email, $link);
        $message = 'Magic link sent. Check your email.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-page">
<main class="admin-shell narrow">
    <h1>Admin Login</h1>
    <p class="admin-muted">Enter an allowed admin email. We will send a magic link.</p>
    <?php if ($message): ?><p class="admin-success"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="admin-card">
        <label class="field">
            <span>Email</span>
            <input type="email" name="email" required>
        </label>
        <button class="primary" type="submit">Send magic link</button>
    </form>
</main>
</body>
</html>
