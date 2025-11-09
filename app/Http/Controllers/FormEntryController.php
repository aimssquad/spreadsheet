<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormEntry;
use App\Models\FormEntryValue;
use App\Services\PermissionService;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FormEntryController extends Controller
{
    use LogsActivity;

    public function index(Form $form)
    {
        if (!PermissionService::canView($form)) {
            abort(403, 'You do not have permission to view entries for this form');
        }

        $form->load('fields');
        $entries = $form->entries()->with(['values.field', 'creator'])->latest()->get();

        // Transform entries into spreadsheet format
        $spreadsheetData = [];
        $currentUserId = Auth::id();
        $userCanEditOthers = PermissionService::canEdit($form);
        
        foreach ($entries as $entry) {
            $row = [
                'id' => $entry->id,
                'created_by' => $entry->created_by,
                'can_edit' => ($entry->created_by == $currentUserId) || $userCanEditOthers
            ];
            foreach ($form->fields as $field) {
                $value = $entry->values->firstWhere('field_id', $field->id);
                $row[$field->id] = $value ? $value->value : '';
            }
            $spreadsheetData[] = $row;
        }

        return response()->json([
            'fields' => $form->fields->map(function($field) {
                return [
                    'id' => $field->id,
                    'name' => $field->name,
                    'label' => $field->label,
                    'type' => $field->type,
                    'options' => $field->options,
                    'required' => $field->required,
                    'order' => $field->order,
                ];
            })->values(),
            'entries' => $spreadsheetData,
        ]);
    }

    public function store(Request $request, Form $form)
    {
        // Check if form is paused
        if ($form->is_paused) {
            return response()->json(['error' => 'This form is currently paused. You cannot add new entries.'], 403);
        }

        if (!PermissionService::canAdd($form)) {
            return response()->json(['error' => 'You do not have permission to add entries'], 403);
        }

        DB::beginTransaction();
        try {
            $entry = FormEntry::create([
                'form_id' => $form->id,
                'created_by' => Auth::id(),
            ]);

            $form->load('fields');
            foreach ($form->fields as $field) {
                $value = $request->input("field_{$field->id}", '');
                FormEntryValue::create([
                    'entry_id' => $entry->id,
                    'field_id' => $field->id,
                    'value' => $value,
                ]);
            }

            DB::commit();

            $this->logActivity('create', 'entry', $entry->id, "Created entry in form: {$form->name}", null, $form->id, $entry->id);

            // Format entry in spreadsheet format
            $form->load('fields');
            $row = [
                'id' => $entry->id,
                'created_by' => $entry->created_by,
                'can_edit' => true // User can always edit their own newly created entry
            ];
            foreach ($form->fields as $field) {
                $value = $entry->values->firstWhere('field_id', $field->id);
                $row[$field->id] = $value ? $value->value : '';
            }

            return response()->json(['success' => true, 'entry' => $row]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create entry'], 500);
        }
    }

    public function update(Request $request, Form $form, FormEntry $entry)
    {
        // Check if form is paused
        if ($form->is_paused) {
            return response()->json(['error' => 'This form is currently paused. You cannot edit entries.'], 403);
        }

        // Check if user can edit this specific entry (own entry or has can_edit permission)
        if (!PermissionService::canEditEntry($form, $entry)) {
            return response()->json(['error' => 'You do not have permission to edit this entry'], 403);
        }

        if ($entry->form_id !== $form->id) {
            return response()->json(['error' => 'Entry does not belong to this form'], 400);
        }

        DB::beginTransaction();
        try {
            $oldValues = $entry->values->pluck('value', 'field_id')->toArray();

            $form->load('fields');
            foreach ($form->fields as $field) {
                if ($request->has("field_{$field->id}")) {
                    $value = $request->input("field_{$field->id}", '');
                    FormEntryValue::updateOrCreate(
                        [
                            'entry_id' => $entry->id,
                            'field_id' => $field->id,
                        ],
                        ['value' => $value]
                    );
                }
            }

            DB::commit();

            $newValues = $entry->fresh()->values->pluck('value', 'field_id')->toArray();

            $this->logActivity('update', 'entry', $entry->id, "Updated entry in form: {$form->name}", [
                'old' => $oldValues,
                'new' => $newValues
            ], $form->id, $entry->id);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to update entry'], 500);
        }
    }

    public function updateCell(Request $request, Form $form, FormEntry $entry)
    {
        // Check if form is paused
        if ($form->is_paused) {
            return response()->json(['error' => 'This form is currently paused. You cannot edit entries.'], 403);
        }

        // Check if user can edit this specific entry (own entry or has can_edit permission)
        if (!PermissionService::canEditEntry($form, $entry)) {
            return response()->json(['error' => 'You do not have permission to edit this entry'], 403);
        }

        $request->validate([
            'field_id' => 'required|exists:form_fields,id',
            'value' => 'nullable|string',
        ]);

        $fieldId = $request->input('field_id');
        $value = $request->input('value', '');

        // Verify field belongs to form
        if (!$form->fields->contains('id', $fieldId)) {
            return response()->json(['error' => 'Field does not belong to this form'], 400);
        }

        $oldValue = $entry->values->firstWhere('field_id', $fieldId);
        $oldValueText = $oldValue ? $oldValue->value : '';

        FormEntryValue::updateOrCreate(
            [
                'entry_id' => $entry->id,
                'field_id' => $fieldId,
            ],
            ['value' => $value]
        );

        $this->logActivity('update', 'entry', $entry->id, "Updated cell in form: {$form->name}", [
            'field_id' => $fieldId,
            'old' => $oldValueText,
            'new' => $value
        ], $form->id, $entry->id);

        return response()->json(['success' => true]);
    }

    public function destroy(Form $form, FormEntry $entry)
    {
        if (!PermissionService::canDelete($form)) {
            return response()->json(['error' => 'You do not have permission to delete entries'], 403);
        }

        if ($entry->form_id !== $form->id) {
            return response()->json(['error' => 'Entry does not belong to this form'], 400);
        }

        $entryId = $entry->id;
        $formName = $form->name;
        
        // Log activity BEFORE deleting (to avoid foreign key constraint)
        $this->logActivity('delete', 'entry', $entryId, "Deleted entry from form: {$formName}", null, $form->id, $entryId);
        
        // Now delete the entry
        $entry->delete();

        return response()->json(['success' => true]);
    }
}
