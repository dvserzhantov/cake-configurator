<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
require_admin();

$createdLink = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_cabinet') {
    $name = clean_text($_POST['customer_name'] ?? '', 160);
    $email = strtolower(clean_text($_POST['email'] ?? '', 190));
    $phone = clean_text($_POST['phone'] ?? '', 80);
    $company = clean_text($_POST['company'] ?? '', 160);

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Customer name and valid email are required.';
    } else {
        $token = random_token();
        $stmt = db()->prepare('
            INSERT INTO customer_cabinets (customer_name, email, phone, company, access_token_hash)
            VALUES (:customer_name, :email, :phone, :company, :access_token_hash)
        ');
        $stmt->execute([
            ':customer_name' => $name,
            ':email' => $email,
            ':phone' => $phone ?: null,
            ':company' => $company ?: null,
            ':access_token_hash' => token_hash($token),
        ]);
        $createdLink = rtrim(SITE_URL, '/') . '/cabinet.php?token=' . urlencode($token);
    }
}

$orders = db()->query('SELECT * FROM cake_orders ORDER BY created_at DESC LIMIT 50')->fetchAll();
$cabinets = db()->query('SELECT * FROM customer_cabinets ORDER BY created_at DESC LIMIT 50')->fetchAll();
$uploads = db()->query('
    SELECT u.*, c.customer_name FROM cabinet_order_uploads u
    JOIN customer_cabinets c ON c.id = u.cabinet_id
    ORDER BY u.created_at DESC LIMIT 50
')->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-page">
<main class="admin-shell">
    <header class="admin-header">
        <div>
            <p class="eyebrow">Admin</p>
            <h1>Orders and Cabinets</h1>
        </div>
        <a class="ghost admin-link" href="logout.php">Logout</a>
    </header>

    <?php if ($createdLink): ?>
        <section class="admin-card admin-success">
            <strong>Cabinet created. Copy this private link now:</strong>
            <p><a href="<?= htmlspecialchars($createdLink) ?>"><?= htmlspecialchars($createdLink) ?></a></p>
        </section>
    <?php endif; ?>
    <?php if ($error): ?><p class="admin-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <section class="admin-grid">
        <form method="post" class="admin-card">
            <h2>Create Customer Cabinet</h2>
            <input type="hidden" name="action" value="create_cabinet">
            <label class="field"><span>Name</span><input name="customer_name" required></label>
            <label class="field"><span>Email</span><input type="email" name="email" required></label>
            <label class="field"><span>Phone</span><input name="phone"></label>
            <label class="field"><span>Company</span><input name="company"></label>
            <button class="primary" type="submit">Create cabinet</button>
        </form>

        <section class="admin-card">
            <h2>Upload Order File</h2>
            <form method="post" action="upload.php" enctype="multipart/form-data">
                <label class="field">
                    <span>Cabinet</span>
                    <select name="cabinet_id" required>
                        <?php foreach ($cabinets as $cabinet): ?>
                            <option value="<?= (int)$cabinet['id'] ?>"><?= htmlspecialchars($cabinet['customer_name']) ?> - <?= htmlspecialchars($cabinet['email']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field"><span>Title</span><input name="title" placeholder="Brief order name"></label>
                <label class="field"><span>File</span><input type="file" name="order_file" required></label>
                <label class="field"><span>Comment</span><textarea name="comment" rows="3"></textarea></label>
                <button class="primary" type="submit">Upload</button>
            </form>
        </section>
    </section>

    <section class="admin-card">
        <h2>Recent Web and Telegram Orders</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Date</th><th>Name</th><th>Phone</th><th>Weight</th><th>Filling</th><th>Total</th><th>Delivery</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= (int)$order['id'] ?></td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                        <td><?= htmlspecialchars((string)$order['weight_kg']) ?> kg</td>
                        <td><?= htmlspecialchars($order['filling']) ?></td>
                        <td><?= (int)$order['estimated_price'] ?></td>
                        <td><?= htmlspecialchars((string)$order['delivery_date']) ?><br><?= htmlspecialchars((string)$order['delivery_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <h2>Customer Cabinets</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Created</th></tr></thead>
                <tbody>
                <?php foreach ($cabinets as $cabinet): ?>
                    <tr>
                        <td><?= (int)$cabinet['id'] ?></td>
                        <td><?= htmlspecialchars($cabinet['customer_name']) ?></td>
                        <td><?= htmlspecialchars($cabinet['email']) ?></td>
                        <td><?= htmlspecialchars((string)$cabinet['phone']) ?></td>
                        <td><?= htmlspecialchars((string)$cabinet['company']) ?></td>
                        <td><?= htmlspecialchars($cabinet['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <h2>Cabinet Uploads</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Date</th><th>Customer</th><th>Title</th><th>File</th><th>Comment</th></tr></thead>
                <tbody>
                <?php foreach ($uploads as $upload): ?>
                    <tr>
                        <td><?= htmlspecialchars($upload['created_at']) ?></td>
                        <td><?= htmlspecialchars($upload['customer_name']) ?></td>
                        <td><?= htmlspecialchars($upload['title']) ?></td>
                        <td><a href="../<?= htmlspecialchars($upload['file_path']) ?>" target="_blank">Open</a></td>
                        <td><?= htmlspecialchars((string)$upload['comment']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
