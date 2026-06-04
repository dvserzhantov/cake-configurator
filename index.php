<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$options = configurator_options();
$assetVersion = (string)max(
    filemtime(__DIR__ . '/assets/css/style.css') ?: time(),
    filemtime(__DIR__ . '/assets/js/configurator.js') ?: time()
);
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Конфигуратор торта</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= htmlspecialchars($assetVersion) ?>">
</head>
<body>
<main class="app-shell">
    <header class="topbar">
        <a class="logo" href="./" aria-label="Торт на заказ">
            <img src="assets/images/cake-logo.svg" alt="">
            <span>
                <strong>Твой торт</strong>
                <small>простая заявка за пару минут</small>
            </span>
        </a>
    </header>

    <section class="workspace" aria-label="Конфигуратор торта">
        <aside class="cake-preview">
            <div class="preview-copy">
                <p class="eyebrow">Кондитерская заявка</p>
                <h1>Соберите торт</h1>
                <p>Сначала считаем вес по количеству гостей, затем выбираем вкус, печать, надпись, дату и адрес.</p>
            </div>
            <img class="hero-cake" src="assets/images/designs/photo-cake-berries.jpg" alt="Торт с ягодами">
            <div class="summary-panel">
                <div class="summary-list" id="summaryList"></div>
                <div class="price-box">
                    <span>Итого ориентир</span>
                    <strong id="priceValue">4500 ₽</strong>
                </div>
            </div>
        </aside>

        <form class="configurator" id="cakeForm" enctype="multipart/form-data">
            <nav class="steps" aria-label="Шаги">
                <button type="button" class="step-tab active" data-step-target="0">1</button>
                <button type="button" class="step-tab" data-step-target="1">2</button>
                <button type="button" class="step-tab" data-step-target="2">3</button>
                <button type="button" class="step-tab" data-step-target="3">4</button>
                <button type="button" class="step-tab" data-step-target="4">5</button>
                <button type="button" class="step-tab" data-step-target="5">6</button>
                <button type="button" class="step-tab" data-step-target="6">7</button>
                <button type="button" class="step-tab" data-step-target="7">8</button>
            </nav>

            <section class="step active" data-step="0">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 1</p>
                    <h2>Для скольки человек торт?</h2>
                </div>
                <div class="people-large">
                    <button type="button" class="round-btn" data-people-minus>-</button>
                    <label class="people-input">
                        <span>Гостей</span>
                        <input type="number" name="people_count" min="1" max="80" value="8" required>
                    </label>
                    <button type="button" class="round-btn" data-people-plus>+</button>
                </div>
                <div class="quick-picks">
                    <button type="button" data-people="6">6</button>
                    <button type="button" data-people="10">10</button>
                    <button type="button" data-people="15">15</button>
                    <button type="button" data-people="20">20</button>
                </div>
                <input type="hidden" name="servings" value="8 человек">
                <input type="hidden" name="theme" value="Торт на заказ">
                <input type="hidden" name="delivery_time" value="09:00">
            </section>

            <section class="step" data-step="1">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 2</p>
                    <h2>Мы посчитали вес</h2>
                </div>
                <div class="weight-result">
                    <span>Будет достаточно</span>
                    <strong id="weightValue">2 кг</strong>
                    <small id="weightExplain">По 200 г на человека с небольшим округлением.</small>
                </div>
                <p class="step-note">Можно добавить запас, если нужен торт повыше, больше декора или хочется оставить кусочек на потом.</p>
                <div class="weight-adds">
                    <button type="button" data-add-weight="0">Оставить так</button>
                    <button type="button" data-add-weight="0.5">+ 0.5 кг</button>
                    <button type="button" data-add-weight="1">+ 1 кг</button>
                    <button type="button" data-add-weight="2">+ 2 кг</button>
                </div>
                <input type="hidden" name="weight_kg" value="2">
            </section>

            <section class="step" data-step="2">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 3</p>
                    <h2>Начинка</h2>
                </div>
                <div class="option-grid fillings">
                    <?php foreach (array_slice($options['fillings'], 0, 6) as $index => $filling): ?>
                        <label class="option-card">
                            <input type="radio" name="filling" value="<?= htmlspecialchars($filling['name']) ?>" <?= $index === 0 ? 'checked' : '' ?> required>
                            <img src="<?= htmlspecialchars($filling['image']) ?>" alt="<?= htmlspecialchars($filling['name']) ?>">
                            <strong><?= htmlspecialchars($filling['name']) ?></strong>
                            <small><?= htmlspecialchars($filling['description']) ?></small>
                            <span class="choose-label">Эта</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="step" data-step="3">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 4</p>
                    <h2>Печать на торте?</h2>
                </div>
                <div class="yesno">
                    <label><input type="radio" name="decor" value="Печать изображения" checked><span>Да, будет печать</span></label>
                    <label><input type="radio" name="decor" value="Без печати"><span>Нет</span></label>
                </div>
                <label class="field print-file" data-print-file>
                    <span>Загрузите картинку для печати</span>
                    <input type="file" name="reference_file" accept="image/*,.pdf">
                </label>
            </section>

            <section class="step" data-step="4">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 5</p>
                    <h2>Надпись на подложке?</h2>
                </div>
                <div class="yesno">
                    <label><input type="radio" name="inscription_needed" value="yes"><span>Да</span></label>
                    <label><input type="radio" name="inscription_needed" value="no" checked><span>Нет</span></label>
                </div>
                <label class="field inscription-field" data-inscription-field hidden>
                    <span>Какая надпись?</span>
                    <input type="text" name="inscription" placeholder="Например: С днем рождения!">
                </label>
            </section>

            <section class="step" data-step="5">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 6</p>
                    <h2>Дата доставки</h2>
                </div>
                <label class="field date-big">
                    <span>Когда нужен торт?</span>
                    <input type="date" name="delivery_date" required>
                </label>
            </section>

            <section class="step" data-step="6">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 7</p>
                    <h2>Адрес доставки</h2>
                </div>
                <label class="field">
                    <span>Куда доставить?</span>
                    <input type="text" name="delivery_address" placeholder="Город, улица, дом, квартира" required>
                </label>
                <input type="hidden" name="delivery_type" value="Доставка">
            </section>

            <section class="step" data-step="7">
                <div class="section-head">
                    <p class="eyebrow">Вопрос 8</p>
                    <h2>Расчет стоимости торта</h2>
                </div>
                <div class="final-total">
                    <span>Ориентировочная стоимость</span>
                    <strong id="finalPrice">4500 ₽</strong>
                    <small>Финальную цену подтвердим после проверки печати, декора и адреса.</small>
                </div>
                <div class="grid two">
                    <label class="field">
                        <span>Телефон для подтверждения</span>
                        <input type="tel" name="phone" placeholder="+7 916 070-15-80" required>
                    </label>
                    <label class="field">
                        <span>Имя</span>
                        <input type="text" name="customer_name" placeholder="Как к вам обращаться">
                    </label>
                </div>
                <input type="hidden" name="comment" value="">
            </section>

            <div class="form-actions">
                <button type="button" class="ghost" id="prevStep">Назад</button>
                <button type="button" class="primary" id="nextStep">Дальше</button>
                <button type="submit" class="primary submit" id="submitOrder">Отправить заявку</button>
            </div>
            <p class="form-status" id="formStatus" role="status"></p>
        </form>
    </section>
</main>
<script>
    window.CONFIGURATOR_DATA = <?= json_encode([
        'basePricePerKg' => BASE_PRICE_PER_KG,
        'fillings' => $options['fillings'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="assets/js/configurator.js?v=<?= htmlspecialchars($assetVersion) ?>"></script>
</body>
</html>
