<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormPermission;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormPermissionController extends Controller
{
    use LogsActivity;

    public function index(Form $form)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to view permissions');
        }

        $permissions = $form->permissions()->with('user')->get();
        $users = User::where('id', '!=', Auth::id())->get();

        return view('forms.permissions', compact('form', 'permissions', 'users'));
    }

    public function store(Request $request, Form $form)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to assign permissions'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'can_view' => 'nullable|boolean',
            'can_add' => 'nullable|boolean',
            'can_edit' => 'nullable|boolean',
            'can_delete' => 'nullable|boolean',
        ]);

        // Convert integer 0/1 to boolean if needed
        $permissionData = [
            'can_view' => false,
            'can_add' => false,
            'can_edit' => false,
            'can_delete' => false,
        ];
        
        foreach (['can_view', 'can_add', 'can_edit', 'can_delete'] as $field) {
            if ($request->has($field)) {
                $value = $request->input($field);
                // Handle integer 0/1 or boolean
                $permissionData[$field] = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value;
            }
        }

        $permission = FormPermission::updateOrCreate(
            [
                'form_id' => $form->id,
                'user_id' => $validated['user_id'],
            ],
            $permissionData
        );

        $user = User::find($validated['user_id']);
        $this->logActivity('create', 'permission', $permission->id, "Assigned permissions to {$user->name} for form: {$form->name}", null, $form->id);

        return response()->json(['success' => true, 'permission' => $permission->load('user')]);
    }

    public function update(Request $request, Form $form, FormPermission $permission)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to update permissions'], 403);
        }

        if ($permission->form_id !== $form->id) {
            return response()->json(['error' => 'Permission does not belong to this form'], 400);
        }

        $validated = $request->validate([
            'can_view' => 'nullable|boolean',
            'can_add' => 'nullable|boolean',
            'can_edit' => 'nullable|boolean',
            'can_delete' => 'nullable|boolean',
        ]);

        // Convert integer 0/1 to boolean if needed
        $updateData = [];
        foreach (['can_view', 'can_add', 'can_edit', 'can_delete'] as $field) {
            if ($request->has($field)) {
                $value = $request->input($field);
                // Handle integer 0/1 or boolean
                $updateData[$field] = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $value;
            }
        }

        $oldData = $permission->toArray();
        $permission->update($updateData);

        $user = $permission->user;
        $this->logActivity('update', 'permission', $permission->id, "Updated permissions for {$user->name} on form: {$form->name}", [
            'old' => $oldData,
            'new' => $permission->toArray()
        ], $form->id);

        return response()->json(['success' => true, 'permission' => $permission->load('user')]);
    }

    public function destroy(Form $form, FormPermission $permission)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to remove permissions'], 403);
        }

        if ($permission->form_id !== $form->id) {
            return response()->json(['error' => 'Permission does not belong to this form'], 400);
        }

        $user = $permission->user;
        $permissionId = $permission->id;
        $permission->delete();

        $this->logActivity('delete', 'permission', $permissionId, "Removed permissions for {$user->name} from form: {$form->name}", null, $form->id);

        return response()->json(['success' => true]);
    }
}
