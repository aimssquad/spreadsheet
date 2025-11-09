@extends('layouts.app')

@section('title', 'Activity Logs - ' . $form->name)

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .log-card {
        background: #ffffff;
        border: 1px solid #d0d7e5;
    }
    
    .log-card-body {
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
    
    .badge {
        font-size: 10px;
        padding: 3px 8px;
        font-weight: 500;
    }
    
    .badge.bg-success {
        background: #28a745 !important;
    }
    
    .badge.bg-warning {
        background: #ffc107 !important;
        color: #323130 !important;
    }
    
    .badge.bg-danger {
        background: #dc3545 !important;
    }
    
    .badge.bg-info {
        background: #17a2b8 !important;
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
    
    h2 {
        font-size: 18px;
        font-weight: 600;
        color: #323130;
    }
    
    /* Pagination Styling - Override Bootstrap with Maximum Specificity */
    .pagination-wrapper ul.pagination,
    .log-card-body ul.pagination,
    .pagination-wrapper .pagination,
    .log-card-body .pagination {
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
        list-style: none !important;
    }
    
    .pagination-wrapper ul.pagination .page-item,
    .log-card-body ul.pagination .page-item,
    .pagination-wrapper .pagination .page-item,
    .log-card-body .pagination .page-item {
        list-style: none !important;
        margin: 0 !important;
        display: inline-block !important;
    }
    
    .pagination-wrapper ul.pagination .page-item .page-link,
    .log-card-body ul.pagination .page-item .page-link,
    .pagination-wrapper .pagination .page-item .page-link,
    .log-card-body .pagination .page-item .page-link,
    .pagination-wrapper .page-link,
    .log-card-body .page-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        padding: 8px 12px !important;
        font-size: 12px !important;
        color: #323130 !important;
        background: #ffffff !important;
        border: 1px solid #d0d7e5 !important;
        border-radius: 4px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        box-shadow: none !important;
    }
    
    .pagination-wrapper ul.pagination .page-item .page-link:hover,
    .log-card-body ul.pagination .page-item .page-link:hover,
    .pagination-wrapper .pagination .page-item .page-link:hover,
    .log-card-body .pagination .page-item .page-link:hover,
    .pagination-wrapper .page-link:hover,
    .log-card-body .page-link:hover {
        background: #f3f2f1 !important;
        border-color: #0078d4 !important;
        color: #0078d4 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 2px 4px rgba(0, 120, 212, 0.15) !important;
    }
    
    .pagination-wrapper ul.pagination .page-item.active .page-link,
    .log-card-body ul.pagination .page-item.active .page-link,
    .pagination-wrapper .pagination .page-item.active .page-link,
    .log-card-body .pagination .page-item.active .page-link,
    .pagination-wrapper .page-item.active .page-link,
    .log-card-body .page-item.active .page-link {
        background: #0078d4 !important;
        border-color: #0078d4 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 4px rgba(0, 120, 212, 0.2) !important;
    }
    
    .pagination-wrapper ul.pagination .page-item.active .page-link:hover,
    .log-card-body ul.pagination .page-item.active .page-link:hover,
    .pagination-wrapper .pagination .page-item.active .page-link:hover,
    .log-card-body .pagination .page-item.active .page-link:hover,
    .pagination-wrapper .page-item.active .page-link:hover,
    .log-card-body .page-item.active .page-link:hover {
        background: #106ebe !important;
        border-color: #106ebe !important;
        color: #ffffff !important;
    }
    
    .pagination-wrapper ul.pagination .page-item.disabled .page-link,
    .log-card-body ul.pagination .page-item.disabled .page-link,
    .pagination-wrapper .pagination .page-item.disabled .page-link,
    .log-card-body .pagination .page-item.disabled .page-link,
    .pagination-wrapper .page-item.disabled .page-link,
    .log-card-body .page-item.disabled .page-link {
        background: #f7f8fa !important;
        border-color: #d0d7e5 !important;
        color: #a19f9d !important;
        cursor: not-allowed !important;
        opacity: 0.6 !important;
        pointer-events: none !important;
    }
    
    .pagination-wrapper ul.pagination .page-item.disabled .page-link:hover,
    .log-card-body ul.pagination .page-item.disabled .page-link:hover,
    .pagination-wrapper .pagination .page-item.disabled .page-link:hover,
    .log-card-body .pagination .page-item.disabled .page-link:hover,
    .pagination-wrapper .page-item.disabled .page-link:hover,
    .log-card-body .page-item.disabled .page-link:hover {
        background: #f7f8fa !important;
        border-color: #d0d7e5 !important;
        color: #a19f9d !important;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .pagination-info {
        font-size: 11px;
        color: #605e5c;
        margin-top: 12px;
        text-align: center;
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Activity Logs: {{ $form->name }}</h2>
    <a href="{{ route('forms.show', $form) }}" class="btn">
        <i class="bi bi-arrow-left"></i> Back to Spreadsheet
    </a>
</div>

<div class="log-card">
    <div class="log-card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date/Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td style="font-size: 11px;">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $log->user->name }}</td>
                        <td>
                            <span class="badge bg-{{ $log->action === 'create' ? 'success' : ($log->action === 'update' ? 'warning' : ($log->action === 'delete' ? 'danger' : 'info')) }}">
                                {{ ucfirst($log->action) }}
                            </span>
                        </td>
                        <td>{{ ucfirst($log->model_type) }}</td>
                        <td>{{ $log->description }}</td>
                        <td style="font-size: 11px;">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center" style="font-size: 12px; color: #605e5c;">No activity logs found for this form</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3 d-flex flex-column align-items-center pagination-wrapper">
            {{ $logs->links() }}
            <div class="pagination-info">
                Showing {{ $logs->firstItem() ?? 0 }} to {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} entries
            </div>
        </div>
    </div>
</div>
@endsection
