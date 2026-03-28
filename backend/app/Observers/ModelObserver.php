<?php

namespace App\Observers;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class ModelObserver
{
    /**
     * Handle the "created" event.
     */
    public function created($model): void
    {
        $this->logAudit($model, 'create');
    }

    /**
     * Handle the "updated" event.
     */
    public function updated($model): void
    {
        $this->logAudit($model, 'update', $model->getDirty(), $model->getOriginal());
    }

    /**
     * Handle the "deleted" event.
     */
    public function deleted($model): void
    {
        $this->logAudit($model, 'delete');
    }

    /**
     * Log audit trail for model changes (AUDIT-02)
     */
    private function logAudit($model, string $action, array $newValues = null, array $oldValues = null): void
    {
        $user = Request::user();

        AuditLog::create([
            'user_id' => $user ? $user->id : null,
            'hotel_id' => $user && isset($user->hotel_id) ? $user->hotel_id : null,
            'action' => $action,
            'model' => class_basename($model),
            'model_id' => $model->id ?? null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
