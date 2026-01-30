<?php 

namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    public static function log_activity($event, $model = null, $modelId = null, $old = null, $new = null)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'event' => $event,
            'model' => is_object($model) ? class_basename($model) : $model,
            'model_id' => $modelId,
            'old_values' => $old,
            'new_values' => $new,
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
        ]);
    }
}
