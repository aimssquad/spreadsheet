<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SWC Spreadsheet')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar-nav .nav-link:hover {
            background: #f3f2f1 !important;
            color: #0078d4 !important;
        }
        .dropdown-item:hover {
            background: #f3f2f1 !important;
            color: #0078d4 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-light" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-bottom: 2px solid #0078d4; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
        <div class="container-fluid" style="padding: 10px 20px;">
            <a class="navbar-brand fw-bold" href="{{ route('forms.index') }}" style="font-size: 16px; color: #0078d4; display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-table" style="font-size: 20px;"></i> 
                <span style="font-weight: 600;">SWC Spreadsheet</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: 1px solid #d0d7e5;">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto" style="gap: 5px;">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('forms.index') }}" style="color: #323130; font-size: 13px; font-weight: 500; padding: 8px 12px; border-radius: 4px; transition: all 0.2s;">
                            <i class="bi bi-folder"></i> Forms
                        </a>
                    </li>
                    @if(\App\Services\PermissionService::canCreateForms())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('forms.create') }}" style="color: #323130; font-size: 13px; font-weight: 500; padding: 8px 12px; border-radius: 4px; transition: all 0.2s;">
                            <i class="bi bi-plus-circle"></i> Create Form
                        </a>
                    </li>
                    @endif
                    @if(auth()->user()->isAdmin() || auth()->user()->canCreateUsers())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}" style="color: #323130; font-size: 13px; font-weight: 500; padding: 8px 12px; border-radius: 4px; transition: all 0.2s;">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('activity-logs.index') }}" style="color: #323130; font-size: 13px; font-weight: 500; padding: 8px 12px; border-radius: 4px; transition: all 0.2s;">
                            <i class="bi bi-clock-history"></i> Activity Logs
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="color: #323130; font-size: 13px; font-weight: 500; padding: 8px 12px; border-radius: 4px; display: flex; align-items: center; gap: 8px;">
                            <i class="bi bi-person-circle" style="font-size: 18px;"></i> 
                            <span>{{ auth()->user()->name }}</span>
                            @if(auth()->user()->isAdmin())
                            <span class="badge" style="background: #0078d4; color: white; font-size: 10px; padding: 2px 6px; border-radius: 3px;">Admin</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="border: 1px solid #d0d7e5; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 4px; padding: 5px; margin-top: 5px;">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}" style="font-size: 13px; padding: 8px 15px; border-radius: 3px;">
                                <i class="bi bi-person"></i> Profile
                            </a></li>
                            <li><hr class="dropdown-divider" style="margin: 5px 0;"></li>
                            <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="font-size: 13px; padding: 8px 15px; border-radius: 3px;">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container-fluid mt-3" style="background: #f3f3f3; min-height: calc(100vh - 56px); padding: 15px;">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>

    @auth
    <footer class="footer" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); border-top: 2px solid #0078d4; padding: 20px 0; margin-top: 40px; box-shadow: 0 -2px 4px rgba(0,0,0,0.05);">
        <div class="container-fluid" style="padding: 0 20px;">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-2" style="font-size: 13px; color: #323130; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-table" style="color: #0078d4; font-size: 16px;"></i> 
                        <strong style="color: #0078d4;">SWC Spreadsheet</strong> 
                        <span style="color: #605e5c;">&copy; {{ date('Y') }}. All rights reserved.</span>
                    </p>
                    <p class="mb-0" style="font-size: 11px; color: #605e5c; margin: 0;">
                        Powered by <a href="https://skilledworkerscloud.co.uk/" target="_blank" style="color: #0078d4; text-decoration: none; font-weight: 600;">Skilled Workers Cloud</a> - UK Trusted HR-Tech Solutions
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="mb-2">
                        <p class="mb-0" style="font-size: 12px; color: #605e5c; margin: 0; display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                            <span><i class="bi bi-code-slash"></i> Version 1.0</span>
                            <span>|</span>
                            <span><i class="bi bi-heart-fill" style="color: #dc3545;"></i> Built with Laravel</span>
                        </p>
                    </div>
                    <div>
                        <a href="https://skilledworkerscloud.co.uk/" target="_blank" style="color: #0078d4; text-decoration: none; font-size: 12px; font-weight: 600;">
                            <i class="bi bi-link-45deg"></i> Visit Skilled Workers Cloud
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    @stack('scripts')
</body>
</html>

