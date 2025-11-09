@extends('layouts.app')

@section('title', $form->name . ' - Spreadsheet')

@push('styles')
<style>
    body {
        background: #f3f3f3;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .spreadsheet-wrapper {
        background: #ffffff;
        padding: 15px;
        margin-bottom: 20px;
    }

    .spreadsheet-container {
        overflow-x: auto;
        overflow-y: auto;
        max-height: calc(100vh - 220px);
        border: 1px solid #d0d7e5;
        background: #ffffff;
    }
    
    .spreadsheet-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        background: #ffffff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .spreadsheet-table th,
    .spreadsheet-table td {
        border: 1px solid #d0d7e5;
        padding: 3px 6px;
        min-width: 100px;
        position: relative;
        white-space: nowrap;
        vertical-align: middle;
    }
    
    .spreadsheet-table th {
        background: #f7f8fa;
        color: #323130;
        font-weight: 600;
        font-size: 11px;
        position: sticky;
        top: 0;
        z-index: 20;
        text-align: left;
        border-bottom: 2px solid #d0d7e5;
    }
    
    .spreadsheet-table th.filter-header {
        padding: 0;
        overflow: visible;
    }
    
    .spreadsheet-table th .header-content {
        padding: 4px 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 22px;
    }
    
    .spreadsheet-table th .header-content span {
        font-size: 11px;
        font-weight: 600;
    }
    
    .spreadsheet-table th .filter-icon {
        cursor: pointer;
        color: #605e5c;
        font-size: 12px;
        padding: 2px 4px;
        transition: color 0.15s ease;
    }
    
    .spreadsheet-table th .filter-icon:hover {
        color: #323130;
    }
    
    .spreadsheet-table th .filter-icon.active {
        color: #0078d4;
    }
    
    .spreadsheet-table td {
        background-color: #ffffff;
        font-size: 11px;
    }
    
    .spreadsheet-table tbody tr:hover td {
        background-color: #f3f2f1;
    }
    
    .spreadsheet-table td.editing {
        padding: 0;
    }
    
    .spreadsheet-table td input,
    .spreadsheet-table td select,
    .spreadsheet-table td textarea {
        width: 100%;
        border: none;
        padding: 3px 6px;
        font-size: 11px;
        background: transparent;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
    }
    
    .spreadsheet-table td input:focus,
    .spreadsheet-table td select:focus,
    .spreadsheet-table td textarea:focus {
        outline: 2px solid #0078d4;
        outline-offset: -2px;
        background: #ffffff;
    }
    
    .filter-dropdown {
        position: fixed;
        background: #ffffff;
        border: 1px solid #d0d7e5;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        min-width: 200px;
        max-width: 280px;
        max-height: 300px;
        overflow-y: auto;
        z-index: 10000;
        display: none;
        padding: 8px;
        font-size: 11px;
    }
    
    .filter-dropdown.active {
        display: block;
    }
    
    .filter-dropdown::-webkit-scrollbar {
        width: 8px;
    }
    
    .filter-dropdown::-webkit-scrollbar-track {
        background: #f3f2f1;
    }
    
    .filter-dropdown::-webkit-scrollbar-thumb {
        background: #c8c6c4;
        border-radius: 4px;
    }
    
    .filter-item {
        padding: 4px 0;
        border-bottom: 1px solid #f3f2f1;
    }
    
    .filter-item:last-child {
        border-bottom: none;
    }
    
    .filter-item label {
        cursor: pointer;
        display: flex;
        align-items: center;
        margin: 0;
        padding: 2px 4px;
        transition: background-color 0.15s ease;
        font-size: 11px;
    }
    
    .filter-item label:hover {
        background-color: #f3f2f1;
    }
    
    .filter-item input[type="checkbox"] {
        margin-right: 6px;
        width: 14px;
        height: 14px;
        cursor: pointer;
    }
    
    .filter-dropdown .btn {
        font-size: 11px;
        padding: 4px 12px;
        margin-top: 8px;
    }
    
    .row-number {
        background: #f7f8fa;
        color: #323130;
        font-weight: 600;
        text-align: center;
        min-width: 40px;
        max-width: 40px;
        width: 40px;
        position: sticky;
        left: 0;
        z-index: 25;
        font-size: 11px;
        border-right: 2px solid #d0d7e5;
    }
    
    .spreadsheet-table thead th.row-number {
        z-index: 30;
    }
    
    .action-buttons {
        position: sticky;
        left: 40px;
        background: #f7f8fa;
        z-index: 24;
        min-width: 60px;
        max-width: 60px;
        width: 60px;
        text-align: center;
        border-right: 2px solid #d0d7e5;
        vertical-align: middle;
    }
    
    .spreadsheet-table thead th.action-buttons {
        z-index: 29;
    }
    
    .action-buttons .delete-row {
        background: transparent;
        border: none;
        color: #d13438;
        padding: 2px 6px;
        font-size: 12px;
        transition: color 0.15s ease;
        cursor: pointer;
        display: inline-block;
        vertical-align: middle;
        line-height: 1;
    }
    
    .action-buttons .delete-row:hover {
        color: #a4262c;
        background: transparent;
    }
    
    .action-buttons .delete-row i {
        vertical-align: middle;
    }
    
    .add-row-btn {
        margin-bottom: 10px;
        background: #ffffff;
        border: 1px solid #d0d7e5;
        color: #323130;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 500;
        transition: all 0.15s ease;
    }
    
    .add-row-btn:hover {
        background: #f3f2f1;
        border-color: #8a8886;
    }
    
    .page-header {
        background: #ffffff;
        padding: 15px;
        margin-bottom: 15px;
        border-bottom: 1px solid #d0d7e5;
    }
    
    .page-header h2 {
        color: #323130;
        margin: 0;
        font-weight: 600;
        font-size: 18px;
    }
    
    .btn {
        font-size: 11px;
        padding: 6px 12px;
        font-weight: 500;
        border: 1px solid #d0d7e5;
        background: #ffffff;
        color: #323130;
        transition: all 0.15s ease;
    }
    
    .btn:hover {
        background: #f3f2f1;
        border-color: #8a8886;
        transform: none;
        box-shadow: none;
    }
    
    .btn-secondary {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        color: #323130;
    }
    
    .btn-info {
        background: #ffffff;
        border: 1px solid #d0d7e5;
        color: #323130;
    }
    
    .btn-outline-secondary {
        border: 1px solid #d0d7e5;
        background: #ffffff;
        color: #323130;
    }
    
    .btn-outline-secondary:hover {
        background: #f3f2f1;
        border-color: #8a8886;
        color: #323130;
    }
    
    .sidebar-section {
        margin-bottom: 15px;
    }
    
    .sidebar-section h6 {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #323130;
    }
    
    .user-card, .log-card {
        background: #f7f8fa;
        border: 1px solid #d0d7e5;
        padding: 8px;
        margin-bottom: 6px;
        font-size: 11px;
    }
    
    .log-card {
        border-left: 3px solid #d0d7e5;
    }
    
    #recent-logs::-webkit-scrollbar {
        width: 6px;
    }
    
    #recent-logs::-webkit-scrollbar-track {
        background: #f3f2f1;
    }
    
    #recent-logs::-webkit-scrollbar-thumb {
        background: #c8c6c4;
        border-radius: 3px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-9">
        <div class="spreadsheet-wrapper">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h2>{{ $form->name }}</h2>
                            @if($form->is_paused)
                            <span class="badge" style="background: #ffc107; color: #000; font-size: 11px; padding: 4px 8px;">
                                <i class="bi bi-pause-circle"></i> Paused
                            </span>
                            @endif
                        </div>
                        @if($form->description)
                        <p class="text-muted mb-0 mt-1" style="font-size: 12px;">{{ $form->description }}</p>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        @php
                            // Only admin or form creator can edit form structure or pause
                            $canEditFormStructure = auth()->user()->isAdmin() || $form->created_by === auth()->id();
                        @endphp
                        @if($canEditFormStructure)
                        <button class="btn btn-warning" id="toggle-pause-btn" style="font-size: 12px;">
                            @if($form->is_paused)
                            <i class="bi bi-play-circle"></i> Resume
                            @else
                            <i class="bi bi-pause-circle"></i> Pause
                            @endif
                        </button>
                        <a href="{{ route('forms.edit', $form) }}" class="btn btn-secondary">
                            <i class="bi bi-pencil"></i> Edit Form
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            @if($form->is_paused)
            <div class="alert alert-warning mb-2" style="background: #fff3cd; border: 1px solid #ffc107; color: #856404; font-size: 12px; padding: 8px 12px;">
                <i class="bi bi-info-circle"></i> This form is currently <strong>paused</strong>. You cannot add or edit entries until it is resumed.
            </div>
            @endif

            <div class="mb-2">
                @php
                    $canAdd = \App\Services\PermissionService::canAdd($form);
                @endphp
                @if($canAdd)
                <button class="btn add-row-btn" id="add-row-btn" @if($form->is_paused) disabled @endif>
                    <i class="bi bi-plus"></i> Add Row
                </button>
                @else
                <button class="btn add-row-btn" disabled style="opacity: 0.5; cursor: not-allowed;" title="You don't have permission to add rows">
                    <i class="bi bi-plus"></i> Add Row
                </button>
                @endif
            </div>

    <div class="spreadsheet-container" id="spreadsheet-container">
    <table class="spreadsheet-table" id="spreadsheet-table">
        <thead>
            <tr>
                <th class="row-number">#</th>
                @foreach($form->fields as $field)
                <th class="filter-header" data-field-id="{{ $field->id }}">
                    <div class="header-content">
                        <span>{{ $field->label }}</span>
                        <i class="bi bi-funnel filter-icon" data-field-id="{{ $field->id }}"></i>
                    </div>
                    <div class="filter-dropdown" id="filter-{{ $field->id }}">
                        <div class="filter-item">
                            <label>
                                <input type="checkbox" class="select-all-filter" data-field-id="{{ $field->id }}">
                                <span>Select All</span>
                            </label>
                        </div>
                        <div id="filter-options-{{ $field->id }}"></div>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-primary w-100 apply-filter" data-field-id="{{ $field->id }}">Apply</button>
                        </div>
                    </div>
                </th>
                @endforeach
                <th class="action-buttons">Actions</th>
            </tr>
        </thead>
        <tbody id="spreadsheet-body">
            <!-- Data will be loaded here -->
        </tbody>
    </table>
    </div>
