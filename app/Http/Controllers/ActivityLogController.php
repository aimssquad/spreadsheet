<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = ActivityLog::with(['user', 'form', 'entry']);

        if (!$user->isAdmin()) {
            // Users can only see their own activity logs
            $query->where('user_id', $user->id);
        }

        if ($request->has('form_id')) {
            $query->where('form_id', $request->form_id);
        }

        $logs = $query->latest()->paginate(50);

        return view('activity-logs.index', compact('logs'));
    }

    public function show(Form $form)
    {
        $user = Auth::user();
        
        // Check if user can view this form
        if (!\App\Services\PermissionService::canView($form)) {
            abort(403, 'You do not have permission to view this form');
        }

        $query = ActivityLog::where('form_id', $form->id)
            ->with(['user', 'entry']);

        // If not admin and not form creator, show only own logs
        if (!$user->isAdmin() && $form->created_by !== $user->id) {
            $query->where('user_id', $user->id);
        }

        $logs = $query->latest()->paginate(50);

        return view('activity-logs.show', compact('form', 'logs'));
    }
}
