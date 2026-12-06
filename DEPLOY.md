# Development & Deployment Guide

## Repository Scope
This repository tracks the main website source code synced from `/opt/bitnami/nginx/html` on the AWS Bitnami server (`34.229.246.84`).

Excluded from Git (managed directly on the server):
- Secret/config files: `db_app_config.php`, `db_glossary_config.php`, `.env`, `.indexnow_key`
- Dependencies & runtime artifacts: `vendor/`, `_analytics_cfs/`, `*.log`, `*.sql`, `*.sqlite`, `*.db`
- Historical backup files: `*.bak*`, `bak_*`, `*.pre-*`, `*.dead-*`

Template files (`db_app_config.php.example`, `db_glossary_config.php.example`) document the required constants, including `CFS_SMTP_PASS` for `donate.php` and `commercial/business-model-v1/backend/inquiry_lib.php`.

## Workflow

1. Develop and test changes locally in `/Users/aaronkliu/Documents/project/cfs`.
2. Commit and push to GitHub:
   ```bash
   git add .
   git commit -m "Describe your change"
   git push origin master
   ```
3. Preview deployment to AWS Bitnami:
   ```bash
   ./deploy.sh --dry-run
   ```
4. Deploy to AWS Bitnami:
   ```bash
   ./deploy.sh
   ```

> **Note:** `deploy.sh` excludes server-only secrets, `vendor/`, logs, and backup files, and does not delete remote files unless `--delete` is explicitly passed. Pass `--allow-dirty` if you need to test-deploy before committing.
