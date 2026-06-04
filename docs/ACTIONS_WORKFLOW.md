# GitHub Actions Workflow

The repository uses:

```text
.github/workflows/project-checks.yml
```

The workflow checks required files, accidental `config.php` commits, obvious secret leaks, and PHP syntax.

Reference content:

```yaml
name: Project checks

on:
  push:
    branches: [main]
  pull_request:
    branches: [main]

jobs:
  repository-health:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout
        uses: actions/checkout@v4

      - name: Check required files
        run: |
          test -f README.md
          test -f config.example.php
          test -f app.php
          test -f index.php
          test -f submit_order.php
          test -f telegram_webhook.php
          test -f schema.sql
          test -f admin/index.php
          test -f cabinet.php
          test -f mobile/package.json
          test -f mobile/capacitor.config.json
          test -f mobile/www/index.html
          test -f mobile/www/assets/mobile.css
          test -f mobile/www/assets/mobile.js

      - name: Ensure private config is not committed
        run: |
          if git ls-files | grep -E '(^|/)config\.php$'; then
            echo "config.php must not be committed"
            exit 1
          fi

      - name: Scan for obvious credential leaks
        run: |
          pattern='github''_pat_|[0-9]{8,10}:AA[A-Za-z0-9_-]{20,}'
          if grep -RInE "$pattern" --exclude-dir=.git .; then
            echo "Possible secret found"
            exit 1
          fi

      - name: PHP syntax check
        run: |
          find . -name "*.php" -not -path "./uploads/*" -print0 | xargs -0 -n1 php -l
```
