<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function log(
        string $module,
        string $action,
        ?int $recordId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $centreId = null
    ): void {
        AuditLog::create([
            'user_id' => Auth::id(),
            'centre_id' => $centreId ?? session('active_centre_id'),
            'module' => $module,
            'action' => $action,
            'record_id' => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
