# Contributing

Thank you for helping improve Cake Configurator.

## Project Goals

The project is built for small bakeries and confectioners who need a simple way to collect structured cake orders from a website and Telegram without forcing customers through a complicated form.

Changes should support at least one of these goals:

- Make ordering easier for customers
- Save time for confectioners
- Reduce missing order details
- Improve deployment on standard PHP/MySQL hosting
- Improve multilingual support

## Development Rules

- Never commit `config.php` or real credentials.
- Keep the public configurator mobile-first.
- Keep customer-facing text clear and short.
- Keep admin tools practical and dense.
- Update `schema.sql` when adding tables or columns.
- Update `README.md` or `docs/` when behavior changes.

## Pull Requests

Use the pull request template and include:

- What changed
- Which part of the product is affected
- How you tested it
- Screenshots for UI changes

## Local Setup

Copy `config.example.php` to `config.php`, add local credentials, import `schema.sql`, and run the project on a PHP-enabled web server.
