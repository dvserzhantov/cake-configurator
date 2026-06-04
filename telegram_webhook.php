<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

function tg_api(string $method, array $params): array
{
    $url = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/' . $method;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_POSTFIELDS => $params,
    ]);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode((string)$result, true) ?: ['ok' => false];
}

function tg_message(int $chatId, string $text, ?array $keyboard = null): void
{
    $params = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML',
    ];
    if ($keyboard !== null) {
        $params['reply_markup'] = json_encode($keyboard, JSON_UNESCAPED_UNICODE);
    }
    tg_api('sendMessage', $params);
}

function tg_photo(int $chatId, string $photoUrl, string $caption, ?array $keyboard = null): void
{
    $params = [
        'chat_id' => $chatId,
        'photo' => $photoUrl,
        'caption' => $caption,
        'parse_mode' => 'HTML',
    ];
    if ($keyboard !== null) {
        $params['reply_markup'] = json_encode($keyboard, JSON_UNESCAPED_UNICODE);
    }
    tg_api('sendPhoto', $params);
}

function keyboard(array $rows, bool $oneTime = true): array
{
    return [
        'keyboard' => array_map(static fn(array $row): array => array_map(static fn(string $text): array => ['text' => $text], $row), $rows),
        'resize_keyboard' => true,
        'one_time_keyboard' => $oneTime,
    ];
}

function inline_keyboard(array $rows): array
{
    return ['inline_keyboard' => $rows];
}

function session_get(int $chatId): array
{
    $stmt = db()->prepare('SELECT state, payload FROM bot_sessions WHERE chat_id = :chat_id');
    $stmt->execute([':chat_id' => $chatId]);
    $row = $stmt->fetch();
    if (!$row) {
        return ['state' => 'people', 'payload' => []];
    }
    return [
        'state' => $row['state'],
        'payload' => json_decode((string)$row['payload'], true) ?: [],
    ];
}

