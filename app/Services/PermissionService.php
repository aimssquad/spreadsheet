<?php

namespace App\Services;

use App\Models\Form;
use App\Models\FormPermission;
use Illuminate\Support\Facades\Auth;

class PermissionService
{
    public static function canView(Form $form, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        // Admin can view all forms
        if (Auth::user()->isAdmin()) {
            return true;
        }

        // Creator can view their own forms
        if ($form->created_by === $userId) {
            return true;
        }

        // Check permission
        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        // Defensive check: if permission doesn't exist, return false
        if (!$permission) {
            return false;
        }

        // Check the can_view attribute (Eloquent casts boolean automatically)
        // Check for truthy value (handles boolean true, 1, "1", etc.)
        return (bool) $permission->can_view;
    }

    public static function canAdd(Form $form, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        if (Auth::user()->isAdmin()) {
            return true;
        }

        if ($form->created_by === $userId) {
            return true;
        }

        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        // Defensive check: if permission doesn't exist, return false
        if (!$permission) {
            return false;
        }

        // Check the can_add attribute (Eloquent casts boolean automatically)
        return (bool) $permission->can_add;
    }

    public static function canEdit(Form $form, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        if (Auth::user()->isAdmin()) {
            return true;
        }

        if ($form->created_by === $userId) {
            return true;
        }

        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        // Defensive check: if permission doesn't exist, return false
        if (!$permission) {
            return false;
        }

        // Check the can_edit attribute (Eloquent casts boolean automatically)
        return (bool) $permission->can_edit;
    }

    /**
     * Check if user can edit a specific entry
     * Users can always edit their own entries, and can edit others' entries if they have can_edit permission
     */
    public static function canEditEntry(Form $form, $entry, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        // Admin can edit any entry
        if (Auth::user()->isAdmin()) {
            return true;
        }

        // Form creator can edit any entry in their form
        if ($form->created_by === $userId) {
            return true;
        }

        // Get entry creator ID
        $entryCreatorId = null;
        if (is_object($entry) && isset($entry->created_by)) {
            $entryCreatorId = $entry->created_by;
        } elseif (is_numeric($entry)) {
            // If entry ID is passed, load the entry
            $entryModel = \App\Models\FormEntry::find($entry);
            if ($entryModel) {
                $entryCreatorId = $entryModel->created_by;
            }
        }

        // User can always edit their own entries
        if ($entryCreatorId && $entryCreatorId == $userId) {
            return true;
        }

        // Check if user has can_edit permission to edit others' entries
        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        if (!$permission) {
            return false;
        }

        // If user has can_edit permission, they can edit others' entries
        return (bool) $permission->can_edit;
    }

    public static function canDelete(Form $form, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        if (Auth::user()->isAdmin()) {
            return true;
        }

        if ($form->created_by === $userId) {
            return true;
        }

        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        // Defensive check: if permission doesn't exist, return false
        if (!$permission) {
            return false;
        }

        // Check the can_delete attribute (Eloquent casts boolean automatically)
        return (bool) $permission->can_delete;
    }

    /**
     * Check if user can create forms
     */
    public static function canCreateForms($userId = null): bool
    {
        $userId = $userId ?? Auth::id();
        $user = Auth::user();

        // Admins can always create forms
        if ($user->isAdmin()) {
            return true;
        }

        // Check if user has explicit permission (direct property access to avoid circular reference)
        return $user->can_create_forms ?? false;
    }

    /**
     * Generic permission checker that handles missing permissions gracefully
     */
    public static function hasPermission(Form $form, string $permissionType, $userId = null): bool
    {
        $userId = $userId ?? Auth::id();

        // Admin has all permissions
        if (Auth::user()->isAdmin()) {
            return true;
        }

        // Creator has all permissions on their own forms
        if ($form->created_by === $userId) {
            return true;
        }

        // Get permission record
        $permission = FormPermission::where('form_id', $form->id)
            ->where('user_id', $userId)
            ->first();

        // If no permission record exists, deny access
        if (!$permission) {
            return false;
        }

        // Map permission types to method names
        $permissionMap = [
            'view' => 'can_view',
            'add' => 'can_add',
            'edit' => 'can_edit',
            'delete' => 'can_delete',
        ];

        // Normalize permission type
        $permissionType = strtolower($permissionType);
        
        // Check if permission type exists in map
        if (!isset($permissionMap[$permissionType])) {
            // Unknown permission type - deny by default for security
            return false;
        }

        $permissionField = $permissionMap[$permissionType];

        // Defensive check: verify attribute exists before accessing
        if (!isset($permission->$permissionField)) {
            return false;
        }

        // Check if the permission is truthy (handles boolean, 1, "1", etc.)
        return (bool) $permission->$permissionField;
    }
}

