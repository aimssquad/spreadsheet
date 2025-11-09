@extends('layouts.app')

@section('title', 'Forms')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-card {
        border: 1px solid #d0d7e5;
        background: white;
        transition: all 0.15s ease;
        overflow: hidden;
    }
    
    .form-card:hover {
        border-color: #8a8886;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .form-card-header {
        background: #f7f8fa;
        color: #323130;
        padding: 10px 15px;
        border-bottom: 1px solid #d0d7e5;
    }
    
    .form-card-body {
        padding: 12px 15px;
        font-size: 12px;
    }
    
    .form-card-footer {
        background: #f7f8fa;
        border-top: 1px solid #d0d7e5;
        padding: 8px 15px;
    }
    
    .page-title {
        color: #323130;
        font-weight: 600;
        margin-bottom: 20px;
        font-size: 18px;
    }
    
    .stats-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 2px;
        font-size: 11px;
        font-weight: 500;
        margin: 2px;
        background: #f3f2f1;
        color: #605e5c;
    }
    
    .view-toggle {
        display: flex;
        gap: 5px;
        border: 1px solid #d0d7e5;
        background: white;
        border-radius: 4px;
        padding: 2px;
    }
    
    .view-toggle-btn {
        border: none;
        background: transparent;
        padding: 6px 12px;
        font-size: 13px;
        color: #605e5c;
        cursor: pointer;
        border-radius: 3px;
        transition: all 0.2s;
    }
    
    .view-toggle-btn:hover {
        background: #f3f2f1;
        color: #323130;
    }
    
    .view-toggle-btn.active {
        background: #0078d4;
        color: white;
    }
    
    /* Card View */
    .card-view {
        display: block;
    }
    
    .card-view.hidden {
        display: none;
    }
    
    /* List View */
    .list-view {
        display: none;
    }
    
    .list-view.show {
        display: block;
    }
    
    .list-view-table {
        width: 100%;
        background: white;
        border: 1px solid #d0d7e5;
        font-size: 12px;
    }
    
    .list-view-table thead {
        background: #f7f8fa;
    }
    
    .list-view-table th {
        padding: 10px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 11px;
        color: #323130;
        border-bottom: 2px solid #d0d7e5;
    }
    
    .list-view-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #d0d7e5;
        color: #323130;
        font-size: 11px;
    }
    
    .list-view-table tbody tr:hover {
        background: #f3f2f1;
    }
    
    .list-view-table tbody tr:last-child td {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title">Forms</h2>
    <div class="d-flex align-items-center gap-3">
        <div class="view-toggle">
            <button class="view-toggle-btn active" id="card-view-btn" data-view="card" title="Card View">
                <i class="bi bi-grid-3x3-gap"></i>
            </button>
            <button class="view-toggle-btn" id="list-view-btn" data-view="list" title="List View">
                <i class="bi bi-list-ul"></i>
            </button>
        </div>
        @if(\App\Services\PermissionService::canCreateForms())
        <a href="{{ route('forms.create') }}" class="btn" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; padding: 6px 12px;">
            <i class="bi bi-plus"></i> Create New Form
        </a>
        @endif
    </div>
</div>

<!-- Card View -->
<div class="card-view" id="card-view-container">
    <div class="row">
        @forelse($forms as $form)
        <div class="col-md-4 mb-3">
            <div class="form-card h-100">
                <div class="form-card-header">
                    <h5 class="card-title mb-0" style="font-weight: 600; font-size: 13px;">
                        {{ $form->name }}
                    </h5>
                </div>
                <div class="form-card-body">
                    <p class="card-text text-muted mb-2" style="font-size: 11px;">{{ $form->description ?? 'No description' }}</p>
                    <div class="mb-2">
                        <span class="stats-badge">
                            {{ $form->fields->count() }} Fields
                        </span>
                        <span class="stats-badge">
                            {{ $form->entries->count() }} Entries
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 11px; color: #605e5c;">
                        Created by: {{ $form->creator->name }}
                    </p>
                </div>
                <div class="form-card-footer d-flex gap-2">
                    @php
                        $canView = \App\Services\PermissionService::canView($form);
                        // Only admin or form creator can edit form structure
                        $canEditFormStructure = auth()->user()->isAdmin() || $form->created_by === auth()->id();
                    @endphp
                    @if($canView)
                    <a href="{{ route('forms.show', $form) }}" class="btn btn-sm flex-fill" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; padding: 4px 8px;">
                        <i class="bi bi-table"></i> View
                    </a>
                    @endif
                    @if($canEditFormStructure)
                    <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; padding: 4px 8px;">
                        <i class="bi bi-pencil"></i> Edit Form
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info" style="background: #ffffff; border: 1px solid #d0d7e5; border-radius: 0;">
                <h5 style="font-size: 14px; color: #323130;">No forms found</h5>
                <p style="font-size: 12px;">Create your first form to get started!</p>
                <a href="{{ route('forms.create') }}" class="btn" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px;">Create Form</a>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- List View -->
<div class="list-view" id="list-view-container">
    @if($forms->count() > 0)
    <table class="list-view-table">
        <thead>
            <tr>
                <th>Form Name</th>
                <th>Description</th>
                <th>Fields</th>
                <th>Entries</th>
                <th>Created By</th>
                <th>Created At</th>
                <th style="text-align: center; width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($forms as $form)
            <tr>
                <td style="font-weight: 600;">{{ $form->name }}</td>
                <td style="color: #605e5c;">{{ $form->description ?? 'No description' }}</td>
                <td>
                    <span class="stats-badge">{{ $form->fields->count() }}</span>
                </td>
                <td>
                    <span class="stats-badge">{{ $form->entries->count() }}</span>
                </td>
                <td style="color: #605e5c;">{{ $form->creator->name }}</td>
                <td style="color: #605e5c;">{{ $form->created_at->format('M d, Y') }}</td>
                <td style="text-align: center;">
                    <div class="d-flex gap-2 justify-content-center">
                        @php
                            $canView = \App\Services\PermissionService::canView($form);
                            // Only admin or form creator can edit form structure
                            $canEditFormStructure = auth()->user()->isAdmin() || $form->created_by === auth()->id();
                        @endphp
                        @if($canView)
                        <a href="{{ route('forms.show', $form) }}" class="btn btn-sm" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; padding: 4px 8px;" title="View">
                            <i class="bi bi-table"></i>
                        </a>
                        @endif
                        @if($canEditFormStructure)
                        <a href="{{ route('forms.edit', $form) }}" class="btn btn-sm" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; padding: 4px 8px;" title="Edit Form Structure">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="alert alert-info" style="background: #ffffff; border: 1px solid #d0d7e5; border-radius: 0;">
        <h5 style="font-size: 14px; color: #323130;">No forms found</h5>
        <p style="font-size: 12px;">Create your first form to get started!</p>
        <a href="{{ route('forms.create') }}" class="btn" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px;">Create Form</a>
    </div>
    @endif
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Load saved view preference
    const savedView = localStorage.getItem('formsView') || 'card';
    setView(savedView);
    
    // Toggle view buttons
    $('.view-toggle-btn').on('click', function() {
        const view = $(this).data('view');
        setView(view);
        localStorage.setItem('formsView', view);
    });
    
    function setView(view) {
        if (view === 'card') {
            $('#card-view-container').removeClass('hidden');
            $('#list-view-container').removeClass('show');
            $('#card-view-btn').addClass('active');
            $('#list-view-btn').removeClass('active');
        } else {
            $('#card-view-container').addClass('hidden');
            $('#list-view-container').addClass('show');
            $('#list-view-btn').addClass('active');
            $('#card-view-btn').removeClass('active');
        }
    }
});
</script>
@endpush
@endsection

