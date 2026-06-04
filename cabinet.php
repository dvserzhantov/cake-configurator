<?php
declare(strict_types=1);
require __DIR__ . '/app.php';
ensure_admin_schema();

$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$stmt = db()->prepare('SELECT * FROM customer_cabinets WHERE access_token_hash = :hash AND status = "active" LIMIT 1');
$stmt->execute([':hash' => token_hash($token)]);
$cabinet = $stmt->fetch();

if (!$cabinet) {
    http_response_code(403);
    echo 'Cabinet link is invalid.';
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = clean_text($_POST['title'] ?? 'Cake order', 180);
        $comment = clean_text($_POST['comment'] ?? '', 2000);
        $path = save_uploaded_file($_FILES['order_file'] ?? [], 'cabinet_orders');
        if ($path === null) {
            throw new RuntimeException('Please choose a file.');
        }
        $stmt = db()->prepare('
            INSERT INTO cabinet_order_uploads (cabinet_id, title, comment, file_path)
            VALUES (:cabinet_id, :title, :comment, :file_path)
        ');
        $stmt->execute([
            ':cabinet_id' => $cabinet['id'],
            ':title' => $title ?: 'Cake order',
            ':comment' => $comment ?: null,
            ':file_path' => $path,
        ]);
        $message = 'Upload received. Thank you.';
    } catch (Throwable $e) {
        $error = 'Could not upload the file.';
    }
}

$stmt = db()->prepare('SELECT * FROM cabinet_order_uploads WHERE cabinet_id = :id ORDER BY created_at DESC');
$stmt->execute([':id' => $cabinet['id']]);
$uploads = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Cabinet</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-page">
<main class="admin-shell narrow">
    <h1><?= htmlspecialchars($cabinet['customer_name']) ?></h1>
    <p class="admin-muted">Use this cabinet to upload order files, references, logos or print images.</p>
    <?php if ($message): ?><p class="admin-success"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($error): ?><p class="admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="admin-card">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <label class="field"><span>Order title</span><input name="title" placeholder="Birthday cake, office cake, logo print"></label>
        <label class="field"><span>Upload file</span><input type="file" name="order_file" required></label>
        <label class="field"><span>Comment</span><textarea name="comment" rows="4" placeholder="Describe what should be done"></textarea></label>
        <button class="primary" type="submit">Upload order</button>
    </form>

    <section class="admin-card">
        <h2>Uploads</h2>
        <?php if (!$uploads): ?>
            <p class="admin-muted">No uploads yet.</p>
        <?php endif; ?>
        <?php foreach ($uploads as $upload): ?>
            <p><strong><?= htmlspecialchars($upload['title']) ?></strong><br>
                <a href="<?= htmlspecialchars($upload['file_path']) ?>" target="_blank">Open file</a>
                <span class="admin-muted"><?= htmlspecialchars($upload['created_at']) ?></span>
            </p>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