</div>
    </div>
    
    <div class="col-md-3">
        <div class="spreadsheet-wrapper">
            <div class="page-header">
                <h5 style="font-size: 13px; font-weight: 600; margin: 0;">Quick Access</h5>
            </div>
            
            <div class="mb-3 sidebar-section">
                <h6>Assigned Users</h6>
                <div id="assigned-users-list">
                    @if($form->creator)
                    <div class="user-card">
                        <strong>{{ $form->creator->name }}</strong> (Creator)
                        <br><small class="text-muted">Full Access</small>
                    </div>
                    @endif
                    @foreach($form->permissions as $perm)
                    <div class="user-card">
                        <strong>{{ $perm->user->name }}</strong>
                        <br>
                        <small class="text-muted">
                            @if($perm->can_view) View @endif
                            @if($perm->can_add) | Add @endif
                            @if($perm->can_edit) | Edit @endif
                            @if($perm->can_delete) | Delete @endif
                        </small>
                    </div>
                    @endforeach
                    @if($form->permissions->isEmpty())
                    <p class="text-muted" style="font-size: 11px;">No additional users assigned</p>
                    @endif
                </div>
                <a href="{{ route('form-permissions.index', $form) }}" class="btn btn-sm w-100" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; margin-top: 10px;">
                    <i class="bi bi-people"></i> Manage Permissions
                </a>
            </div>
            
            <div class="mb-3 sidebar-section">
                <h6>Recent Activity</h6>
                <div id="recent-logs" style="max-height: 200px; overflow-y: auto;">
                    @foreach($form->activityLogs as $log)
                    <div class="log-card" style="border-left-color: @if($log->action == 'create') #28a745 @elseif($log->action == 'update') #ffc107 @elseif($log->action == 'delete') #dc3545 @else #007bff @endif;">
                        <strong>{{ $log->user->name }}</strong>
                        <br>
                        <small class="text-muted">{{ ucfirst($log->action) }}: {{ Str::limit($log->description, 40) }}</small>
                        <br>
                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                    </div>
                    @endforeach
                    @if($form->activityLogs->isEmpty())
                    <p class="text-muted" style="font-size: 11px;">No recent activity</p>
                    @endif
                </div>
                <a href="{{ route('activity-logs.show', $form) }}" class="btn btn-sm w-100" style="background: #ffffff; border: 1px solid #d0d7e5; color: #323130; font-size: 11px; margin-top: 10px;">
                    <i class="bi bi-clock-history"></i> View All Logs
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
@php
    $fieldsArray = $form->fields->map(function($field) {
        return [
            'id' => $field->id,
            'name' => $field->name,
            'label' => $field->label,
            'type' => $field->type,
            'options' => $field->options,
            'required' => $field->required,
            'order' => $field->order,
        ];
    })->values()->all();
