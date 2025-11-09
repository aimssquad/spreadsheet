@extends('layouts.app')

@section('title', 'Form Permissions - ' . $form->name)

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .permission-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        margin-bottom: 15px;
    }
    
    .permission-card-header {
        background: #f7f8fa;
        border-bottom: 1px solid #d0d7e5;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 600;
        color: #323130;
    }
    
    .permission-card-body {
        padding: 15px;
        font-size: 12px;
    }
    
    .table {
        font-size: 12px;
        margin-bottom: 0;
    }
    
    .table th {
        background: #f7f8fa;
        border-bottom: 2px solid #d0d7e5;
        font-weight: 600;
        font-size: 12px;
        padding: 8px;
    }
    
    .table td {
        padding: 8px;
        border-bottom: 1px solid #d0d7e5;
        font-size: 12px;
    }
    
    .form-control, .form-select {
        font-size: 12px;
        border: 1px solid #d0d7e5;
        padding: 6px 10px;
    }
    
    .form-check-input {
        width: 16px;
        height: 16px;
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
    }
    
    .btn-danger {
        background: #d13438;
        color: white;
        border-color: #d13438;
    }
    
    .btn-danger:hover {
        background: #a4262c;
    }
    
    h2 {
        font-size: 18px;
        font-weight: 600;
        color: #323130;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Permissions: {{ $form->name }}</h2>
    <a href="{{ route('forms.show', $form) }}" class="btn">
        <i class="bi bi-arrow-left"></i> Back to Spreadsheet
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="permission-card">
            <div class="permission-card-header">Assigned Permissions</div>
            <div class="permission-card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>View</th>
                            <th>Add</th>
                            <th>Edit</th>
                            <th>Delete</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="permissions-list">
                        @foreach($permissions as $permission)
                        <tr data-permission-id="{{ $permission->id }}">
                            <td>{{ $permission->user->name }}</td>
                            <td>
                                <input type="checkbox" class="permission-checkbox" data-permission="can_view" 
                                    {{ $permission->can_view ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="checkbox" class="permission-checkbox" data-permission="can_add"
                                    {{ $permission->can_add ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="checkbox" class="permission-checkbox" data-permission="can_edit"
                                    {{ $permission->can_edit ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="checkbox" class="permission-checkbox" data-permission="can_delete"
                                    {{ $permission->can_delete ? 'checked' : '' }}>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-danger delete-permission" data-permission-id="{{ $permission->id }}" style="font-size: 10px; padding: 2px 6px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="permission-card">
            <div class="permission-card-header">Assign Permission</div>
            <div class="permission-card-body">
                <form id="assign-permission-form">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 12px;">Select User</label>
                        <select class="form-select" id="user-select" required>
                            <option value="">Choose a user...</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 12px;">Permissions</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="perm-view" value="1">
                            <label class="form-check-label" for="perm-view" style="font-size: 12px;">View</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="perm-add" value="1">
                            <label class="form-check-label" for="perm-add" style="font-size: 12px;">Add</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="perm-edit" value="1">
                            <label class="form-check-label" for="perm-edit" style="font-size: 12px;">Edit</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="perm-delete" value="1">
                            <label class="form-check-label" for="perm-delete" style="font-size: 12px;">Delete</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Assign Permission</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#assign-permission-form').submit(function(e) {
        e.preventDefault();
        
        const data = {
            user_id: $('#user-select').val(),
            can_view: $('#perm-view').is(':checked') ? 1 : 0,
            can_add: $('#perm-add').is(':checked') ? 1 : 0,
            can_edit: $('#perm-edit').is(':checked') ? 1 : 0,
            can_delete: $('#perm-delete').is(':checked') ? 1 : 0
        };
        
        $.ajax({
            url: '{{ route("form-permissions.store", $form) }}',
            method: 'POST',
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to assign permission'));
            }
        });
    });
    
    $(document).on('change', '.permission-checkbox', function() {
        const row = $(this).closest('tr');
        const permissionId = row.data('permission-id');
        const permission = $(this).data('permission');
        const value = $(this).is(':checked') ? 1 : 0;
        
        const data = {};
        data[permission] = value;
        
        $.ajax({
            url: '{{ route("form-permissions.update", [$form, ":permission"]) }}'.replace(':permission', permissionId),
            method: 'PUT',
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to update permission'));
                location.reload();
            }
        });
    });
    
    $(document).on('click', '.delete-permission', function() {
        if (!confirm('Are you sure you want to remove this permission?')) return;
        
        const permissionId = $(this).data('permission-id');
        
        $.ajax({
            url: '{{ route("form-permissions.destroy", [$form, ":permission"]) }}'.replace(':permission', permissionId),
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function() {
                location.reload();
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to delete permission'));
            }
        });
    });
});
</script>
@endpush
@endsection
