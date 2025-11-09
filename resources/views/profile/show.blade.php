@extends('layouts.app')

@section('title', 'My Profile')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .profile-card {
        background: white;
        border: 1px solid #d0d7e5;
        border-radius: 0;
        box-shadow: none;
        margin-bottom: 20px;
    }
    .profile-card-header {
        background: #f7f8fa;
        border-bottom: 1px solid #d0d7e5;
        padding: 15px 20px;
        font-weight: 600;
        font-size: 14px;
        color: #323130;
    }
    .profile-card-body {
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
    .btn-primary:hover {
        background: #106ebe;
    }
    .btn-secondary {
        background: #f3f2f1;
        border: 1px solid #d0d7e5;
        color: #323130;
        font-size: 13px;
        padding: 8px 20px;
        border-radius: 2px;
    }
    .btn-secondary:hover {
        background: #e1dfdd;
    }
    .page-title {
        color: #323130;
        font-weight: 600;
        margin-bottom: 20px;
        font-size: 18px;
    }
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #0078d4;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .divider {
        border-top: 1px solid #d0d7e5;
        margin: 20px 0;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2 class="page-title"><i class="bi bi-person-circle"></i> My Profile</h2>

        <div class="profile-card">
            <div class="profile-card-header">
                <i class="bi bi-person"></i> Profile Information
            </div>
            <div class="profile-card-body">
                <div class="text-center mb-4">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h5 style="font-size: 16px; color: #323130; margin: 0;">{{ $user->name }}</h5>
                    <p style="font-size: 12px; color: #605e5c; margin: 5px 0 0 0;">{{ $user->email }}</p>
                    @if($user->isAdmin())
                    <span class="badge" style="background: #0078d4; color: white; font-size: 11px; padding: 4px 8px; border-radius: 2px; margin-top: 5px;">Admin</span>
                    @endif
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled style="background: #f3f2f1;">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control" value="{{ $user->created_at->format('M d, Y') }}" disabled style="background: #f3f2f1;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <i class="bi bi-lock"></i> Change Password
            </div>
            <div class="profile-card-body">
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                            @error('password')
                                <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" style="font-size: 11px;">Minimum 8 characters</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key"></i> Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-header">
                <i class="bi bi-graph-up"></i> Account Statistics
            </div>
            <div class="profile-card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div style="font-size: 24px; font-weight: 600; color: #0078d4;">{{ $user->forms()->count() }}</div>
                        <div style="font-size: 12px; color: #605e5c;">Forms Created</div>
                    </div>
                    <div class="col-md-4">
                        <div style="font-size: 24px; font-weight: 600; color: #0078d4;">{{ $user->entries()->count() }}</div>
                        <div style="font-size: 12px; color: #605e5c;">Entries Created</div>
                    </div>
                    <div class="col-md-4">
                        <div style="font-size: 24px; font-weight: 600; color: #0078d4;">{{ $user->formPermissions()->count() }}</div>
                        <div style="font-size: 12px; color: #605e5c;">Forms Assigned</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