@endphp
let formFields = @json($fieldsArray);
let spreadsheetData = [];
let filters = {};
let formIsPaused = {{ $form->is_paused ? 'true' : 'false' }};

console.log('Initial formFields:', formFields);

$(document).ready(function() {
    console.log('Document ready, initial formFields:', formFields);
    // Ensure formFields is initialized
    if (!formFields || formFields.length === 0) {
        console.warn('formFields is empty on page load, will load from server');
    }
    loadSpreadsheetData();
    
    // Toggle pause button handler
    $('#toggle-pause-btn').on('click', function() {
        const action = formIsPaused ? 'resume' : 'pause';
        const confirmMsg = formIsPaused 
            ? 'Are you sure you want to resume this form? Users will be able to add and edit entries again.'
            : 'Are you sure you want to pause this form? Users will not be able to add or edit entries.';
        
        if (!confirm(confirmMsg)) {
            return;
        }
        
        $.ajax({
            url: '{{ route("forms.toggle-pause", $form) }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                formIsPaused = response.is_paused;
                location.reload(); // Reload to update UI
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.error || 'Failed to update form status'));
            }
        });
    });
    
    // Add row
    $('#add-row-btn').click(function() {
        addNewRow();
    });
    
    // Filter icon click
    $(document).on('click', '.filter-icon', function(e) {
        e.stopPropagation();
        const fieldId = $(this).data('field-id');
        const dropdown = $('#filter-' + fieldId);
        const header = $(this).closest('th');
        
        // Close other dropdowns
        $('.filter-dropdown').not(dropdown).removeClass('active');
        $('.filter-icon').not(this).removeClass('active');
        
        // Toggle current dropdown
        dropdown.toggleClass('active');
        $(this).toggleClass('active');
        
        if (dropdown.hasClass('active')) {
            // Position dropdown to prevent overlap (using fixed positioning)
            setTimeout(function() {
                const headerOffset = header.offset();
                const headerTop = headerOffset.top;
                const headerLeft = headerOffset.left;
                const headerHeight = header.outerHeight();
                const dropdownWidth = dropdown.outerWidth() || 250;
                const windowWidth = $(window).width();
                const windowHeight = $(window).height();
                const scrollTop = $(window).scrollTop();
                const scrollLeft = $(window).scrollLeft();
                
                // Calculate position relative to viewport (for fixed positioning)
                const dropdownTop = headerTop + headerHeight + 2 - scrollTop;
                let dropdownLeft = headerLeft - scrollLeft;
                
                // Check if dropdown would overflow right edge
                if (dropdownLeft + dropdownWidth > windowWidth - 20) {
                    dropdownLeft = windowWidth - dropdownWidth - 20;
                }
                
                // Check if dropdown would overflow bottom
                if (dropdownTop + 300 > windowHeight - 20) {
                    // Position above header instead
                    dropdown.css({
                        'top': (headerTop - 300 - 2 - scrollTop) + 'px',
                        'left': dropdownLeft + 'px',
                        'right': 'auto'
                    });
                } else {
                    dropdown.css({
                        'top': dropdownTop + 'px',
                        'left': dropdownLeft + 'px',
                        'right': 'auto'
                    });
                }
            }, 10);
            
            loadFilterOptions(fieldId);
        }
    });
    
    // Close dropdowns when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.filter-header').length) {
            $('.filter-dropdown').removeClass('active');
            $('.filter-icon').removeClass('active');
        }
    });
    
    // Select all filter
    $(document).on('change', '.select-all-filter', function() {
        const fieldId = $(this).data('field-id');
        const checked = $(this).is(':checked');
        $('#filter-options-' + fieldId + ' input[type="checkbox"]').prop('checked', checked);
    });
    
    // Apply filter
    $(document).on('click', '.apply-filter', function() {
        const fieldId = $(this).data('field-id');
        const checkedValues = [];
        $('#filter-options-' + fieldId + ' input[type="checkbox"]:checked').each(function() {
            checkedValues.push($(this).val());
        });
        
        if (checkedValues.length > 0) {
            filters[fieldId] = checkedValues;
        } else {
            delete filters[fieldId];
        }
        
        applyFilters();
        $('#filter-' + fieldId).removeClass('active');
        $('.filter-icon[data-field-id="' + fieldId + '"]').removeClass('active');
    });
});

