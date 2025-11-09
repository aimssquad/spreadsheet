@extends('layouts.app')

@section('title', 'Users Management')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .users-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
    }
    
    .users-card-header {
        background: #f7f8fa;
        border-bottom: 1px solid #d0d7e5;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 600;
        color: #323130;
    }
    
    .users-card-body {
        padding: 15px;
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
        color: #323130;
    }
    
    .table td {
        padding: 8px;
        border-bottom: 1px solid #d0d7e5;
        font-size: 12px;
        color: #323130;
    }
    
    .table tbody tr:hover {
        background: #f3f2f1;
    }
    
    .role-badge {
        padding: 2px 8px;
        border-radius: 2px;
        font-size: 10px;
        font-weight: 500;
    }
    
    .role-badge.admin {
        background: #0078d4;
        color: white;
    }
    
    .role-badge.user {
        background: #f3f2f1;
        color: #605e5c;
    }
    
    .stats-info {
        background: #f7f8fa;
        border: 1px solid #d0d7e5;
        padding: 10px 15px;
        margin-bottom: 15px;
        font-size: 12px;
    }
    
    h2 {
        font-size: 18px;
        font-weight: 600;
        color: #323130;
    }
    
    .form-select {
        font-size: 11px;
        padding: 4px 8px;
        border: 1px solid #d0d7e5;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Users Management</h2>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin() || auth()->user()->canCreateUsers())
        <a href="{{ route('admin.users.create') }}" class="btn" style="background: #0078d4; color: white; font-size: 11px; padding: 6px 12px;">
            <i class="bi bi-plus-circle"></i> Create User
        </a>
        @endif
        <a href="{{ route('forms.index') }}" class="btn" style="font-size: 11px;">
            <i class="bi bi-arrow-left"></i> Back to Forms
        </a>
    </div>
</div>

<div class="stats-info">
    <strong>Total Users:</strong> {{ $users->count() }} | 
    <strong>Admins:</strong> {{ $users->where('role', 'admin')->count() }} | 
    <strong>Regular Users:</strong> {{ $users->where('role', 'user')->count() }}
</div>

<div class="users-card">
    <div class="users-card-header">All Users</div>
    <div class="users-card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Can Create Forms</th>
                        <th>Can Create Users</th>
                        <th>Forms Created</th>
                        <th>Total Entries</th>
                        <th>Form Permissions</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->canCreateUsers())
                        <th style="text-align: center;">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td style="font-size: 11px;">{{ $user->email }}</td>
                        <td>
                            @if(auth()->user()->isAdmin())
                            <select class="form-select role-select" data-user-id="{{ $user->id }}" style="width: auto; display: inline-block;">
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            @else
                            <span class="badge" style="background: {{ $user->role === 'admin' ? '#0078d4' : '#f3f2f1' }}; color: {{ $user->role === 'admin' ? 'white' : '#605e5c' }}; font-size: 10px; padding: 2px 6px;">
                                {{ ucfirst($user->role) }}
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($user->isAdmin())
                            <span class="badge" style="background: #0078d4; color: white; font-size: 10px; padding: 2px 6px;">Admin (Yes)</span>
                            @else
                            <select class="form-select create-permission-select" data-user-id="{{ $user->id }}" style="width: auto; display: inline-block;">
                                <option value="1" {{ ($user->can_create_forms ?? false) ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ !($user->can_create_forms ?? false) ? 'selected' : '' }}>No</option>
                            </select>
                            @endif
                        </td>
                        <td>
                            @if($user->isAdmin())
                            <span class="badge" style="background: #0078d4; color: white; font-size: 10px; padding: 2px 6px;">Admin (Yes)</span>
                            @elseif(auth()->user()->isAdmin() || auth()->user()->canCreateUsers())
                            <select class="form-select create-users-permission-select" data-user-id="{{ $user->id }}" style="width: auto; display: inline-block;">
                                <option value="1" {{ ($user->can_create_users ?? false) ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ !($user->can_create_users ?? false) ? 'selected' : '' }}>No</option>
                            </select>
                            @else
                            <span class="badge" style="background: #f3f2f1; color: #605e5c; font-size: 10px; padding: 2px 6px;">
                                {{ ($user->can_create_users ?? false) ? 'Yes' : 'No' }}
                            </span>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $user->forms_count ?? 0 }}</td>
                        <td style="text-align: center;">{{ $user->entries_count ?? 0 }}</td>
                        <td style="text-align: center;">{{ $user->form_permissions_count ?? 0 }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->canCreateUsers())
                        <td style="text-align: center;">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 10px; padding: 2px 6px;" title="Edit User">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() || auth()->user()->canCreateUsers() ? '9' : '8' }}" class="text-center" style="font-size: 12px; color: #605e5c;">No users found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Store original role on page load
    $('.role-select').each(function() {
        $(this).data('original-role', $(this).val());
    });
    
    $('.role-select').change(function() {
        const $select = $(this);
        const userId = $select.data('user-id');
        const newRole = $select.val();
        const originalRole = $select.data('original-role');
        
        if (!confirm('Are you sure you want to change this user\'s role to ' + newRole + '?')) {
            // Reset to original value
            $select.val(originalRole);
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.users.update-role", ":user") }}'.replace(':user', userId),
            method: 'PUT',
            data: {
                role: newRole
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $select.data('original-role', newRole);
                location.reload();
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to update role'));
                $select.val(originalRole);
            }
        });
    });
    
    // Handle create permission toggle
    $('.create-permission-select').each(function() {
        $(this).data('original-value', $(this).val());
    });
    
    $('.create-permission-select').change(function() {
        const $select = $(this);
        const userId = $select.data('user-id');
        const canCreate = $select.val() === '1';
        const originalValue = $select.data('original-value');
        
        $.ajax({
            url: '{{ route("admin.users.update-create-permission", ":user") }}'.replace(':user', userId),
            method: 'PUT',
            data: {
                can_create_forms: canCreate ? 1 : 0
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $select.data('original-value', $select.val());
                // Show success message
                const message = canCreate ? 'User can now create forms' : 'User can no longer create forms';
                // Optional: Show a toast/notification instead of console.log
                console.log(message);
            },
            error: function(xhr) {
                console.error('Update error:', xhr);
                const errorMessage = xhr.responseJSON?.error || xhr.responseJSON?.message || 'Failed to update permission';
                alert('Error: ' + errorMessage);
                $select.val(originalValue);
            }
        });
    });
    
    // Handle create users permission toggle
    $('.create-users-permission-select').each(function() {
        $(this).data('original-value', $(this).val());
    });
    
    $('.create-users-permission-select').change(function() {
        const $select = $(this);
        const userId = $select.data('user-id');
        const canCreate = $select.val() === '1';
        const originalValue = $select.data('original-value');
        
        if (!confirm('Are you sure you want to ' + (canCreate ? 'grant' : 'revoke') + ' user creation permission?')) {
            $select.val(originalValue);
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.users.update-create-users-permission", ":user") }}'.replace(':user', userId),
            method: 'PUT',
            data: {
                can_create_users: canCreate ? 1 : 0
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $select.data('original-value', $select.val());
                console.log(response.message || 'Permission updated');
            },
            error: function(xhr) {
                console.error('Update error:', xhr);
                const errorMessage = xhr.responseJSON?.error || xhr.responseJSON?.message || 'Failed to update permission';
                alert('Error: ' + errorMessage);
                $select.val(originalValue);
            }
        });
    });
});
</script>
@endpush
@endsection