function session_save(int $chatId, string $state, array $payload): void
{
    $stmt = db()->prepare('
        INSERT INTO bot_sessions (chat_id, state, payload)
        VALUES (:chat_id, :state, :payload)
        ON DUPLICATE KEY UPDATE state = VALUES(state), payload = VALUES(payload), updated_at = CURRENT_TIMESTAMP
    ');
    $stmt->execute([
        ':chat_id' => $chatId,
        ':state' => $state,
        ':payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);
}

function session_delete(int $chatId): void
{
    $stmt = db()->prepare('DELETE FROM bot_sessions WHERE chat_id = :chat_id');
    $stmt->execute([':chat_id' => $chatId]);
}

function filling_by_id(string $id): ?array
{
    foreach (configurator_options()['fillings'] as $filling) {
        if ($filling['id'] === $id) {
            return $filling;
        }
    }
    return null;
}

function send_filling_cards(int $chatId): void
{
    tg_message($chatId, 'Выберите начинку. Под каждой карточкой есть кнопка <b>Эта</b>.');
    foreach (array_slice(configurator_options()['fillings'], 0, 6) as $filling) {
        $url = rtrim(SITE_URL, '/') . '/' . $filling['image'];
        $caption = '<b>' . htmlspecialchars($filling['name']) . "</b>\n" . htmlspecialchars($filling['description']);
        tg_photo($chatId, $url, $caption, inline_keyboard([[
            ['text' => 'Эта', 'callback_data' => 'fill:' . $filling['id']],
        ]]));
    }
}

function order_summary(array $payload): string
{
    $weight = (float)($payload['weight_kg'] ?? 2);
    $price = calculate_price($weight);
    return "Расчет стоимости торта:\n\n"
        . "Гостей: " . htmlspecialchars((string)($payload['servings'] ?? '')) . "\n"
        . "Вес: " . htmlspecialchars((string)$weight) . " кг\n"
        . "Начинка: " . htmlspecialchars((string)($payload['filling'] ?? '')) . "\n"
        . "Печать: " . htmlspecialchars((string)($payload['decor'] ?? '')) . "\n"
        . "Надпись: " . htmlspecialchars((string)($payload['inscription'] ?? 'Нет')) . "\n"
        . "Дата: " . htmlspecialchars((string)($payload['delivery_date'] ?? '')) . "\n"
        . "Адрес: " . htmlspecialchars((string)($payload['delivery_address'] ?? '')) . "\n\n"
        . "<b>Ориентир: " . $price . " ₽</b>\n"
        . "Финальную цену подтвердим после проверки деталей.";
}

function save_telegram_order(int $chatId, array $from, array $payload): int
{
    $weight = (float)($payload['weight_kg'] ?? 2);
    $stmt = db()->prepare("
        INSERT INTO cake_orders (
            source, customer_name, phone, telegram_user_id, telegram_chat_id, delivery_date,
            delivery_time, weight_kg, servings, filling, theme, decor, inscription,
            delivery_type, delivery_address, comment, uploaded_file_path, estimated_price, raw_payload
        ) VALUES (
            'telegram', :customer_name, :phone, :telegram_user_id, :telegram_chat_id, :delivery_date,
            :delivery_time, :weight_kg, :servings, :filling, :theme, :decor, :inscription,
            :delivery_type, :delivery_address, :comment, :uploaded_file_path, :estimated_price, :raw_payload
        )
    ");
    $stmt->execute([
        ':customer_name' => $from['first_name'] ?? 'Telegram',
        ':phone' => $payload['phone'] ?? '',
        ':telegram_user_id' => $from['id'] ?? null,
        ':telegram_chat_id' => $chatId,
        ':delivery_date' => $payload['delivery_date'] ?? null,
        ':delivery_time' => '09:00',
        ':weight_kg' => $weight,
        ':servings' => $payload['servings'] ?? null,
        ':filling' => $payload['filling'] ?? 'Не выбрано',
        ':theme' => 'Торт на заказ',
        ':decor' => $payload['decor'] ?? null,
        ':inscription' => $payload['inscription'] ?? null,
        ':delivery_type' => 'Доставка',
        ':delivery_address' => $payload['delivery_address'] ?? null,
        ':comment' => null,
        ':uploaded_file_path' => $payload['telegram_file_id'] ?? null,
        ':estimated_price' => calculate_price($weight),
        ':raw_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);
    return (int)db()->lastInsertId();
}

function ask_people(int $chatId): void
{
    tg_message($chatId, 'Для скольки человек торт?', keyboard([['6', '10', '15', '20'], ['Отменить']], false));
}

try {
    ensure_schema();
    $update = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];

    if (isset($update['callback_query'])) {
        $callback = $update['callback_query'];
        $chatId = (int)$callback['message']['chat']['id'];
        $data = (string)($callback['data'] ?? '');
        $from = $callback['from'] ?? [];
        $session = session_get($chatId);
        $payload = $session['payload'];

        if (strpos($data, 'fill:') === 0 && $session['state'] === 'filling') {
            $filling = filling_by_id(substr($data, 5));
            if ($filling) {
                $payload['filling'] = $filling['name'];
                session_save($chatId, 'print', $payload);
                tg_api('answerCallbackQuery', ['callback_query_id' => $callback['id'], 'text' => 'Начинка выбрана']);
                tg_message($chatId, 'Печать на торте?', keyboard([['Да', 'Нет'], ['Отменить']]));
            }
        }

        echo 'OK';
        exit;
    }

    $message = $update['message'] ?? $update['edited_message'] ?? null;
    if (!$message || empty($message['chat']['id'])) {
        echo 'OK';
        exit;
    }

    $chatId = (int)$message['chat']['id'];
    $from = $message['from'] ?? [];
    $text = clean_text($message['text'] ?? '', 1000);
    $session = session_get($chatId);
    $payload = $session['payload'];
    $state = $session['state'];

    if ($text === '/start' || $text === 'Новая заявка') {
        session_save($chatId, 'people', []);
        ask_people($chatId);
        echo 'OK';
        exit;
    }

    if ($text === '/cancel' || $text === 'Отменить') {
        session_delete($chatId);
        tg_message($chatId, 'Заявку сбросили. Для новой заявки нажмите /start.', keyboard([['Новая заявка']], false));
        echo 'OK';
        exit;
    }

    switch ($state) {
        case 'people':
            $people = (int)preg_replace('/\D+/', '', $text);
            if ($people < 1) {
                ask_people($chatId);
                break;
            }
            $weight = recommended_weight_for_people($people);
            $payload['people_count'] = $people;
            $payload['servings'] = $people . ' человек';
            $payload['base_weight_kg'] = $weight;
            $payload['weight_kg'] = $weight;
            session_save($chatId, 'weight_adjust', $payload);
            tg_message(
                $chatId,
                "Посчитали: для {$people} человек будет достаточно <b>{$weight} кг</b>.\nХотите добавить запас?",
                keyboard([['Оставить'], ['+ 0.5 кг', '+ 1 кг', '+ 2 кг'], ['Отменить']])
            );
            break;

        case 'weight_adjust':
            $extra = 0.0;
            if (strpos($text, '0.5') !== false || strpos($text, '0,5') !== false) {
                $extra = 0.5;
            } elseif (strpos($text, '1') !== false) {
                $extra = 1.0;
            } elseif (strpos($text, '2') !== false) {
                $extra = 2.0;
            }
            $payload['weight_kg'] = (float)($payload['base_weight_kg'] ?? 2) + $extra;
            session_save($chatId, 'filling', $payload);
            send_filling_cards($chatId);
            break;

        case 'filling':
            tg_message($chatId, 'Нажмите кнопку <b>Эта</b> под выбранной начинкой.');
            break;

        case 'print':
            if ($text === 'Да' || $text === 'да') {
                $payload['decor'] = 'Печать изображения';
                session_save($chatId, 'print_upload', $payload);
                tg_message($chatId, 'Загрузите картинку для печати. Можно отправить фото или файл.', keyboard([['Отменить']], false));
            } else {
                $payload['decor'] = 'Без печати';
                session_save($chatId, 'inscription_yes', $payload);
                tg_message($chatId, 'Надпись на подложке?', keyboard([['Да', 'Нет'], ['Отменить']]));
            }
            break;

        case 'print_upload':
            if (!empty($message['photo'])) {
                $photos = $message['photo'];
                $best = end($photos);
                $payload['telegram_file_id'] = $best['file_id'] ?? null;
            } elseif (!empty($message['document'])) {
                $payload['telegram_file_id'] = $message['document']['file_id'] ?? null;
            } else {
                tg_message($chatId, 'Пришлите картинку фото/файлом.');
                break;
            }
            session_save($chatId, 'inscription_yes', $payload);
            tg_message($chatId, 'Надпись на подложке?', keyboard([['Да', 'Нет'], ['Отменить']]));
            break;

        case 'inscription_yes':
            if ($text === 'Да' || $text === 'да') {
                session_save($chatId, 'inscription_text', $payload);
                tg_message($chatId, 'Какая надпись нужна?');
            } else {
                $payload['inscription'] = '';
                session_save($chatId, 'delivery_date', $payload);
                tg_message($chatId, 'Дата доставки? Например: 2026-06-05.');
            }
            break;

        case 'inscription_text':
            $payload['inscription'] = $text;
            session_save($chatId, 'delivery_date', $payload);
            tg_message($chatId, 'Дата доставки? Например: 2026-06-05.');
            break;

        case 'delivery_date':
            $payload['delivery_date'] = $text;
            session_save($chatId, 'delivery_address', $payload);
            tg_message($chatId, 'Адрес доставки?');
            break;

        case 'delivery_address':
            $payload['delivery_address'] = $text;
            session_save($chatId, 'phone', $payload);
            tg_message($chatId, order_summary($payload) . "\n\nОставьте телефон для подтверждения заявки.");
            break;

        case 'phone':
            $payload['phone'] = $text;
            $orderId = save_telegram_order($chatId, $from, $payload);
            session_delete($chatId);
            tg_message($chatId, "Спасибо! Заявка №{$orderId} отправлена. Мы свяжемся для подтверждения.", keyboard([['Новая заявка']], false));
            if (TELEGRAM_MANAGER_CHAT_ID !== '') {
                tg_message((int)TELEGRAM_MANAGER_CHAT_ID, "Новая заявка №{$orderId} из Telegram\n\n" . order_summary($payload));
            }
            break;

        default:
            session_save($chatId, 'people', []);
            ask_people($chatId);
            break;
    }

    echo 'OK';
} catch (Throwable $e) {
    http_response_code(200);
    echo 'OK';
}
