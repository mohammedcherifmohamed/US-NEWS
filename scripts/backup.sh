#!/usr/bin/env bash
set -euo pipefail

# Configuration (à adapter ou charger depuis .env)
BACKUP_DIR="${BACKUP_DIR:-/var/backups/yasratex}"
DB_NAME="${DB_DATABASE:-client_trx}"
DB_USER="${DB_USERNAME:-root}"
RETENTION_DAYS=30

mkdir -p "$BACKUP_DIR"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
FILE="$BACKUP_DIR/${DB_NAME}_${TIMESTAMP}.sql.gz"

mysqldump -u "$DB_USER" -p"$DB_PASSWORD" --single-transaction --routines --triggers "$DB_NAME" | gzip > "$FILE"

# Suppression des sauvegardes de plus de 30 jours
find "$BACKUP_DIR" -type f -name "*.sql.gz" -mtime +$RETENTION_DAYS -delete

echo "Sauvegarde terminée : $FILE"
