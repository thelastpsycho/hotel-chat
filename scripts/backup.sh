#!/bin/bash

# Database Backup Script (INFRA-02)
# Usage: ./scripts/backup.sh [database_name]

set -e

# Load environment variables
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
elif [ -f backend/.env ]; then
    export $(cat backend/.env | grep -v '^#' | xargs)
fi

# Configuration
BACKUP_DIR="${BACKUP_PATH:-./storage/backups}"
DB_NAME="${1:-${DB_DATABASE}}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_USER="${DB_USERNAME:-postgres}"
DB_CONNECTION="${DB_CONNECTION:-sqlite}"
RETENTION_DAYS=${BACKUP_RETENTION_DAYS:-30}

# Create backup directory
mkdir -p "$BACKUP_DIR"

# Generate filename
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="$BACKUP_DIR/${DB_NAME}_${TIMESTAMP}.sql"

echo "Starting backup of database: $DB_NAME"

# Perform backup based on database type
if [ "$DB_CONNECTION" = "pgsql" ]; then
    PGPASSWORD="${DB_PASSWORD}" pg_dump \
        -h "$DB_HOST" \
        -p "$DB_PORT" \
        -U "$DB_USER" \
        -d "$DB_NAME" \
        --no-owner \
        --no-acl \
        > "$BACKUP_FILE"
elif [ "$DB_CONNECTION" = "mysql" ]; then
    mysqldump \
        -h "$DB_HOST" \
        -P "$DB_PORT" \
        -u "$DB_USER" \
        -p"$DB_PASSWORD" \
        "$DB_NAME" \
        > "$BACKUP_FILE"
elif [ "$DB_CONNECTION" = "sqlite" ]; then
    # For SQLite, just copy the database file
    if [ -f "$DB_NAME" ]; then
        cp "$DB_NAME" "$BACKUP_FILE"
    else
        echo "SQLite database file not found: $DB_NAME"
        exit 1
    fi
else
    echo "Unsupported database connection: $DB_CONNECTION"
    exit 1
fi

# Compress backup
gzip "$BACKUP_FILE"
BACKUP_FILE="${BACKUP_FILE}.gz"

echo "Backup completed: $BACKUP_FILE"

# Clean old backups (INFRA-02: retention policy)
find "$BACKUP_DIR" -name "*.sql.gz" -type f -mtime +${RETENTION_DAYS} -delete

echo "Old backups cleaned (retention: ${RETENTION_DAYS} days)"

# Log backup completion
echo "$(date): Database backup completed - $BACKUP_FILE" >> "$BACKUP_DIR/backup.log"
