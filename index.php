<?php
declare(strict_types=1);
require __DIR__ . '/app.php';

$lang = current_lang();
$fillings = app_fillings($lang);
$assetVersion = (string)max(
    filemtime(__DIR__ . '/assets/css/style.css') ?: time(),
    filemtime(__DIR__ . '/assets/js/configurator.js') ?: time()
);
?>
<!doctype html>
<html lang="<?= htmlspecialchars(t('html_lang', $lang)) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(t('title', $lang)) ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= htmlspecialchars($assetVersion) ?>">
</head>
<body>
<main class="app-shell">
    <header class="topbar">
        <a class="logo" href="./" aria-label="Торт на заказ">
            <img src="assets/images/cake-logo.svg" alt="">
            <span>
                <strong><?= htmlspecialchars(t('brand', $lang)) ?></strong>
                <small><?= htmlspecialchars(t('brand_subtitle', $lang)) ?></small>
            </span>
        </a>
        <nav class="lang-switch" aria-label="Language">
            <?php foreach (supported_langs() as $code): ?>
                <a class="<?= $code === $lang ? 'active' : '' ?>" href="?lang=<?= htmlspecialchars($code) ?>"><?= strtoupper(htmlspecialchars($code)) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section class="workspace" aria-label="Конфигуратор торта">
        <aside class="cake-preview">
            <div class="preview-copy">
                <p class="eyebrow"><?= htmlspecialchars(t('eyebrow', $lang)) ?></p>
                <h1><?= htmlspecialchars(t('hero_title', $lang)) ?></h1>
                <p><?= htmlspecialchars(t('hero_copy', $lang)) ?></p>
            </div>
            <img class="hero-cake" src="assets/images/designs/photo-cake-berries.jpg" alt="Торт с ягодами">
            <div class="summary-panel">
                <div class="summary-list" id="summaryList"></div>
                <div class="price-box">
                    <span><?= htmlspecialchars(t('total_estimate', $lang)) ?></span>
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
                    <p class="eyebrow"><?= htmlspecialchars(t('q1_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q1_title', $lang)) ?></h2>
                </div>
                <div class="people-large">
                    <button type="button" class="round-btn" data-people-minus>-</button>
                    <label class="people-input">
                        <span><?= htmlspecialchars(t('guests', $lang)) ?></span>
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
                    <p class="eyebrow"><?= htmlspecialchars(t('q2_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q2_title', $lang)) ?></h2>
                </div>
                <div class="weight-result">
                    <span><?= htmlspecialchars(t('enough', $lang)) ?></span>
                    <strong id="weightValue">2 кг</strong>
                    <small id="weightExplain">По 200 г на человека с небольшим округлением.</small>
                </div>
                <p class="step-note"><?= htmlspecialchars(t('weight_extra_note', $lang)) ?></p>
                <div class="weight-adds">
                    <button type="button" data-add-weight="0"><?= htmlspecialchars(t('keep', $lang)) ?></button>
                    <button type="button" data-add-weight="0.5">+ 0.5 кг</button>
                    <button type="button" data-add-weight="1">+ 1 кг</button>
                    <button type="button" data-add-weight="2">+ 2 кг</button>
                </div>
                <input type="hidden" name="weight_kg" value="2">
            </section>

            <section class="step" data-step="2">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q3_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q3_title', $lang)) ?></h2>
                </div>
                <div class="option-grid fillings">
                    <?php foreach ($fillings as $index => $filling): ?>
                        <label class="option-card">
                            <input type="radio" name="filling" value="<?= htmlspecialchars($filling['name']) ?>" <?= $index === 0 ? 'checked' : '' ?> required>
                            <img src="<?= htmlspecialchars($filling['image']) ?>" alt="<?= htmlspecialchars($filling['name']) ?>">
                            <strong><?= htmlspecialchars($filling['name']) ?></strong>
                            <small><?= htmlspecialchars($filling['description']) ?></small>
                            <span class="choose-label"><?= htmlspecialchars(t('choose_this', $lang)) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="step" data-step="3">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q4_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q4_title', $lang)) ?></h2>
                </div>
                <div class="yesno">
                    <label><input type="radio" name="decor" value="<?= htmlspecialchars(t('print_yes', $lang)) ?>" checked><span><?= htmlspecialchars(t('print_yes', $lang)) ?></span></label>
                    <label><input type="radio" name="decor" value="<?= htmlspecialchars(t('print_no', $lang)) ?>"><span><?= htmlspecialchars(t('print_no', $lang)) ?></span></label>
                </div>
                <label class="field print-file" data-print-file>
                    <span><?= htmlspecialchars(t('upload_print', $lang)) ?></span>
                    <input type="file" name="reference_file" accept="image/*,.pdf">
                </label>
            </section>

            <section class="step" data-step="4">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q5_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q5_title', $lang)) ?></h2>
                </div>
                <div class="yesno">
                    <label><input type="radio" name="inscription_needed" value="yes"><span><?= htmlspecialchars(t('yes', $lang)) ?></span></label>
                    <label><input type="radio" name="inscription_needed" value="no" checked><span><?= htmlspecialchars(t('no', $lang)) ?></span></label>
                </div>
                <label class="field inscription-field" data-inscription-field hidden>
                    <span><?= htmlspecialchars(t('inscription_text', $lang)) ?></span>
                    <input type="text" name="inscription" placeholder="<?= htmlspecialchars(t('inscription_placeholder', $lang)) ?>">
                </label>
            </section>

            <section class="step" data-step="5">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q6_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q6_title', $lang)) ?></h2>
                </div>
                <label class="field date-big">
                    <span><?= htmlspecialchars(t('date_label', $lang)) ?></span>
                    <input type="date" name="delivery_date" required>
                </label>
            </section>

            <section class="step" data-step="6">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q7_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q7_title', $lang)) ?></h2>
                </div>
                <label class="field">
                    <span><?= htmlspecialchars(t('address_label', $lang)) ?></span>
                    <input type="text" name="delivery_address" placeholder="<?= htmlspecialchars(t('address_placeholder', $lang)) ?>" required>
                </label>
                <input type="hidden" name="delivery_type" value="Доставка">
            </section>

            <section class="step" data-step="7">
                <div class="section-head">
                    <p class="eyebrow"><?= htmlspecialchars(t('q8_label', $lang)) ?></p>
                    <h2><?= htmlspecialchars(t('q8_title', $lang)) ?></h2>
                </div>
                <div class="final-total">
                    <span><?= htmlspecialchars(t('total_estimate', $lang)) ?></span>
                    <strong id="finalPrice">4500 ₽</strong>
                    <small><?= htmlspecialchars(t('final_note', $lang)) ?></small>
                </div>
                <div class="grid two">
                    <label class="field">
                        <span><?= htmlspecialchars(t('phone', $lang)) ?></span>
                        <input type="tel" name="phone" placeholder="+7 916 070-15-80" required>
                    </label>
                    <label class="field">
                        <span><?= htmlspecialchars(t('name', $lang)) ?></span>
                        <input type="text" name="customer_name" placeholder="<?= htmlspecialchars(t('name_placeholder', $lang)) ?>">
                    </label>
                </div>
                <input type="hidden" name="comment" value="">
            </section>

            <div class="form-actions">
                <button type="button" class="ghost" id="prevStep"><?= htmlspecialchars(t('back', $lang)) ?></button>
                <button type="button" class="primary" id="nextStep"><?= htmlspecialchars(t('next', $lang)) ?></button>
                <button type="submit" class="primary submit" id="submitOrder"><?= htmlspecialchars(t('submit', $lang)) ?></button>
            </div>
            <p class="form-status" id="formStatus" role="status"></p>
        </form>
    </section>
</main>
<script>
    window.CONFIGURATOR_DATA = <?= json_encode([
        'basePricePerKg' => BASE_PRICE_PER_KG,
        'lang' => $lang,
        'copy' => translations()[$lang],
        'fillings' => $fillings,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="assets/js/configurator.js?v=<?= htmlspecialchars($assetVersion) ?>"></script>
</body>
</html>
