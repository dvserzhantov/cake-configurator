# Security Policy

## Supported Versions

Security fixes are applied to the latest tagged release and the `main` branch.

## Secrets

Do not commit real production credentials. The repository intentionally excludes `config.php`; use `config.example.php` as the public template and keep the real file on the server only.

Sensitive values include:

- MySQL host, database, user, and password
- Telegram bot token
- GitHub tokens
- `APP_SECRET`
- Customer cabinet private links

## Reporting a Vulnerability

Open a private communication channel with the repository owner before publishing exploit details. If GitHub private vulnerability reporting is enabled, use it. Otherwise, contact the maintainer from the repository profile.

Please include:

- Affected feature: configurator, bot, admin, cabinet, or deployment
- Steps to reproduce
- Impact
- Suggested fix, if known

## Operational Notes

- Rotate any token that was shared in chat, logs, or screenshots.
- Use a long random `APP_SECRET`.
- Limit `ADMIN_EMAILS` to trusted addresses.
- Treat customer cabinet links as private access links.
- Keep uploads restricted to images and PDFs.
