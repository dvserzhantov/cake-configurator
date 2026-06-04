# Admin Guide

The admin panel is designed for confectioners and bakery managers.

## Login

Admin access uses magic links instead of passwords.

1. Open `/admin/`.
2. Enter an email listed in `ADMIN_EMAILS`.
3. Open the magic link from email.
4. The link expires after 30 minutes and can be used once.

## Dashboard

The dashboard shows:

- recent website orders
- recent Telegram orders
- customer cabinets
- files uploaded through cabinets

## Creating Customer Cabinets

Use the "Create Customer Cabinet" form in the dashboard.

Required fields:

- customer name
- email

Optional fields:

- phone
- company

After creation, the system displays a private cabinet link. Copy it immediately and send it to the customer through a trusted channel.

## Uploading Files for a Customer

Admins can upload order files into a selected customer cabinet. This is useful when orders arrive by phone, messenger, email, or offline conversation.

Allowed files:

- JPG
- PNG
- WEBP
- GIF
- PDF

## Configuration

Set these values in `config.php`:

- `APP_SECRET`
- `ADMIN_EMAILS`
- database credentials
- `SITE_URL`