function loadSpreadsheetData() {
    $.ajax({
        url: '{{ route("form-entries.index", $form) }}',
        method: 'GET',
        success: function(response) {
            console.log('Full API response:', response); // Debug log
            if (response.fields && Array.isArray(response.fields)) {
                formFields = response.fields;
                console.log('Form fields loaded:', formFields.length, formFields);
            } else {
                console.warn('Form fields not in response or invalid format:', response.fields);
            }
            if (response.entries && Array.isArray(response.entries)) {
                spreadsheetData = response.entries;
                console.log('Entries loaded:', spreadsheetData.length, spreadsheetData);
            } else {
                console.warn('No entries found or invalid format:', response.entries);
                spreadsheetData = [];
            }
            console.log('About to render spreadsheet with', spreadsheetData.length, 'entries');
            renderSpreadsheet();
        },
        error: function(xhr) {
            console.error('Error loading data:', xhr);
            alert('Error loading data: ' + (xhr.responseJSON?.error || 'Failed to load spreadsheet'));
        }
    });
}

function renderSpreadsheet() {
    const tbody = $('#spreadsheet-body');
    tbody.empty();
    
    // Ensure formFields is available
    if (!formFields || formFields.length === 0) {
        console.error('Form fields not loaded');
        return;
    }
    
    // Ensure spreadsheetData is an array
    if (!Array.isArray(spreadsheetData)) {
        console.error('Spreadsheet data is not an array:', spreadsheetData);
        spreadsheetData = [];
    }
    
    let filteredData = spreadsheetData;
    
    // Find the "type" field if it exists
    const typeField = formFields.find(f => f.name === 'type' || f.name === 'Type');
    const typeFieldId = typeField ? typeField.id : null;
    
    // Apply filters
    if (Object.keys(filters).length > 0) {
        filteredData = spreadsheetData.filter(row => {
            return Object.keys(filters).every(fieldId => {
                const value = row[fieldId] || '';
                const matchesField = filters[fieldId].includes(String(value));
                
                // Also check if type field matches (if type field exists)
                let matchesType = false;
                if (typeFieldId && row[typeFieldId] !== undefined) {
                    const typeValue = String(row[typeFieldId] || '');
                    matchesType = filters[fieldId].includes(typeValue);
                }
                
                // Match if either the field value OR the type field value matches
                return matchesField || matchesType;
            });
        });
    }
    
    console.log('Rendering', filteredData.length, 'rows. formFields:', formFields ? formFields.length : 'not available');
    
    if (filteredData.length === 0) {
        console.log('No data to render');
        tbody.append($('<tr>').append($('<td>').attr('colspan', formFields.length + 2).text('No data available').css('text-align', 'center')));
        return;
    }
    
    filteredData.forEach((row, index) => {
        console.log('Rendering row', index + 1, ':', row);
        const tr = $('<tr>').attr('data-entry-id', row.id);
        
        // Row number
        tr.append($('<td>').addClass('row-number').text(index + 1));
        
        // Data cells (form fields) - render these first
        // Check if user can edit THIS specific entry (own entry or has can_edit permission)
        const canEditThisEntry = row.hasOwnProperty('can_edit') ? row.can_edit : false;
        const currentUserId = {{ auth()->id() }};
        
        // Ensure formFields is available and is an array
        if (!formFields || !Array.isArray(formFields) || formFields.length === 0) {
            console.error('formFields is not available in renderSpreadsheet:', formFields);
            return; // Skip this row if formFields is not available
        }
        
        formFields.forEach(field => {
            const cell = $('<td>')
                .attr('data-field-id', field.id)
                .attr('data-entry-id', row.id);
            
            // Only add editable-cell class if user can edit this specific entry
            if (canEditThisEntry) {
                cell.addClass('editable-cell');
            }
            
            // Get value - field.id might be number or string, row uses field.id as key
            const value = row[field.id] !== undefined ? row[field.id] : '';
            console.log(`Field ${field.id} (${field.label}): value =`, value, 'from row:', row);
            
            if (field.type === 'checkbox') {
                const checkbox = $('<input>')
                    .attr('type', 'checkbox')
                    .prop('checked', value === '1' || value === 'true' || value === true);
                cell.append(checkbox);
            } else if (field.type === 'dropdown' && field.options) {
                const select = $('<select>');
                select.append($('<option>').val('').text(''));
                field.options.forEach(option => {
                    select.append($('<option>').val(option).text(option).prop('selected', option === value));
                });
                cell.append(select);
            } else if (field.type === 'textarea') {
                const textarea = $('<textarea>').text(value).attr('rows', '2');
                cell.append(textarea);
            } else if (field.type === 'image') {
                if (value) {
                    const imgContainer = $('<div>').css({'display': 'flex', 'align-items': 'center', 'gap': '5px'});
                    const img = $('<img>').attr('src', value).css({'max-width': '50px', 'max-height': '50px', 'object-fit': 'cover'});
                    const input = $('<input>')
                        .attr('type', 'url')
                        .attr('placeholder', 'Image URL')
                        .val(value)
                        .css({'width': '100%', 'font-size': '11px'});
                    imgContainer.append(img);
                    imgContainer.append(input);
                    cell.append(imgContainer);
                } else {
                    const input = $('<input>')
                        .attr('type', 'url')
                        .attr('placeholder', 'Image URL')
                        .val(value);
                    cell.append(input);
                }
            } else if (field.type === 'file') {
                const fileInput = $('<input>')
                    .attr('type', 'file')
                    .attr('style', 'font-size: 11px;');
                if (value) {
                    const fileLink = $('<a>').attr('href', value).attr('target', '_blank').text(value).css({'font-size': '11px', 'display': 'block', 'margin-bottom': '5px'});
                    cell.append(fileLink);
                }
                cell.append(fileInput);
            } else if (field.type === 'hidden') {
                const input = $('<input>')
                    .attr('type', 'hidden')
                    .val(value);
                cell.append(input);
                cell.text(value || '').css({'font-size': '11px', 'color': '#605e5c'});
            } else if (field.type === 'color') {
                const colorInput = $('<input>')
                    .attr('type', 'color')
                    .val(value || '#000000')
                    .css({'width': '100%', 'height': '30px'});
                cell.append(colorInput);
            } else if (field.type === 'range') {
                const rangeInput = $('<input>')
                    .attr('type', 'range')
                    .attr('min', '0')
                    .attr('max', '100')
                    .val(value || '0')
                    .css({'width': '100%'});
                const valueDisplay = $('<span>').text(value || '0').css({'font-size': '11px', 'margin-left': '5px'});
                rangeInput.on('input', function() {
                    valueDisplay.text($(this).val());
                });
                const rangeContainer = $('<div>').css({'display': 'flex', 'align-items': 'center'});
                rangeContainer.append(rangeInput);
                rangeContainer.append(valueDisplay);
                cell.append(rangeContainer);
            } else {
                // Handle text, number, email, date, url, tel, time, datetime-local
                let inputType = 'text';
                if (['number', 'email', 'date', 'url', 'tel', 'time', 'datetime-local'].includes(field.type)) {
                    inputType = field.type;
                }
                const input = $('<input>')
                    .attr('type', inputType)
                    .val(value);
                
                // Disable input if form is paused or user doesn't have edit permission for this entry
                if (formIsPaused || !canEditThisEntry) {
                    input.prop('disabled', true).css('background-color', '#f3f2f1');
                }
                
                cell.append(input);
            }
            
            // Disable all inputs if form is paused or user doesn't have edit permission for this entry
            if (formIsPaused || !canEditThisEntry) {
                cell.find('input, select, textarea').prop('disabled', true).css('background-color', '#f3f2f1');
            }
            
            tr.append(cell);
        });
        
        // Actions - Always show Actions column as LAST column (after all field cells)
        const actionsCell = $('<td>').addClass('action-buttons');
        @php
            $canDelete = \App\Services\PermissionService::canDelete($form);
        @endphp
        const userCanDelete = {{ $canDelete ? 'true' : 'false' }};
        
        if (userCanDelete) {
            const deleteBtn = $('<button>')
                .addClass('delete-row')
                .attr('type', 'button')
                .attr('data-entry-id', row.id)
                .attr('title', 'Delete row')
                .html('<i class="bi bi-trash"></i>');
            actionsCell.append(deleteBtn);
        } else {
            // No delete permission - show empty or disabled state
            actionsCell.html('<span style="color: #c8c6c4; font-size: 10px;">-</span>');
        }
        tr.append(actionsCell);
        
        console.log('Appending row to tbody:', tr.length, 'cells:', tr.find('td').length);
        tbody.append(tr);
    });
    
    console.log('Finished rendering. Total rows in tbody:', tbody.find('tr').length);
    
    // Attach event handlers
    attachCellHandlers();
    attachDeleteHandlers();
}

