#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REMOTE_USER="${CFS_REMOTE_USER:-bitnami}"
REMOTE_HOST="${CFS_REMOTE_HOST:-34.229.246.84}"
REMOTE_DIR="${CFS_REMOTE_DIR:-/opt/bitnami/nginx/html}"
SSH_KEY="${CFS_SSH_KEY:-/Users/aaronkliu/Documents/aws/aws/aaron.pem}"

DRY_RUN=0
USE_DELETE=0
ALLOW_DIRTY=0

for arg in "$@"; do
  case "$arg" in
    --dry-run|-n)
      DRY_RUN=1
      ;;
    --delete)
      USE_DELETE=1
      ;;
    --allow-dirty)
      ALLOW_DIRTY=1
      ;;
    --help|-h)
      cat <<'EOF'
Usage: ./deploy.sh [options]

Sync local website source files to the AWS Bitnami server via rsync/ssh.

Options:
  -n, --dry-run      Preview changes without modifying the remote server
      --delete       Delete remote files not present locally (protected paths still kept)
      --allow-dirty  Allow deploying even if local git has uncommitted changes
  -h, --help         Show this help message

Environment overrides:
  CFS_SSH_KEY        Path to SSH private key (default: /Users/aaronkliu/Documents/aws/aws/aaron.pem)
  CFS_REMOTE_USER    SSH user (default: bitnami)
  CFS_REMOTE_HOST    Server IP or hostname (default: 34.229.246.84)
  CFS_REMOTE_DIR     Remote web root (default: /opt/bitnami/nginx/html)
EOF
      exit 0
      ;;
    *)
      echo "Unknown option: $arg" >&2
      exit 1
      ;;
  esac
done

if [[ ! -f "$SSH_KEY" ]]; then
  echo "Error: SSH key not found at $SSH_KEY" >&2
  exit 1
fi

if [[ "$ALLOW_DIRTY" -eq 0 && "$DRY_RUN" -eq 0 ]] && git -C "$SCRIPT_DIR" rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  if [[ -n "$(git -C "$SCRIPT_DIR" status --porcelain)" ]]; then
    echo "Warning: You have uncommitted local changes in $SCRIPT_DIR."
    echo "Commit & push first, or re-run with --allow-dirty (or --dry-run to preview)."
    exit 1
  fi
fi

RSYNC_OPTS=(
  -avz
  --no-owner
  --no-group
  --omit-dir-times
  --itemize-changes
  -e "ssh -i $SSH_KEY"
  --exclude=".git/"
  --exclude=".gitignore"
  --exclude=".DS_Store"
  --exclude="deploy.sh"
  --exclude="DEPLOY.md"
  --exclude="*.example"
  --exclude="db_app_config.php"
  --exclude="db_glossary_config.php"
  --exclude=".env"
  --exclude=".env.*"
  --exclude=".indexnow_key"
  --exclude=".htpasswd*"
  --exclude="vendor/"
  --exclude="node_modules/"
  --exclude="_analytics_cfs/"
  --exclude="*.log"
  --include="commercial/business-model-v1/migrations/*.sql"
  --exclude="*.sql"
  --exclude="*.sqlite"
  --exclude="*.db"
  --exclude="*.bak"
  --exclude="*.bak*"
  --exclude="bak_*"
  --exclude="*.pre-*"
  --exclude="*.dead-*"
  --exclude="*.swp"
  --exclude="*.swo"
  --exclude="*~"
)

if [[ "$DRY_RUN" -eq 1 ]]; then
  RSYNC_OPTS+=(--dry-run)
  echo "[DRY RUN] Previewing sync to ${REMOTE_USER}@${REMOTE_HOST}:${REMOTE_DIR}/"
else
  echo "Deploying to ${REMOTE_USER}@${REMOTE_HOST}:${REMOTE_DIR}/"
fi

if [[ "$USE_DELETE" -eq 1 ]]; then
  RSYNC_OPTS+=(--delete)
fi

rsync "${RSYNC_OPTS[@]}" "${SCRIPT_DIR}/" "${REMOTE_USER}@${REMOTE_HOST}:${REMOTE_DIR}/"

echo "Done."
