@extends('layouts.app')

@section('title', 'Edit User')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .user-form-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        border-radius: 0;
    }
    
    .user-form-card-header {
        background: #f7f8fa;
        border-bottom: 1px solid #d0d7e5;
        padding: 15px 20px;
        font-size: 14px;
        font-weight: 600;
        color: #323130;
    }
    
    .user-form-card-body {
        padding: 20px;
    }
    
    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #323130;
        margin-bottom: 5px;
    }
    
    .form-control {
        font-size: 13px;
        border: 1px solid #d0d7e5;
        padding: 8px 12px;
        border-radius: 2px;
    }
    
    .form-control:focus {
        border-color: #0078d4;
        box-shadow: 0 0 0 2px rgba(0, 120, 212, 0.1);
    }
    
    .btn-primary {
        background: #0078d4;
        border: none;
        font-size: 13px;
        padding: 8px 20px;
        border-radius: 2px;
    }
    
    .btn-secondary {
        background: #f3f2f1;
        border: 1px solid #d0d7e5;
        color: #323130;
        font-size: 13px;
        padding: 8px 20px;
        border-radius: 2px;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 style="font-size: 18px; font-weight: 600; color: #323130;">Edit User: {{ $user->name }}</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Users
    </a>
</div>

<div class="user-form-card">
    <div class="user-form-card-header">
        <i class="bi bi-person-gear"></i> User Information
    </div>
    <div class="user-form-card-body">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password (leave blank to keep current)</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                    @error('password')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" style="font-size: 11px;">Minimum 8 characters</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role *</label>
                    <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_create_forms" id="can_create_forms" value="1" {{ old('can_create_forms', $user->can_create_forms) ? 'checked' : '' }}>
                        <label class="form-check-label" for="can_create_forms" style="font-size: 12px;">
                            Can Create Forms
                        </label>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="can_create_users" id="can_create_users" value="1" {{ old('can_create_users', $user->can_create_users) ? 'checked' : '' }}>
                        <label class="form-check-label" for="can_create_users" style="font-size: 12px;">
                            Can Create Users
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