function attachCellHandlers() {
    $('.editable-cell input, .editable-cell select, .editable-cell textarea').off('blur change').on('blur change', function() {
        // Check if form is paused
        if (formIsPaused) {
            alert('This form is currently paused. You cannot edit entries.');
            $(this).val($(this).data('original-value') || '');
            return;
        }
        
        // Check if user can edit this specific entry
        const cell = $(this).closest('td');
        const entryId = cell.data('entry-id');
        const row = spreadsheetData.find(r => r.id == entryId);
        
        if (!row || !row.can_edit) {
            alert('You can only edit your own entries. To edit others\' entries, you need edit permission.');
            $(this).val($(this).data('original-value') || '');
            return;
        }
        
        const fieldId = cell.data('field-id');
        let value = $(this).val();
        
        if ($(this).is(':checkbox')) {
            value = $(this).is(':checked') ? '1' : '0';
        } else if ($(this).is('input[type="file"]')) {
            // Handle file upload - would need to implement file upload functionality
            return; // Skip for now
        }
        
        updateCell(entryId, fieldId, value);
    });
    
    // Store original values on focus
    $('.editable-cell input, .editable-cell select, .editable-cell textarea').on('focus', function() {
        $(this).data('original-value', $(this).val());
    });
    
    // For range inputs, update on input event
    $('.editable-cell input[type="range"]').off('input').on('input', function() {
        const cell = $(this).closest('td');
        const fieldId = cell.data('field-id');
        const entryId = cell.data('entry-id');
        const value = $(this).val();
        updateCell(entryId, fieldId, value);
    });
    
    // For color inputs, update on change
    $('.editable-cell input[type="color"]').off('change').on('change', function() {
        const cell = $(this).closest('td');
        const fieldId = cell.data('field-id');
        const entryId = cell.data('entry-id');
        const value = $(this).val();
        updateCell(entryId, fieldId, value);
    });
}

