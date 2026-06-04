# Cake Configurator

PHP/MySQL cake order configurator with a Telegram bot webhook.

## Setup

1. Copy `config.example.php` to `config.php`.
2. Put database credentials, Telegram bot token, and site URL into `config.php`.
3. Import `schema.sql` or let the app create tables on first request.
4. Upload files to the `/tort/` web directory.
5. Set Telegram webhook:

```bash
https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://example.com/tort/telegram_webhook.php
```

## Main Files

- `index.php` - mobile-first web wizard.
- `submit_order.php` - web order endpoint.
- `telegram_webhook.php` - Telegram bot scenario.
- `assets/` - styles, scripts, logo, filling and design images.
- `schema.sql` - MySQL tables.
