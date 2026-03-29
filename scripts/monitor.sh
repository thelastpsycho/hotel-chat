#!/bin/bash

# Uptime Monitoring Script (INFRA-01)
# Checks if application is responding and logs downtime

# Load environment variables
if [ -f .env ]; then
    export $(cat .env | grep -v '^#' | xargs)
fi

# Configuration
HEALTH_URL="${APP_URL:-http://localhost:8000}/health"
LOG_FILE="${MONITORING_LOG_FILE:-./storage/logs/monitor.log}"
ALERT_THRESHOLD=${MONITORING_ALERT_THRESHOLD:-5}

# Ensure log directory exists
mkdir -p "$(dirname "$LOG_FILE")"

check_health() {
    response=$(curl -s -o /dev/null -w "%{http_code}" "$HEALTH_URL" 2>&1)

    if [ "$response" != "200" ]; then
        echo "$(date): ERROR - Health check failed (HTTP $response)" >> "$LOG_FILE"

        # Send alert if configured
        if [ -n "$MONITORING_ALERT_EMAIL" ]; then
            echo "Application health check failed at $(date)" | \
            mail -s "ALERT: Application Down" "$MONITORING_ALERT_EMAIL" 2>/dev/null || \
            echo "Failed to send alert email"
        fi

        return 1
    fi

    echo "$(date): OK - Health check passed" >> "$LOG_FILE"
    return 0
}

# Run health check
check_health