function attachDeleteHandlers() {
    $('.delete-row').off('click').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const entryId = $(this).data('entry-id') || $(this).closest('tr').data('entry-id');
        
        if (!entryId) {
            alert('Error: Could not identify row to delete');
            return;
        }
        
        if (!confirm('Are you sure you want to delete this row?')) {
            return;
        }
        
        deleteRow(entryId);
    });
}

function updateCell(entryId, fieldId, value) {
    $.ajax({
        url: '{{ route("form-entries.update-cell", [$form, ":entry"]) }}'.replace(':entry', entryId),
        method: 'PUT',
        data: {
            field_id: fieldId,
            value: value
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function() {
            // Update local data
            const row = spreadsheetData.find(r => r.id === entryId);
            if (row) {
                row[fieldId] = value;
            }
        },
        error: function(xhr) {
            alert('Error updating cell: ' + (xhr.responseJSON?.error || 'Failed to update'));
            loadSpreadsheetData(); // Reload on error
        }
    });
}

function addNewRow() {
    const userCanAdd = {{ \App\Services\PermissionService::canAdd($form) ? 'true' : 'false' }};
    
    if (formIsPaused) {
        alert('This form is currently paused. You cannot add new entries.');
        return;
    }
    
    if (!userCanAdd) {
        alert('You do not have permission to add new entries.');
        return;
    }
    
    // Ensure formFields is available
    if (!formFields || !Array.isArray(formFields) || formFields.length === 0) {
        console.error('formFields not available when adding row');
        alert('Error: Form fields not loaded. Please refresh the page.');
        return;
    }
    
    const data = {};
    formFields.forEach(field => {
        data['field_' + field.id] = '';
    });
    
    $.ajax({
        url: '{{ route("form-entries.store", $form) }}',
        method: 'POST',
        data: data,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log('Row added successfully:', response);
            // Add the new entry to spreadsheetData with proper format
            if (response.entry) {
                spreadsheetData.push(response.entry);
                console.log('New entry added to spreadsheetData');
                renderSpreadsheet();
            } else {
                // If entry format is different, reload all data
                console.log('Reloading all data...');
                loadSpreadsheetData();
            }
        },
        error: function(xhr) {
            console.error('Error adding row:', xhr);
            const errorMsg = xhr.responseJSON?.error || xhr.responseJSON?.message || 'Failed to add row';
            alert('Error adding row: ' + errorMsg);
        }
    });
}

