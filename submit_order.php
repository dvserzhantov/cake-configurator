<?php
declare(strict_types=1);
require __DIR__ . '/app.php';

try {
    handle_mobile_cors();

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }

    ensure_schema();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['ok' => false, 'error' => 'Метод не поддерживается'], 405);
    }

    $customerName = clean_text($_POST['customer_name'] ?? '', 160);
    $phone = clean_text($_POST['phone'] ?? '', 80);
    $filling = clean_text($_POST['filling'] ?? '', 120);
    $weightRaw = clean_text($_POST['weight_kg'] ?? '2', 40);
    $servings = clean_text($_POST['servings'] ?? '', 80);
    $weightKg = parse_weight($weightRaw, $servings);

    if ($phone === '' || $filling === '') {
        json_response(['ok' => false, 'error' => 'Заполните телефон и начинку'], 422);
    }

    if ($customerName === '') {
        $customerName = 'Клиент';
    }

    $uploadedPath = null;
    if (!empty($_FILES['reference_file']['name']) && is_uploaded_file($_FILES['reference_file']['tmp_name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
        $mime = (string)mime_content_type($_FILES['reference_file']['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            json_response(['ok' => false, 'error' => 'Можно загрузить изображение или PDF'], 422);
        }

        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = strtolower(pathinfo((string)$_FILES['reference_file']['name'], PATHINFO_EXTENSION));
        $safeExt = preg_match('/^[a-z0-9]{2,5}$/', $ext) ? $ext : 'file';
        $fileName = date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.' . $safeExt;
        $target = $uploadDir . '/' . $fileName;
        if (!move_uploaded_file($_FILES['reference_file']['tmp_name'], $target)) {
            json_response(['ok' => false, 'error' => 'Не удалось сохранить файл'], 500);
        }
        $uploadedPath = 'uploads/' . $fileName;
    }

    $payload = [
        'delivery_date' => clean_text($_POST['delivery_date'] ?? '', 20),
        'delivery_time' => clean_text($_POST['delivery_time'] ?? '', 40),
        'weight_kg' => $weightKg,
        'servings' => $servings,
        'filling' => $filling,
        'theme' => clean_text($_POST['theme'] ?? '', 255),
        'decor' => clean_text($_POST['decor'] ?? '', 120),
        'inscription' => clean_text($_POST['inscription'] ?? '', 255),
        'delivery_type' => clean_text($_POST['delivery_type'] ?? '', 80),
        'delivery_address' => clean_text($_POST['delivery_address'] ?? '', 255),
        'comment' => clean_text($_POST['comment'] ?? '', 2000),
    ];

    $stmt = db()->prepare("
        INSERT INTO cake_orders (
            source, customer_name, phone, delivery_date, delivery_time, weight_kg, servings,
            filling, theme, decor, inscription, delivery_type, delivery_address, comment,
            uploaded_file_path, estimated_price, raw_payload
        ) VALUES (
            'web', :customer_name, :phone, :delivery_date, :delivery_time, :weight_kg, :servings,
            :filling, :theme, :decor, :inscription, :delivery_type, :delivery_address, :comment,
            :uploaded_file_path, :estimated_price, :raw_payload
        )
    ");

    $stmt->execute([
        ':customer_name' => $customerName,
        ':phone' => $phone,
        ':delivery_date' => $payload['delivery_date'] ?: null,
        ':delivery_time' => $payload['delivery_time'] ?: null,
        ':weight_kg' => $weightKg,
        ':servings' => $payload['servings'] ?: null,
        ':filling' => $filling,
        ':theme' => $payload['theme'] ?: null,
        ':decor' => $payload['decor'] ?: null,
        ':inscription' => $payload['inscription'] ?: null,
        ':delivery_type' => $payload['delivery_type'] ?: null,
        ':delivery_address' => $payload['delivery_address'] ?: null,
        ':comment' => $payload['comment'] ?: null,
        ':uploaded_file_path' => $uploadedPath,
        ':estimated_price' => calculate_price($weightKg),
        ':raw_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);

    json_response(['ok' => true, 'order_id' => (int)db()->lastInsertId()]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Ошибка сохранения заявки'], 500);
}
