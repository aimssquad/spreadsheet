@extends('layouts.app')

@section('title', 'Login')

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #f3f3f3 0%, #e8e8e8 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }
    
    .auth-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .auth-card-header {
        background: linear-gradient(135deg, #f7f8fa 0%, #ffffff 100%);
        border-bottom: 1px solid #d0d7e5;
        padding: 12px 15px;
    }
    
    .auth-card-body {
        padding: 20px;
    }
    
    h4 {
        font-size: 15px;
        font-weight: 600;
        color: #323130;
        margin: 0;
    }
    
    .form-label {
        font-size: 11px;
        font-weight: 500;
        color: #323130;
        margin-bottom: 3px;
    }
    
    .form-control {
        font-size: 11px;
        border: 1px solid #d0d7e5;
        padding: 6px 10px;
        border-radius: 4px;
    }
    
    .form-control:focus {
        border-color: #0078d4;
        outline: none;
        box-shadow: 0 0 0 1px #0078d4;
    }
    
    .form-check-label {
        font-size: 12px;
    }
    
    .btn {
        font-size: 12px;
        padding: 8px 16px;
        border: 1px solid #0078d4;
        background: #0078d4;
        color: white;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .btn:hover {
        background: #106ebe;
        border-color: #106ebe;
    }
    
    .marketing-sidebar a:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    }
    
    @media (max-width: 991px) {
        .marketing-sidebar {
            margin-top: 25px !important;
        }
        .auth-card {
            max-width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="min-height: 100vh; display: flex; align-items: center; padding: 30px 20px;">
    <div class="row w-100 justify-content-center align-items-center">
        <!-- Marketing Sidebar Column (Left) -->
        <div class="col-lg-5 col-md-6 order-2 order-lg-1">
            <div class="marketing-sidebar" style="padding: 35px 25px; background: linear-gradient(135deg, #0078d4 0%, #106ebe 100%); border-radius: 8px; box-shadow: 0 4px 20px rgba(0,120,212,0.3); color: white;">
                <div class="text-center mb-3">
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 65px; background: rgba(255,255,255,0.2); border-radius: 50%; margin-bottom: 15px; backdrop-filter: blur(10px); border: 2px solid rgba(255,255,255,0.3);">
                        <i class="bi bi-cloud-check" style="font-size: 32px; color: white;"></i>
                    </div>
                    <h3 style="font-size: 20px; font-weight: 700; color: white; margin-bottom: 6px; letter-spacing: -0.3px;">
                        Skilled Workers Cloud
                    </h3>
                    <p style="font-size: 12px; color: rgba(255,255,255,0.9); margin: 0; font-weight: 500;">
                        <i class="bi bi-geo-alt-fill" style="font-size: 11px; margin-right: 4px;"></i>
                        UK Trusted HR-Tech Solutions
                    </p>
                </div>
                
                <div style="padding: 15px; background: rgba(255,255,255,0.15); border-radius: 6px; margin-bottom: 18px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                    <p style="font-size: 12px; color: white; margin: 0 0 12px 0; line-height: 1.6; font-weight: 500;">
                        <strong style="font-size: 13px;">Transform your HR operations</strong> with our comprehensive workforce management platform.
                    </p>
                    <ul style="font-size: 11px; color: rgba(255,255,255,0.95); margin: 0; padding-left: 18px; line-height: 1.8;">
                        <li style="margin-bottom: 6px;">
                            <i class="bi bi-check-circle-fill" style="color: rgba(255,255,255,0.9); margin-right: 6px; font-size: 10px;"></i>
                            Streamlined workforce management
                        </li>
                        <li style="margin-bottom: 6px;">
                            <i class="bi bi-check-circle-fill" style="color: rgba(255,255,255,0.9); margin-right: 6px; font-size: 10px;"></i>
                            Advanced HR technology solutions
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" style="color: rgba(255,255,255,0.9); margin-right: 6px; font-size: 10px;"></i>
                            Built for modern businesses
                        </li>
                    </ul>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 15px;">
                    <a href="https://skilledworkerscloud.co.uk/" target="_blank" style="background: white; color: #0078d4; text-decoration: none; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 16px; border-radius: 5px; transition: all 0.3s; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                        <i class="bi bi-link-45deg"></i>
                        Visit Website
                    </a>
                    <a href="https://skilledworkerscloud.co.uk/" target="_blank" style="background: rgba(255,255,255,0.2); color: white; text-decoration: none; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 16px; border: 2px solid rgba(255,255,255,0.5); border-radius: 5px; transition: all 0.3s; backdrop-filter: blur(10px);">
                        <i class="bi bi-info-circle"></i>
                        Learn More
                    </a>
                </div>
                
                <div style="padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.3); text-align: center;">
                    <p style="font-size: 10px; color: rgba(255,255,255,0.85); margin: 0; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <i class="bi bi-shield-check" style="font-size: 11px;"></i>
                        Trusted by businesses across the UK
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Login Form Column (Right) - Smaller and Compact -->
        <div class="col-lg-3 col-md-5 order-1 order-lg-2">
            <div class="auth-card" style="max-width: 380px; margin: 0 auto;">
                <div class="auth-card-header" style="padding: 12px 15px;">
                    <h4 class="mb-0" style="font-size: 15px;">
                        <i class="bi bi-box-arrow-in-right" style="margin-right: 6px; font-size: 14px;"></i>
                        Login
                    </h4>
                </div>
                <div class="auth-card-body" style="padding: 20px;">
                    <!-- Test Credentials Display -->
                    <div style="background: #f0f7ff; border: 1px solid #0078d4; border-radius: 5px; padding: 12px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px;">
                            <i class="bi bi-key-fill" style="color: #0078d4; font-size: 14px; margin-right: 6px;"></i>
                            <strong style="font-size: 12px; color: #0078d4;">Test Credentials</strong>
                        </div>
                        <div style="font-size: 10px; color: #323130; line-height: 1.6;">
                            <div style="margin-bottom: 8px;">
                                <strong style="color: #0078d4;">Admin:</strong><br>
                                <span style="font-family: monospace; background: white; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 2px;">admin@spreadsheet.com</span><br>
                                <span style="font-family: monospace; background: white; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 2px;">admin123</span>
                            </div>
                            <div style="border-top: 1px solid #d0d7e5; padding-top: 8px;">
                                <strong style="color: #0078d4;">User:</strong><br>
                                <span style="font-family: monospace; background: white; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 2px;">john@example.com</span><br>
                                <span style="font-family: monospace; background: white; padding: 2px 6px; border-radius: 3px; display: inline-block; margin-top: 2px;">password123</span>
                            </div>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-2">
                            <label for="email" class="form-label" style="font-size: 11px; margin-bottom: 3px;">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus style="font-size: 11px; padding: 6px 10px;">
                            @error('email')
                            <div class="invalid-feedback" style="font-size: 10px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="password" class="form-label" style="font-size: 11px; margin-bottom: 3px;">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required style="font-size: 11px; padding: 6px 10px;">
                            @error('password')
                            <div class="invalid-feedback" style="font-size: 10px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 form-check" style="margin-top: 8px;">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" style="margin-top: 0.2rem;">
                            <label class="form-check-label" for="remember" style="font-size: 11px;">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style="font-size: 12px; padding: 8px 16px; margin-top: 5px;">Login</button>
                    </form>
                    <div class="mt-3 text-center">
                        <p style="font-size: 10px; color: #605e5c; margin: 0;">
                            <i class="bi bi-info-circle" style="font-size: 10px; margin-right: 4px;"></i>
                            Contact your administrator to create an account
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