function deleteRow(entryId) {
    if (!entryId) {
        alert('Error: Invalid row ID');
        return;
    }
    
    $.ajax({
        url: '{{ route("form-entries.destroy", [$form, ":entry"]) }}'.replace(':entry', entryId),
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            // Remove from local data
            spreadsheetData = spreadsheetData.filter(row => row.id != entryId);
            loadSpreadsheetData();
        },
        error: function(xhr) {
            const errorMsg = xhr.responseJSON?.error || xhr.responseJSON?.message || 'Failed to delete row';
            alert('Error deleting row: ' + errorMsg);
            console.error('Delete error:', xhr);
        }
    });
}

function loadFilterOptions(fieldId) {
    const field = formFields.find(f => f.id == fieldId);
    if (!field) return;
    
    const container = $('#filter-options-' + fieldId);
    container.empty();
    
    // Get unique values for this field
    const values = [...new Set(spreadsheetData.map(row => String(row[fieldId] || '')))].sort();
    
    values.forEach(value => {
        const checked = filters[fieldId] && filters[fieldId].includes(value);
        const item = $('<div>').addClass('filter-item');
        const label = $('<label>');
        label.append($('<input>')
            .attr('type', 'checkbox')
            .val(value)
            .prop('checked', checked));
        label.append($('<span>').text(value || '(empty)'));
        item.append(label);
        container.append(item);
    });
}

function applyFilters() {
    renderSpreadsheet();
}
</script>
@endpush
@endsection

