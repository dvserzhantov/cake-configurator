<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$cabinetId = (int)($_POST['cabinet_id'] ?? 0);
$title = clean_text($_POST['title'] ?? 'Order upload', 180);
$comment = clean_text($_POST['comment'] ?? '', 2000);

$stmt = db()->prepare('SELECT id FROM customer_cabinets WHERE id = :id');
$stmt->execute([':id' => $cabinetId]);
if (!$stmt->fetch()) {
    header('Location: dashboard.php');
    exit;
}

$path = save_uploaded_file($_FILES['order_file'] ?? [], 'cabinet_orders');
if ($path !== null) {
    $stmt = db()->prepare('
        INSERT INTO cabinet_order_uploads (cabinet_id, title, comment, file_path)
        VALUES (:cabinet_id, :title, :comment, :file_path)
    ');
    $stmt->execute([
        ':cabinet_id' => $cabinetId,
        ':title' => $title ?: 'Order upload',
        ':comment' => $comment ?: null,
        ':file_path' => $path,
    ]);
}

header('Location: dashboard.php');
exit;
