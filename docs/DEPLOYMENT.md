# Deployment Guide

The project is designed for ordinary PHP/MySQL hosting.

## Requirements

- PHP 8+
- PDO MySQL
- cURL for Telegram API calls
- MySQL or MariaDB
- Ability to upload files

## Files

Upload the repository contents to the web directory, then create a private `config.php` from `config.example.php`.

Do not commit or publicly expose `config.php`.

## Database

Import `schema.sql` or let the app create tables on first request.

Tables include:

- `cake_orders`
- `bot_sessions`
- `admin_magic_links`
- `customer_cabinets`
- `cabinet_order_uploads`

## Telegram Webhook

After setting `TELEGRAM_BOT_TOKEN` and `SITE_URL`, set the webhook:

```bash
https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://example.com/tort/telegram_webhook.php
```

## Admin

Open:

```text
https://example.com/tort/admin/
```

Only emails from `ADMIN_EMAILS` can request a login link.

## Uploads

The project stores uploaded files under `uploads/`. Keep PHP execution disabled in that folder.
