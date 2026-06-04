<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (!defined('APP_SECRET')) {
    define('APP_SECRET', 'change-this-secret-in-config-php');
}

if (!defined('ADMIN_EMAILS')) {
    define('ADMIN_EMAILS', '');
}

if (!defined('MOBILE_ALLOWED_ORIGINS')) {
    define('MOBILE_ALLOWED_ORIGINS', 'capacitor://localhost,ionic://localhost,http://localhost,https://localhost');
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function ensure_schema(): void
{
    db()->exec("
        CREATE TABLE IF NOT EXISTS cake_orders (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            source ENUM('web','telegram') NOT NULL DEFAULT 'web',
            status VARCHAR(40) NOT NULL DEFAULT 'new',
            customer_name VARCHAR(160) NOT NULL,
            phone VARCHAR(80) NOT NULL,
            telegram_user_id BIGINT NULL,
            telegram_chat_id BIGINT NULL,
            delivery_date DATE NULL,
            delivery_time VARCHAR(40) NULL,
            weight_kg DECIMAL(4,1) NOT NULL DEFAULT 2.0,
            servings VARCHAR(80) NULL,
            filling VARCHAR(120) NOT NULL,
            theme VARCHAR(255) NULL,
            decor VARCHAR(120) NULL,
            inscription VARCHAR(255) NULL,
            delivery_type VARCHAR(80) NULL,
            delivery_address VARCHAR(255) NULL,
            comment TEXT NULL,
            uploaded_file_path VARCHAR(255) NULL,
            estimated_price INT UNSIGNED NOT NULL DEFAULT 0,
            raw_payload JSON NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_status_created (status, created_at),
            INDEX idx_phone (phone),
            INDEX idx_telegram_chat (telegram_chat_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    db()->exec("
        CREATE TABLE IF NOT EXISTS bot_sessions (
            chat_id BIGINT PRIMARY KEY,
            state VARCHAR(80) NOT NULL,
            payload JSON NOT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

function ensure_admin_schema(): void
{
    ensure_schema();

    db()->exec("
        CREATE TABLE IF NOT EXISTS admin_magic_links (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(190) NOT NULL,
            token_hash CHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            used_at DATETIME NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            UNIQUE KEY uniq_token_hash (token_hash)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    db()->exec("
        CREATE TABLE IF NOT EXISTS customer_cabinets (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(160) NOT NULL,
            email VARCHAR(190) NOT NULL,
            phone VARCHAR(80) NULL,
            company VARCHAR(160) NULL,
            access_token_hash CHAR(64) NOT NULL,
            status VARCHAR(40) NOT NULL DEFAULT 'active',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_access_token_hash (access_token_hash),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    db()->exec("
        CREATE TABLE IF NOT EXISTS cabinet_order_uploads (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            cabinet_id INT UNSIGNED NOT NULL,
            title VARCHAR(180) NOT NULL,
            comment TEXT NULL,
            file_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_cabinet_created (cabinet_id, created_at),
            CONSTRAINT fk_uploads_cabinet FOREIGN KEY (cabinet_id)
                REFERENCES customer_cabinets(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

function clean_text(?string $value, int $limit = 255): string
{
    $value = trim((string)$value);
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $limit);
    }
    return substr($value, 0, $limit);
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function handle_mobile_cors(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') {
        return;
    }

    $allowed = array_filter(array_map('trim', explode(',', MOBILE_ALLOWED_ORIGINS)));
    if (defined('SITE_URL')) {
        $siteOrigin = parse_url(SITE_URL, PHP_URL_SCHEME) . '://' . parse_url(SITE_URL, PHP_URL_HOST);
        if ($siteOrigin !== '://') {
            $allowed[] = $siteOrigin;
        }
    }

    if (in_array($origin, array_unique($allowed), true)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        header('Access-Control-Max-Age: 86400');
    }
}

function calculate_price(float $weightKg): int
{
    return (int)round(max(1.5, $weightKg) * BASE_PRICE_PER_KG);
}

function recommended_weight_for_people(int $people): float
{
    $weight = max(1, $people) * 0.2;
    return max(1.5, ceil($weight * 2) / 2);
}

function parse_weight(string $weightRaw, string $servings = ''): float
{
    $normalized = str_replace(',', '.', trim($weightRaw));
    if (is_numeric($normalized) && (float)$normalized > 0) {
        return max(1.5, (float)$normalized);
    }
    preg_match('/\d+/', $servings, $matches);
    return recommended_weight_for_people((int)($matches[0] ?? 8));
}

function supported_langs(): array
{
    return ['en', 'es', 'ru'];
}

function current_lang(): string
{
    $lang = $_GET['lang'] ?? $_COOKIE['cake_lang'] ?? 'en';
    $lang = in_array($lang, supported_langs(), true) ? $lang : 'en';
    setcookie('cake_lang', $lang, time() + 60 * 60 * 24 * 365, '/');
    return $lang;
}

function t(string $key, string $lang): string
{
    $dict = translations();
    return $dict[$lang][$key] ?? $dict['en'][$key] ?? $key;
}

function translations(): array
{
    return [
        'en' => [
            'html_lang' => 'en',
            'title' => 'Cake Configurator',
            'brand' => 'Your Cake',
            'brand_subtitle' => 'simple order in minutes',
            'eyebrow' => 'Cake order',
            'hero_title' => 'Build your cake',
            'hero_copy' => 'We calculate the weight by guest count, then choose filling, print, inscription, date and address.',
            'total_estimate' => 'Estimated total',
            'q1_label' => 'Question 1',
            'q1_title' => 'How many people is the cake for?',
            'guests' => 'Guests',
            'q2_label' => 'Question 2',
            'q2_title' => 'We calculated the weight',
            'enough' => 'Enough for the order',
            'weight_note' => 'About 200 g per person, rounded to 0.5 kg.',
            'weight_extra_note' => 'Add extra if you want a taller cake, more decor, or leftovers.',
            'keep' => 'Keep it',
            'q3_label' => 'Question 3',
            'q3_title' => 'Filling',
            'choose_this' => 'This one',
            'q4_label' => 'Question 4',
            'q4_title' => 'Print on the cake?',
            'print_yes' => 'Yes, add print',
            'print_no' => 'No',
            'upload_print' => 'Upload image for print',
            'q5_label' => 'Question 5',
            'q5_title' => 'Inscription on the cake board?',
            'yes' => 'Yes',
            'no' => 'No',
            'inscription_text' => 'What should it say?',
            'inscription_placeholder' => 'For example: Happy Birthday!',
            'q6_label' => 'Question 6',
            'q6_title' => 'Delivery date',
            'date_label' => 'When do you need the cake?',
            'q7_label' => 'Question 7',
            'q7_title' => 'Delivery address',
            'address_label' => 'Where should we deliver?',
            'address_placeholder' => 'City, street, building, apartment',
            'q8_label' => 'Question 8',
            'q8_title' => 'Cake price estimate',
            'final_note' => 'Final price is confirmed after checking print, decor and delivery address.',
            'phone' => 'Phone for confirmation',
            'name' => 'Name',
            'name_placeholder' => 'How should we address you?',
            'back' => 'Back',
            'next' => 'Next',
            'submit' => 'Send order',
            'sending' => 'Sending order...',
            'sent' => 'Order #%s has been sent. We will contact you to confirm.',
            'send_error' => 'Could not send the order',
            'summary_guests' => 'Guests',
            'summary_weight' => 'Weight',
            'summary_filling' => 'Filling',
            'summary_print' => 'Print',
            'summary_inscription' => 'Inscription',
            'summary_date' => 'Date',
            'summary_address' => 'Address',
            'not_selected' => 'Not selected',
            'not_set' => 'Not set',
        ],
        'es' => [
            'html_lang' => 'es',
            'title' => 'Configurador de pastel',
            'brand' => 'Tu Pastel',
            'brand_subtitle' => 'pedido simple en minutos',
            'eyebrow' => 'Pedido de pastel',
            'hero_title' => 'Configura tu pastel',
            'hero_copy' => 'Calculamos el peso por invitados y luego eliges relleno, impresión, texto, fecha y dirección.',
            'total_estimate' => 'Precio estimado',
            'q1_label' => 'Pregunta 1',
            'q1_title' => '¿Para cuántas personas es el pastel?',
            'guests' => 'Personas',
            'q2_label' => 'Pregunta 2',
            'q2_title' => 'Calculamos el peso',
            'enough' => 'Será suficiente',
            'weight_note' => 'Aprox. 200 g por persona, redondeado a 0.5 kg.',
            'weight_extra_note' => 'Puedes añadir extra si quieres un pastel más alto, más decoración o reserva.',
            'keep' => 'Dejar así',
            'q3_label' => 'Pregunta 3',
            'q3_title' => 'Relleno',
            'choose_this' => 'Este',
            'q4_label' => 'Pregunta 4',
            'q4_title' => '¿Impresión en el pastel?',
            'print_yes' => 'Sí, con impresión',
            'print_no' => 'No',
            'upload_print' => 'Sube la imagen para imprimir',
            'q5_label' => 'Pregunta 5',
            'q5_title' => '¿Texto en la base?',
            'yes' => 'Sí',
            'no' => 'No',
            'inscription_text' => '¿Qué texto?',
            'inscription_placeholder' => 'Por ejemplo: Feliz cumpleaños!',
            'q6_label' => 'Pregunta 6',
            'q6_title' => 'Fecha de entrega',
            'date_label' => '¿Cuándo necesitas el pastel?',
            'q7_label' => 'Pregunta 7',
            'q7_title' => 'Dirección de entrega',
            'address_label' => '¿Dónde entregarlo?',
            'address_placeholder' => 'Ciudad, calle, edificio, apartamento',
            'q8_label' => 'Pregunta 8',
            'q8_title' => 'Cálculo del precio',
            'final_note' => 'El precio final se confirma después de revisar impresión, decoración y dirección.',
            'phone' => 'Teléfono para confirmar',
            'name' => 'Nombre',
            'name_placeholder' => '¿Cómo podemos llamarte?',
            'back' => 'Atrás',
            'next' => 'Siguiente',
            'submit' => 'Enviar pedido',
            'sending' => 'Enviando pedido...',
            'sent' => 'Pedido #%s enviado. Te contactaremos para confirmar.',
            'send_error' => 'No se pudo enviar el pedido',
            'summary_guests' => 'Personas',
            'summary_weight' => 'Peso',
            'summary_filling' => 'Relleno',
            'summary_print' => 'Impresión',
            'summary_inscription' => 'Texto',
            'summary_date' => 'Fecha',
            'summary_address' => 'Dirección',
            'not_selected' => 'No seleccionado',
            'not_set' => 'No indicado',
        ],
        'ru' => [
            'html_lang' => 'ru',
            'title' => 'Конфигуратор торта',
            'brand' => 'Твой торт',
            'brand_subtitle' => 'простая заявка за пару минут',
            'eyebrow' => 'Кондитерская заявка',
            'hero_title' => 'Соберите торт',
            'hero_copy' => 'Сначала считаем вес по количеству гостей, затем выбираем вкус, печать, надпись, дату и адрес.',
            'total_estimate' => 'Итого ориентир',
            'q1_label' => 'Вопрос 1',
            'q1_title' => 'Для скольки человек торт?',
            'guests' => 'Гостей',
            'q2_label' => 'Вопрос 2',
            'q2_title' => 'Мы посчитали вес',
            'enough' => 'Будет достаточно',
            'weight_note' => 'По 200 г на человека с округлением до 0.5 кг.',
            'weight_extra_note' => 'Можно добавить запас, если нужен торт повыше, больше декора или хочется оставить кусочек на потом.',
            'keep' => 'Оставить так',
            'q3_label' => 'Вопрос 3',
            'q3_title' => 'Начинка',
            'choose_this' => 'Эта',
            'q4_label' => 'Вопрос 4',
            'q4_title' => 'Печать на торте?',
            'print_yes' => 'Да, будет печать',
            'print_no' => 'Нет',
            'upload_print' => 'Загрузите картинку для печати',
            'q5_label' => 'Вопрос 5',
            'q5_title' => 'Надпись на подложке?',
            'yes' => 'Да',
            'no' => 'Нет',
            'inscription_text' => 'Какая надпись?',
            'inscription_placeholder' => 'Например: С днем рождения!',
            'q6_label' => 'Вопрос 6',
            'q6_title' => 'Дата доставки',
            'date_label' => 'Когда нужен торт?',
            'q7_label' => 'Вопрос 7',
            'q7_title' => 'Адрес доставки',
            'address_label' => 'Куда доставить?',
            'address_placeholder' => 'Город, улица, дом, квартира',
            'q8_label' => 'Вопрос 8',
            'q8_title' => 'Расчет стоимости торта',
            'final_note' => 'Финальную цену подтвердим после проверки печати, декора и адреса.',
            'phone' => 'Телефон для подтверждения',
            'name' => 'Имя',
            'name_placeholder' => 'Как к вам обращаться',
            'back' => 'Назад',
            'next' => 'Дальше',
            'submit' => 'Отправить заявку',
            'sending' => 'Отправляем заявку...',
            'sent' => 'Заявка №%s отправлена. Мы свяжемся для подтверждения.',
            'send_error' => 'Не удалось отправить заявку',
            'summary_guests' => 'Гостей',
            'summary_weight' => 'Вес',
            'summary_filling' => 'Начинка',
            'summary_print' => 'Печать',
            'summary_inscription' => 'Надпись',
            'summary_date' => 'Дата',
            'summary_address' => 'Адрес',
            'not_selected' => 'Не выбрана',
            'not_set' => 'Не указано',
        ],
    ];
}

function app_fillings(string $lang): array
{
    $items = [
        ['id' => 'pistachio-raspberry', 'image' => 'assets/images/fillings/pistachio-raspberry.jpg', 'en' => ['Pistachio Raspberry', 'Pistachio sponge, raspberry layer and soft cream.'], 'es' => ['Pistacho y frambuesa', 'Bizcocho de pistacho, capa de frambuesa y crema suave.'], 'ru' => ['Фисташка-малина', 'Фисташковый бисквит, малиновая прослойка и нежный крем.']],
        ['id' => 'double-chocolate', 'image' => 'assets/images/fillings/double-chocolate.jpg', 'en' => ['Double Chocolate', 'Chocolate sponge with rich chocolate cream.'], 'es' => ['Doble chocolate', 'Bizcocho de chocolate con crema intensa de chocolate.'], 'ru' => ['Двойной шоколад', 'Шоколадный бисквит и плотный шоколадный крем.']],
        ['id' => 'snickers', 'image' => 'assets/images/fillings/snickers.jpg', 'en' => ['Snickers', 'Chocolate, caramel, peanuts and creamy filling.'], 'es' => ['Snickers', 'Chocolate, caramelo, cacahuete y crema.'], 'ru' => ['Сникерс', 'Шоколад, карамель, арахис и сливочный крем.']],
        ['id' => 'rafaello', 'image' => 'assets/images/fillings/rafaello.jpg', 'en' => ['Rafaello', 'Coconut, almond accent and light white cream.'], 'es' => ['Rafaello', 'Coco, toque de almendra y crema blanca ligera.'], 'ru' => ['Рафаэлло', 'Кокос, миндальный акцент и легкий белый крем.']],
        ['id' => 'mango-passion', 'image' => 'assets/images/fillings/mango-passion.jpg', 'en' => ['Mango Passion Fruit', 'Tropical fruit layer with bright acidity.'], 'es' => ['Mango maracuyá', 'Capa tropical con acidez fresca.'], 'ru' => ['Манго-маракуйя', 'Тропическая кислинка, фруктовая прослойка и воздушный крем.']],
        ['id' => 'red-velvet', 'image' => 'assets/images/fillings/red-velvet.jpg', 'en' => ['Red Velvet', 'Classic red sponge with cream cheese.'], 'es' => ['Red velvet', 'Bizcocho rojo clásico con crema de queso.'], 'ru' => ['Красный бархат', 'Классический красный бисквит и крем-чиз.']],
    ];

    return array_map(static function (array $item) use ($lang): array {
        return [
            'id' => $item['id'],
            'image' => $item['image'],
            'name' => $item[$lang][0],
            'description' => $item[$lang][1],
        ];
    }, $items);
}

function admin_email_allowed(string $email): bool
{
    $allowed = array_filter(array_map('trim', explode(',', ADMIN_EMAILS)));
    return $allowed !== [] && in_array(strtolower($email), array_map('strtolower', $allowed), true);
}

function token_hash(string $token): string
{
    return hash_hmac('sha256', $token, APP_SECRET);
}

function random_token(): string
{
    return bin2hex(random_bytes(32));
}

function save_uploaded_file(array $file, string $subdir): ?string
{
    if (empty($file['name']) || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
    $mime = (string)mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowed, true)) {
        throw new RuntimeException('Unsupported file type');
    }

    $uploadDir = __DIR__ . '/uploads/' . trim($subdir, '/');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
    $safeExt = preg_match('/^[a-z0-9]{2,5}$/', $ext) ? $ext : 'file';
    $fileName = date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.' . $safeExt;
    $target = $uploadDir . '/' . $fileName;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save upload');
    }

    return 'uploads/' . trim($subdir, '/') . '/' . $fileName;
}
