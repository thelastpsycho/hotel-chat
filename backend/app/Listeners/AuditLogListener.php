<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Authenticated;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Request;

class AuditLogListener
{
    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        // Extract model and action from event
        $model = $this->getModelFromEvent($event);
        $action = $this->getActionFromEvent($event);

        if (!$model || !$action) {
            return;
        }

        $user = Request::user();

        AuditLog::create([
            'user_id' => $user ? $user->id : null,
            'hotel_id' => $user && isset($user->hotel_id) ? $user->hotel_id : null,
            'action' => $action,
            'model' => $model,
            'model_id' => $this->getModelId($event),
            'old_values' => $this->getOldValues($event),
            'new_values' => $this->getNewValues($event),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Extract model name from event
     */
    private function getModelFromEvent($event): ?string
    {
        if (method_exists($event, 'getModel')) {
            return class_basename($event->getModel());
        }
        if ($event instanceof Login || $event instanceof Logout) {
            return 'User';
        }
        return null;
    }

    /**
     * Extract action from event
     */
    private function getActionFromEvent($event): ?string
    {
        if (method_exists($event, 'getType')) {
            return $event->getType();
        }
        if ($event instanceof Login) return 'login';
        if ($event instanceof Logout) return 'logout';
        return null;
    }

    /**
     * Extract model ID from event
     */
    private function getModelId($event): ?string
    {
        if (method_exists($event, 'getModel')) {
            return $event->getModel()->id ?? null;
        }
        if ($event instanceof Login || $event instanceof Logout) {
            return $event->user->id ?? null;
        }
        return null;
    }

    /**
     * Extract old values from event
     */
    private function getOldValues($event): ?array
    {
        if (method_exists($event, 'getOldValues')) {
            return $event->getOldValues();
        }
        return null;
    }

    /**
     * Extract new values from event
     */
    private function getNewValues($event): ?array
    {
        if (method_exists($event, 'getNewValues')) {
            return $event->getNewValues();
        }
        return null;
    }
}
