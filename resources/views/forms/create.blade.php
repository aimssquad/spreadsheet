@extends('layouts.app')

@section('title', 'Create Form')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .form-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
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
    
    .form-control {
        font-size: 12px;
        border: 1px solid #d0d7e5;
        padding: 6px 10px;
    }
    
    .form-control:focus {
        border-color: #0078d4;
        outline: none;
        box-shadow: 0 0 0 1px #0078d4;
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
    
    h4 {
        font-size: 16px;
        font-weight: 600;
        color: #323130;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="form-card">
            <div class="form-card-header">
                <h4 class="mb-0">Create New Form</h4>
            </div>
            <div class="form-card-body">
                <form method="POST" action="{{ route('forms.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Form Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('forms.index') }}" class="btn">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Form</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
