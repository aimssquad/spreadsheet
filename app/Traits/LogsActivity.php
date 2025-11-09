<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    public static function logActivity($action, $modelType, $modelId = null, $description = null, $changes = null, $formId = null, $entryId = null)
    {
        // For delete operations, set entry_id to null to avoid foreign key constraint issues
        // since the entry will be deleted immediately after logging
        $logEntryId = ($action === 'delete' && $modelType === 'entry') ? null : $entryId;
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'form_id' => $formId,
            'entry_id' => $logEntryId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'changes' => $changes,
            'ip_address' => Request::ip(),
        ]);
    }
}

