<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormField;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormFieldController extends Controller
{
    use LogsActivity;

    public function store(Request $request, Form $form)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to add fields'], 403);
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'label' => 'required|string|max:255',
                'type' => 'required|in:text,number,email,date,dropdown,checkbox,textarea,image,file,url,tel,time,datetime-local,color,range,hidden',
                'options' => 'nullable',
                'required' => 'nullable',
                'order' => 'nullable|integer',
            ]);

            // Process options - can be array or comma-separated string
            $options = null;
            if ($request->has('options') && !empty($request->input('options'))) {
                if (is_array($request->input('options'))) {
                    $options = array_filter($request->input('options'));
                } else {
                    $options = array_filter(explode(',', $request->input('options')));
                }
                $options = !empty($options) ? array_values($options) : null;
            }

            // Process required - handle checkbox boolean
            $required = false;
            if ($request->has('required')) {
                $required = filter_var($request->input('required'), FILTER_VALIDATE_BOOLEAN);
            }

            // Sanitize field name (make it lowercase with underscores)
            $fieldName = strtolower(str_replace([' ', '-'], '_', preg_replace('/[^a-zA-Z0-9_]/', '', $validated['name'])));

            $field = FormField::create([
                'form_id' => $form->id,
                'name' => $fieldName,
                'label' => $validated['label'],
                'type' => $validated['type'],
                'options' => $options,
                'required' => $required,
                'order' => $validated['order'] ?? $form->fields()->count(),
            ]);

            $this->logActivity('create', 'field', $field->id, "Added field '{$field->label}' to form: {$form->name}", null, $form->id);

            return response()->json(['success' => true, 'field' => $field]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to add field: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Form $form, FormField $field)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to edit fields'], 403);
        }

        if ($field->form_id !== $form->id) {
            return response()->json(['error' => 'Field does not belong to this form'], 400);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|in:text,number,email,date,dropdown,checkbox,textarea,image,file,url,tel,time,datetime-local,color,range,hidden',
            'options' => 'nullable|array',
            'required' => 'boolean',
            'order' => 'integer',
        ]);

        $oldData = $field->toArray();
        $field->update($validated);

        $this->logActivity('update', 'field', $field->id, "Updated field '{$field->label}' in form: {$form->name}", [
            'old' => $oldData,
            'new' => $field->toArray()
        ], $form->id);

        return response()->json(['success' => true, 'field' => $field]);
    }

    public function destroy(Form $form, FormField $field)
    {
        if (!Auth::user()->isAdmin() && $form->created_by !== Auth::id()) {
            return response()->json(['error' => 'You do not have permission to delete fields'], 403);
        }

        if ($field->form_id !== $form->id) {
            return response()->json(['error' => 'Field does not belong to this form'], 400);
        }

        $fieldId = $field->id;
        $fieldLabel = $field->label;
        $field->delete();

        $this->logActivity('delete', 'field', $fieldId, "Deleted field '{$fieldLabel}' from form: {$form->name}", null, $form->id);

        return response()->json(['success' => true]);
    }
}
