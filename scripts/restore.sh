#!/bin/bash

# Database Restore Script
# Usage: ./scripts/restore.sh [backup_file.sql.gz]

set -e

if [ -z "$1" ]; then
    echo "Usage: $0 <backup_file.sql.gz>"
    exit 1
fi

BACKUP_FILE="$1"

if [ ! -f "$BACKUP_FILE" ]; then
    echo "Backup file not found: $BACKUP_FILE"
    exit 1
fi

# Load environment variables
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
elif [ -f backend/.env ]; then
    export $(cat backend/.env | grep -v '^#' | xargs)
fi

DB_NAME="${DB_DATABASE}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_USER="${DB_USERNAME:-postgres}"
DB_CONNECTION="${DB_CONNECTION:-sqlite}"

echo "WARNING: This will replace the current database!"
read -p "Are you sure? (yes/no): " confirm

if [ "$confirm" != "yes" ]; then
    echo "Restore cancelled"
    exit 0
fi

# Extract and restore
if [ "$DB_CONNECTION" = "pgsql" ]; then
    gunzip -c "$BACKUP_FILE" | \
    PGPASSWORD="${DB_PASSWORD}" psql \
        -h "$DB_HOST" \
        -p "$DB_PORT" \
        -U "$DB_USER" \
        -d "$DB_NAME"
elif [ "$DB_CONNECTION" = "mysql" ]; then
    gunzip -c "$BACKUP_FILE" | \
    mysql \
        -h "$DB_HOST" \
        -P "$DB_PORT" \
        -u "$DB_USER" \
        -p"$DB_PASSWORD" \
        "$DB_NAME"
elif [ "$DB_CONNECTION" = "sqlite" ]; then
    # For SQLite, just decompress and copy
    gunzip -c "$BACKUP_FILE" > "$DB_NAME"
    echo "Database restored successfully from: $BACKUP_FILE"
    exit 0
fi

echo "Database restored successfully from: $BACKUP_FILE"
