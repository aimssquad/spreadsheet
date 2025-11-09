@extends('layouts.app')

@section('title', 'Edit Form')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .form-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        margin-bottom: 15px;
    }
    
    .form-card-header {
        background: #f7f8fa;
        border-bottom: 1px solid #d0d7e5;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 600;
        color: #323130;
    }
    
    .form-card-body {
        padding: 15px;
        font-size: 12px;
    }
    
    .form-label {
        font-size: 12px;
        font-weight: 500;
        color: #323130;
        margin-bottom: 4px;
    }
    
    .form-control, .form-select {
        font-size: 12px;
        border: 1px solid #d0d7e5;
        padding: 6px 10px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #0078d4;
        outline: none;
        box-shadow: 0 0 0 1px #0078d4;
    }
    
    .field-item {
        background: #f7f8fa;
        border: 1px solid #d0d7e5;
        padding: 8px 10px;
        margin-bottom: 6px;
        font-size: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .btn {
        font-size: 11px;
        padding: 6px 12px;
        border: 1px solid #d0d7e5;
        background: #ffffff;
        color: #323130;
    }
    
    .btn:hover {
        background: #f3f2f1;
        border-color: #8a8886;
    }
    
    .btn-primary {
        background: #0078d4;
        color: white;
        border-color: #0078d4;
    }
    
    .btn-primary:hover {
        background: #106ebe;
        border-color: #106ebe;
    }
    
    .btn-danger {
        background: #d13438;
        color: white;
        border-color: #d13438;
    }
    
    .btn-danger:hover {
        background: #a4262c;
        border-color: #a4262c;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="form-card">
            <div class="form-card-header">Form Details</div>
            <div class="form-card-body">
                <form method="POST" action="{{ route('forms.update', $form) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Form Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $form->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ $form->description }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Form</button>
                </form>
            </div>
        </div>

        <div class="form-card">
            <div class="form-card-header">Add Field</div>
            <div class="form-card-body">
                <form id="add-field-form">
                    <div class="mb-2">
                        <label class="form-label">Field Name</label>
                        <input type="text" class="form-control" id="field-name" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Field Label</label>
                        <input type="text" class="form-control" id="field-label" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Field Type</label>
                        <select class="form-select" id="field-type" required>
                            <optgroup label="Text Inputs">
                                <option value="text">Text</option>
                                <option value="email">Email</option>
                                <option value="url">URL</option>
                                <option value="tel">Phone</option>
                                <option value="textarea">Textarea</option>
                            </optgroup>
                            <optgroup label="Numbers & Dates">
                                <option value="number">Number</option>
                                <option value="date">Date</option>
                                <option value="time">Time</option>
                                <option value="datetime-local">Date & Time</option>
                            </optgroup>
                            <optgroup label="Selection">
                                <option value="dropdown">Dropdown</option>
                                <option value="checkbox">Checkbox</option>
                            </optgroup>
                            <optgroup label="Files & Media">
                                <option value="image">Image</option>
                                <option value="file">File Upload</option>
                            </optgroup>
                            <optgroup label="Other">
                                <option value="color">Color Picker</option>
                                <option value="range">Range Slider</option>
                                <option value="hidden">Hidden Field</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="mb-2" id="options-container" style="display: none;">
                        <label class="form-label">Options (comma-separated)</label>
                        <input type="text" class="form-control" id="field-options" placeholder="Option 1, Option 2, Option 3">
                    </div>
                    <div class="mb-2 form-check">
                        <input type="checkbox" class="form-check-input" id="field-required">
                        <label class="form-check-label" for="field-required" style="font-size: 12px;">Required</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add Field</button>
                </form>
            </div>
        </div>

        <div class="form-card">
            <div class="form-card-header d-flex justify-content-between align-items-center">
                <span>Fields</span>
                <a href="{{ route('form-permissions.index', $form) }}" class="btn btn-sm" style="font-size: 10px; padding: 4px 8px;">
                    <i class="bi bi-people"></i> Permissions
                </a>
            </div>
            <div class="form-card-body">
                <div id="fields-list">
                    @foreach($form->fields as $field)
                    <div class="field-item" data-field-id="{{ $field->id }}">
                        <div>
                            <strong style="font-size: 12px;">{{ $field->label }}</strong>
                            <small class="text-muted d-block" style="font-size: 11px;">{{ $field->type }}</small>
                        </div>
                        <button class="btn btn-sm btn-danger delete-field" data-field-id="{{ $field->id }}" style="font-size: 10px; padding: 2px 6px;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="form-card">
            <div class="form-card-header d-flex justify-content-between align-items-center">
                <span>Preview</span>
                <a href="{{ route('forms.show', $form) }}" class="btn btn-sm" style="font-size: 11px;">
                    <i class="bi bi-table"></i> View Spreadsheet
                </a>
            </div>
            <div class="form-card-body">
                <p class="text-muted" style="font-size: 12px;">Add fields to your form and then view the spreadsheet to start entering data.</p>
                @if($form->fields->count() > 0)
                <div class="mt-3">
                    <p style="font-size: 11px; font-weight: 600; margin-bottom: 8px;">Form Fields Preview:</p>
                    <table class="table" style="font-size: 11px; margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th style="background: #f7f8fa; border-bottom: 2px solid #d0d7e5; padding: 6px; font-size: 11px;">Label</th>
                                <th style="background: #f7f8fa; border-bottom: 2px solid #d0d7e5; padding: 6px; font-size: 11px;">Type</th>
                                <th style="background: #f7f8fa; border-bottom: 2px solid #d0d7e5; padding: 6px; font-size: 11px;">Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($form->fields as $field)
                            <tr>
                                <td style="padding: 6px; border-bottom: 1px solid #d0d7e5; font-size: 11px;">{{ $field->label }}</td>
                                <td style="padding: 6px; border-bottom: 1px solid #d0d7e5; font-size: 11px;">{{ ucfirst($field->type) }}</td>
                                <td style="padding: 6px; border-bottom: 1px solid #d0d7e5; font-size: 11px; text-align: center;">
                                    @if($field->required)
                                    <span style="color: #dc3545;">Yes</span>
                                    @else
                                    <span style="color: #605e5c;">No</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#field-type').change(function() {
        if ($(this).val() === 'dropdown') {
            $('#options-container').show();
        } else {
            $('#options-container').hide();
        }
    });

    $('#add-field-form').submit(function(e) {
        e.preventDefault();
        
        const data = {
            name: $('#field-name').val(),
            label: $('#field-label').val(),
            type: $('#field-type').val(),
            required: $('#field-required').is(':checked'),
            order: $('#fields-list').children().length,
            options: $('#field-type').val() === 'dropdown' ? $('#field-options').val().split(',').map(o => o.trim()) : null
        };

        $.ajax({
            url: '{{ route("form-fields.store", $form) }}',
            method: 'POST',
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                let errorMsg = 'Failed to add field';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMsg = errors.join('\n');
                    } else if (xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    }
                }
                alert('Error: ' + errorMsg);
                console.error('Field creation error:', xhr.responseJSON || xhr);
            }
        });
    });

    $(document).on('click', '.delete-field', function() {
        if (!confirm('Are you sure you want to delete this field?')) return;
        
        const fieldId = $(this).data('field-id');
        
        $.ajax({
            url: '{{ route("form-fields.destroy", [$form, ":field"]) }}'.replace(':field', fieldId),
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function() {
                location.reload();
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to delete field'));
            }
        });
    });
});
</script>
@endpush
@endsection
