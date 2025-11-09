<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\User;
use App\Services\PermissionService;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $forms = Form::with(['creator', 'fields', 'entries', 'permissions'])->latest()->get();
        } else {
            // Get forms created by user or forms with view permissions
            $forms = Form::where('created_by', $user->id)
                ->orWhereHas('permissions', function($query) use ($user) {
                    $query->where('user_id', $user->id)->where('can_view', true);
                })
                ->with(['creator', 'fields', 'entries', 'permissions'])
                ->latest()
                ->get();
        }

        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        // Check if user has permission to create forms
        if (!PermissionService::canCreateForms()) {
            abort(403, 'You do not have permission to create forms. Please contact an administrator.');
        }
        
        return view('forms.create');
    }

    public function store(Request $request)
    {
        // Check if user has permission to create forms
        if (!PermissionService::canCreateForms()) {
            return back()->withErrors(['permission' => 'You do not have permission to create forms. Please contact an administrator.']);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        $form = Form::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'created_by' => Auth::id(),
        ]);
        
        $this->logActivity('create', 'form', $form->id, "Created form: {$form->name}", null, $form->id);
        
        return redirect()->route('forms.edit', $form)->with('success', 'Form created successfully!');
    }

    public function show(Form $form)
    {
        if (!PermissionService::canView($form)) {
            abort(403, 'You do not have permission to view this form');
        }
        
        $form->load([
            'fields' => function($query) {
                $query->orderBy('order');
            },
            'entries.values.field',
            'permissions.user',
            'creator',
            'activityLogs' => function($query) {
                $query->with('user')->latest()->limit(5);
            }
        ]);
        
        $this->logActivity('view', 'form', $form->id, "Viewed form: {$form->name}", null, $form->id);
        
        return view('forms.show', compact('form'));
    }

    public function edit(Form $form)
    {
        // Only admin or form creator can edit form structure (name, fields, etc.)
        // can_edit permission is for editing data in rows, not form structure
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this form structure. Only admins or the form creator can edit form structure.');
        }
        
        $form->load(['fields' => function($query) {
            $query->orderBy('order');
        }]);
        
        return view('forms.edit', compact('form'));
    }

    public function update(Request $request, Form $form)
    {
        // Only admin or form creator can update form structure (name, fields, etc.)
        // can_edit permission is for editing data in rows, not form structure
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to update this form structure. Only admins or the form creator can update form structure.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_paused' => 'nullable|boolean',
        ]);

        $oldData = $form->toArray();
        $form->update($validated);

        $this->logActivity('update', 'form', $form->id, "Updated form: {$form->name}", [
            'old' => $oldData,
            'new' => $form->toArray()
        ], $form->id);

        return redirect()->route('forms.edit', $form)->with('success', 'Form updated successfully!');
    }

    public function togglePause(Request $request, Form $form)
    {
        // Only admin or creator can pause/unpause
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to pause/unpause this form'], 403);
        }

        $form->is_paused = !$form->is_paused;
        $form->save();

        $action = $form->is_paused ? 'paused' : 'resumed';
        $this->logActivity('update', 'form', $form->id, "{$action} form: {$form->name}", null, $form->id);

        return response()->json([
            'success' => true,
            'is_paused' => $form->is_paused,
            'message' => $form->is_paused ? 'Form paused successfully' : 'Form resumed successfully'
        ]);
    }

    public function destroy(Form $form)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to delete this form');
        }

        $formName = $form->name;
        $formId = $form->id;

        $form->delete();

        $this->logActivity('delete', 'form', $formId, "Deleted form: {$formName}", null, $formId);

        return redirect()->route('forms.index')->with('success', 'Form deleted successfully!');
    }
}
