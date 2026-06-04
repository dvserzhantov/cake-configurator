# Cake Configurator

PHP/MySQL cake order configurator with a Telegram bot webhook.

## Start Here

- [User Guide](docs/USER_GUIDE.md) - how customers use the website, bot, and cabinet.
- [Admin Guide](docs/ADMIN_GUIDE.md) - how confectioners use magic-link admin and customer cabinets.
- [Deployment Guide](docs/DEPLOYMENT.md) - how to install on PHP/MySQL hosting.
- [Mobile App Guide](docs/MOBILE_APP.md) - how to build the iOS and Android app.
- [Roadmap](docs/ROADMAP.md) - current product direction and planned improvements.
- [Security Policy](SECURITY.md) - secrets, tokens, cabinet links, and vulnerability handling.
- [GitHub Tabs Guide](docs/GITHUB_TABS.md) - how to use this repository's Code, Issues, PRs, Actions, Projects, Wiki, Security, and Insights tabs.
- [Actions Workflow](.github/workflows/project-checks.yml) - CI checks for required files, PHP syntax, and obvious secret leaks.

## Project Value

This project helps customers order a custom cake without a long consultation at the very beginning. Instead of asking the user to know cake weight, technical decoration details, or filling names in advance, the configurator walks them through simple choices: number of guests, recommended cake weight, filling, print, inscription, delivery date, and address.

For customers, this lowers the barrier to placing an order. The first step is easy: choose how many people the cake is for. The system then suggests a suitable weight and gives clear options to add a little extra. Filling cards with photos and short descriptions make the choice more visual and less stressful. The same scenario works on the website and in Telegram, so users can order from the channel that feels most convenient.

For confectioners, the project turns messy chat requests into structured orders. Every request is saved with the key production details: guests, weight, filling, print file, inscription, delivery date, address, and estimated price. This saves time on repetitive questions, reduces missed details, and makes it easier to confirm the order, calculate workload, and plan production.

The result is a lightweight sales assistant for a cake business: simple for the customer, practical for the confectioner, and easy to deploy on standard PHP hosting.

## Version 1.1 Highlights

- English-first public configurator with language switcher for English, Spanish, and Russian.
- Mobile-first 8-step cake wizard: guests, calculated weight, filling, print, inscription, date, address, and price estimate.
- Magic-link admin authorization without passwords.
- Admin dashboard for recent web and Telegram orders.
- Customer cabinet creation from the admin dashboard.
- Private customer cabinet links for uploading order files, references, logos, and print images.
- Admin-side file upload into customer cabinets.

## Version 1.2 Mobile App

- Capacitor mobile app source in `mobile/`.
- One mobile wizard for iOS and Android.
- English, Spanish, and Russian language switcher.
- Order submission to the existing PHP/MySQL backend.
- Mobile CORS support for Capacitor WebView origins.
- Build instructions for Xcode and Android Studio.

## Setup

1. Copy `config.example.php` to `config.php`.
2. Put database credentials, Telegram bot token, and site URL into `config.php`.
3. Set `APP_SECRET` to a long random string.
4. Set `ADMIN_EMAILS` to a comma-separated list of admin email addresses allowed to receive magic links.
5. Import `schema.sql` or let the app create tables on first request.
6. Upload files to the `/tort/` web directory.
7. Set Telegram webhook:

```bash
https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://example.com/tort/telegram_webhook.php
```

## Main Files

- `index.php` - mobile-first web wizard.
- `submit_order.php` - web order endpoint.
- `telegram_webhook.php` - Telegram bot scenario.
- `admin/` - magic-link admin dashboard.
- `cabinet.php` - customer cabinet upload page.
- `app.php` - shared database, i18n, schema and helper functions.
- `assets/` - styles, scripts, logo, filling and design images.
- `schema.sql` - MySQL tables.
- `mobile/` - Capacitor mobile app for iOS and Android.

## GitHub Collaboration

This repository includes:

- Issue templates for bugs, features, and setup help.
- Pull request template for safer reviews.
- GitHub Actions checks for required files, PHP syntax, and obvious secret leaks.
- Security policy for production tokens, database credentials, and private cabinet links.
- Documentation for users, admins, deployment, and roadmap.
