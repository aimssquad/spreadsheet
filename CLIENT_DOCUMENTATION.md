# Dynamic Spreadsheet Form Builder System - Client Documentation

## 📋 Table of Contents
1. [Project Overview](#project-overview)
2. [System Requirements](#system-requirements)
3. [Installation & Setup](#installation--setup)
4. [Features & Capabilities](#features--capabilities)
5. [User Guide](#user-guide)
6. [Technical Specifications](#technical-specifications)
7. [Security Features](#security-features)
8. [Troubleshooting](#troubleshooting)
9. [Support & Maintenance](#support--maintenance)

---

## Project Overview

The **Dynamic Spreadsheet Form Builder System** is a comprehensive web-based application that allows organizations to create custom forms with spreadsheet-like functionality. The system enables dynamic form creation, real-time data entry, advanced filtering, role-based access control, and comprehensive activity logging.

### Key Benefits
- **No Coding Required**: Create custom forms without technical expertise
- **Excel-like Experience**: Familiar spreadsheet interface for data entry
- **Flexible Access Control**: Granular permissions per form and user
- **Complete Audit Trail**: Track all changes with detailed activity logs
- **Real-time Collaboration**: Multiple users can work simultaneously
- **Responsive Design**: Works on desktop and mobile devices

### Use Cases
- Employee information management
- Inventory tracking
- Customer feedback collection
- Project tracking
- Data collection and analysis
- Any custom data management needs

---

## System Requirements

### Server Requirements
- **PHP**: Version 8.2 or higher
- **Database**: MySQL 5.7+ or MariaDB 10.3+
- **Web Server**: Apache or Nginx
- **Composer**: PHP dependency manager
- **Extensions**: PDO, MySQLi, OpenSSL, Mbstring, Tokenizer, XML, Ctype, JSON

### Client Requirements
- Modern web browser (Chrome, Firefox, Safari, Edge - latest versions)
- Internet connection (for CDN resources)
- JavaScript enabled

### Recommended Setup
- **Development**: XAMPP, Laragon, or similar local server
- **Production**: Cloud hosting (shared, VPS, or dedicated server)

---

## Installation & Setup

### Step 1: Initial Setup

1. **Extract/Clone the project** to your web server directory
   ```bash
   # For XAMPP on Windows
   C:\xampp\htdocs\spreadsheet
   
   # For Linux/Mac
   /var/www/html/spreadsheet
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

### Step 2: Database Configuration

1. **Create database** in phpMyAdmin or MySQL client:
   ```sql
   CREATE DATABASE spreadsheet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Update `.env` file** with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spreadsheet_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

### Step 3: Database Setup

1. **Run migrations** to create database tables:
   ```bash
   php artisan migrate
   ```

2. **Create default admin user**:
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```

### Step 4: Start the Application

1. **Start Laravel development server**:
   ```bash
   php artisan serve
   ```

2. **Access the application**:
   - Open browser: `http://localhost:8000`
   - Login with default credentials (see below)

### Default Admin Credentials

- **Email**: `admin@spreadsheet.com`
- **Password**: `admin123`

⚠️ **IMPORTANT**: Change the default password immediately after first login for security!

### Production Deployment

For production, configure your web server (Apache/Nginx) to point to the `public` directory. Ensure:
- `.env` file has production settings
- `APP_DEBUG=false` in production
- Database credentials are correct
- Storage and cache directories are writable
- Run: `php artisan config:cache` and `php artisan route:cache`

---

## Features & Capabilities

### 1. Dynamic Form Builder

**Create Custom Forms**
- Build forms with custom names and descriptions
- Add unlimited fields with different types
- Reorder fields as needed
- Edit form structure anytime
- Pause/resume forms to prevent data entry

**Supported Field Types**
- **Text**: Single-line text input
- **Number**: Numeric values with validation
- **Email**: Email address with format validation
- **Date**: Date picker for calendar selection
- **Dropdown**: Predefined options (single select)
- **Checkbox**: Boolean true/false values
- **Textarea**: Multi-line text input

**Field Configuration**
- Field name (automatically sanitized)
- Field label (display name)
- Field type selection
- Required/optional setting
- Custom options for dropdown fields
- Field order management

### 2. Spreadsheet Interface

**Excel-like Data Entry**
- Real-time cell editing (click any cell to edit)
- Automatic save on blur (no need to click save)
- Inline editing with immediate feedback
- Responsive table layout
- Sticky headers for easy navigation

**Advanced Filtering**
- Excel-like filter system
- Checkbox filters for each column
- Filter by unique values
- Multiple filters simultaneously
- Clear filters easily
- Visual indicators for active filters

**Data Management**
- Add new rows with one click
- Delete rows with confirmation
- Bulk operations support
- Entry-level permissions
- View all entries or filtered results

### 3. Role-Based Access Control

**User Roles**
- **Admin**: Full access to all forms and system settings
- **User**: Access based on assigned permissions

**Permission Types** (per form)
- **View**: Can see form and data (read-only)
- **Add**: Can create new entries
- **Edit**: Can modify existing entries
- **Delete**: Can remove entries

**Permission Management**
- Assign permissions per user per form
- Different users can have different access levels
- Form creators automatically have full access
- Admins have full access to all forms
- Users can edit their own entries (if they have edit permission)

**Special Permissions**
- **Can Create Forms**: Allow users to create new forms
- **Can Create Users**: Allow users to create other user accounts

### 4. Activity Logging System

**Comprehensive Audit Trail**
- Tracks all user actions (create, update, delete, view)
- Records who performed the action
- Timestamps for all activities
- IP address tracking
- Change tracking (old values vs new values)
- Model/record identification

**Activity Log Features**
- View all activities across all forms
- Filter logs by specific form
- See detailed change information
- Track user login activities
- Export capabilities (future enhancement)

### 5. User Management

**Admin Features**
- Create new user accounts
- Edit user information
- Assign user roles (admin/user)
- Grant special permissions (create forms, create users)
- Deactivate/reactivate users
- View all users in the system

**User Profile**
- View own profile information
- Update personal details
- Change password
- View activity history

### 6. Form Management

**Form Operations**
- Create new forms
- Edit form details (name, description)
- Delete forms (with confirmation)
- Pause/resume forms
- View form statistics
- Export form data (future enhancement)

**Form Status**
- **Active**: Normal operation, users can add/edit entries
- **Paused**: Data entry disabled, view-only mode
- Automatic alerts when form is paused

---

## User Guide

### For Administrators

#### Creating Your First Form

1. **Login** to the system with admin credentials
2. **Navigate** to "Forms" from the main menu
3. **Click** "Create New Form"
4. **Enter**:
   - Form Name (e.g., "Employee Information")
   - Description (optional, e.g., "Track employee details")
5. **Click** "Create Form"

#### Adding Fields to a Form

1. **Open** the form you created (click on form name)
2. **Click** "Edit" button
3. **Add Field** section:
   - Field Name: `employee_name` (auto-sanitized)
   - Field Label: `Employee Name` (display name)
   - Field Type: Select from dropdown (e.g., "Text")
   - Required: Check if mandatory
   - Options: For dropdown fields, enter comma-separated values
4. **Click** "Add Field"
5. **Repeat** for all fields needed
6. **Reorder** fields by dragging (if available)

#### Managing Permissions

1. **Open** the form
2. **Click** "Permissions" button
3. **Add Permission**:
   - Select user from dropdown
   - Check desired permissions (View, Add, Edit, Delete)
   - Click "Save Permission"
4. **Edit Permission**: Click edit icon to modify
5. **Delete Permission**: Click delete icon to remove

#### Creating Users

1. **Navigate** to "Admin" → "Users"
2. **Click** "Create New User"
3. **Enter**:
   - Name
   - Email
   - Password
   - Role (Admin or User)
   - Special permissions (if needed)
4. **Click** "Create User"

#### Pausing/Resuming Forms

1. **Open** the form
2. **Click** "Pause Form" button (or "Resume Form" if paused)
3. **Confirm** the action
4. When paused:
   - Users cannot add new entries
   - Users cannot edit existing entries
   - Users can still view data
   - Clear warning message displayed

### For Regular Users

#### Accessing Forms

1. **Login** to your account
2. **View** forms you have permission to access
3. **Click** on form name to open

#### Entering Data

1. **Open** the spreadsheet view
2. **Click** "Add Row" to create new entry
3. **Fill** in the fields
4. **Click** any cell to edit existing data
5. **Changes save automatically** when you click away

#### Using Filters

1. **Click** the filter icon (🔽) on any column header
2. **Select** values you want to see (checkboxes)
3. **Click** "Apply" to filter
4. **Clear** filters by clicking "Clear" or unchecking all

#### Viewing Activity Logs

1. **Navigate** to "Activity Logs" from menu
2. **View** all activities (if you have permission)
3. **Filter** by form using dropdown
4. **See** detailed information about each action

### Common Tasks

#### Editing Your Profile

1. **Click** on your name in the top menu
2. **Select** "Profile"
3. **Update** name or email
4. **Change** password (separate section)
5. **Click** "Save Changes"

#### Changing Password

1. **Go** to Profile page
2. **Scroll** to "Change Password" section
3. **Enter**:
   - Current password
   - New password
   - Confirm new password
4. **Click** "Update Password"

---

## Technical Specifications

### Technology Stack

**Backend**
- **Framework**: Laravel 11
- **Language**: PHP 8.2+
- **Database**: MySQL/MariaDB
- **ORM**: Eloquent
- **Authentication**: Laravel Auth

**Frontend**
- **Markup**: HTML5
- **Styling**: Bootstrap 5 (CDN)
- **JavaScript**: jQuery (CDN)
- **Icons**: Bootstrap Icons
- **Templating**: Blade (Laravel)

### Database Schema

**Core Tables**
- `users`: User accounts with roles and permissions
- `forms`: Custom forms created by users
- `form_fields`: Fields/columns for each form
- `form_entries`: Data rows for each form
- `form_entry_values`: Actual cell values (key-value pairs)
- `form_permissions`: User permissions per form
- `activity_logs`: Comprehensive audit trail

**Key Relationships**
- Users can create multiple forms
- Forms have multiple fields
- Forms have multiple entries
- Entries have multiple values (one per field)
- Users have permissions per form
- All actions logged in activity_logs

### Application Structure

```
spreadsheet/
├── app/
│   ├── Http/Controllers/     # Request handlers
│   ├── Models/                # Database models
│   ├── Services/              # Business logic (PermissionService)
│   └── Traits/                # Reusable code (LogsActivity)
├── database/
│   ├── migrations/            # Database schema
│   └── seeders/               # Initial data
├── resources/
│   └── views/                 # Blade templates
├── routes/
│   └── web.php                # Application routes
└── public/                     # Web root
```

### API Endpoints

**Authentication**
- `GET /login` - Login page
- `POST /login` - Authenticate user
- `POST /logout` - Logout user

**Forms**
- `GET /forms` - List all forms
- `POST /forms` - Create new form
- `GET /forms/{id}` - View form
- `PUT /forms/{id}` - Update form
- `DELETE /forms/{id}` - Delete form
- `POST /forms/{id}/toggle-pause` - Pause/resume form

**Form Fields**
- `POST /forms/{id}/fields` - Add field
- `PUT /forms/{id}/fields/{field}` - Update field
- `DELETE /forms/{id}/fields/{field}` - Delete field

**Form Entries (Spreadsheet Data)**
- `GET /forms/{id}/entries` - View spreadsheet
- `POST /forms/{id}/entries` - Add new row
- `PUT /forms/{id}/entries/{entry}` - Update row
- `PUT /forms/{id}/entries/{entry}/cell` - Update single cell
- `DELETE /forms/{id}/entries/{entry}` - Delete row

**Permissions**
- `GET /forms/{id}/permissions` - View permissions
- `POST /forms/{id}/permissions` - Add permission
- `PUT /forms/{id}/permissions/{permission}` - Update permission
- `DELETE /forms/{id}/permissions/{permission}` - Remove permission

**Users (Admin)**
- `GET /admin/users` - List users
- `POST /admin/users` - Create user
- `PUT /admin/users/{id}` - Update user
- `PUT /admin/users/{id}/role` - Change role
- `PUT /admin/users/{id}/create-permission` - Toggle create forms permission
- `PUT /admin/users/{id}/create-users-permission` - Toggle create users permission

**Activity Logs**
- `GET /activity-logs` - View all logs
- `GET /forms/{id}/activity-logs` - View form-specific logs

**Profile**
- `GET /profile` - View profile
- `PUT /profile` - Update profile
- `PUT /profile/password` - Change password

---

## Security Features

### Authentication & Authorization
- **Password Hashing**: Bcrypt encryption for all passwords
- **Session Management**: Secure session handling
- **CSRF Protection**: All forms protected against CSRF attacks
- **Authentication Required**: All routes (except login) require authentication
- **Role-Based Access**: Admin and user roles with different privileges

### Permission System
- **Granular Permissions**: View, Add, Edit, Delete per form
- **Form Creator Rights**: Automatic full access to own forms
- **Entry-Level Permissions**: Users can edit their own entries
- **Permission Checks**: All actions validated before execution
- **Defensive Programming**: Missing permissions default to deny

### Data Protection
- **SQL Injection Protection**: Eloquent ORM prevents SQL injection
- **XSS Protection**: Blade templating automatically escapes output
- **Input Validation**: All user inputs validated and sanitized
- **Field Name Sanitization**: Automatic conversion to safe format
- **IP Address Logging**: Track user locations for security

### Security Best Practices
- Change default admin password immediately
- Use strong passwords for all users
- Regular security updates recommended
- HTTPS recommended for production
- Regular backups of database
- Monitor activity logs for suspicious activity

---

## Troubleshooting

### Common Issues

#### Database Connection Error
**Problem**: "SQLSTATE[HY000] [2002] Connection refused"

**Solutions**:
1. Check MySQL service is running (XAMPP Control Panel)
2. Verify database credentials in `.env` file
3. Ensure database exists (create if needed)
4. Check database user has proper permissions

#### Permission Denied Errors
**Problem**: "You don't have permission to perform this action"

**Solutions**:
1. Verify your user role is set correctly (admin or user)
2. Check form permissions are assigned properly
3. Ensure you're logged in (session may have expired)
4. Contact administrator to grant permissions

#### Routes Not Working
**Problem**: 404 errors or "Route not found"

**Solutions**:
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

#### Assets Not Loading
**Problem**: Bootstrap/jQuery not loading, page looks broken

**Solutions**:
1. Check internet connection (CDN resources)
2. Check browser console for errors
3. Verify firewall allows CDN access
4. Consider downloading assets locally

#### Form Paused But Need to Edit
**Problem**: Cannot add/edit entries when form is paused

**Solutions**:
1. Admin or form creator can resume form
2. Click "Resume Form" button
3. Form will return to active status

#### Field Creation Issues
**Problem**: Field not saving or validation errors

**Solutions**:
1. Check field name is unique (no duplicates)
2. Ensure field name is alphanumeric (spaces auto-converted)
3. Check required fields are filled
4. For dropdowns, ensure options are comma-separated
5. Check browser console for detailed error messages

### Performance Optimization

#### Slow Loading
1. Clear Laravel caches:
   ```bash
   php artisan cache:clear
   php artisan config:cache
   php artisan route:cache
   ```
2. Optimize database:
   - Add indexes on frequently queried columns
   - Regular database maintenance
3. Consider pagination for large datasets (future enhancement)

#### Memory Issues
1. Increase PHP memory limit in `php.ini`:
   ```ini
   memory_limit = 256M
   ```
2. Optimize queries (avoid N+1 problems)
3. Use database indexes appropriately

### Getting Help

1. **Check Logs**: Review `storage/logs/laravel.log` for errors
2. **Browser Console**: Check JavaScript errors in browser DevTools
3. **Database**: Verify data integrity in phpMyAdmin
4. **Documentation**: Review this documentation and README.md
5. **Contact Support**: Reach out to your development team

---

## Support & Maintenance

### Regular Maintenance Tasks

#### Daily
- Monitor activity logs for unusual activity
- Check error logs for issues
- Verify database backups (if automated)

#### Weekly
- Review user accounts and permissions
- Check form usage and performance
- Clear old cache files if needed

#### Monthly
- Review and update user permissions
- Archive or delete unused forms
- Database optimization and cleanup
- Security updates check

### Backup Recommendations

**Database Backup**
```bash
# MySQL dump
mysqldump -u root -p spreadsheet_db > backup_$(date +%Y%m%d).sql

# Or use phpMyAdmin export feature
```

**File Backup**
- Backup entire project directory
- Especially important: `.env` file, `storage/` directory
- Keep backups in secure location

### Updates & Upgrades

**Laravel Framework Updates**
1. Check Laravel release notes
2. Test in development environment first
3. Backup database before updating
4. Run migrations if needed
5. Clear caches after update

**PHP Version Updates**
1. Verify compatibility with Laravel version
2. Test all functionality after update
3. Update server configuration if needed

### Future Enhancements (Potential)

- **Export Functionality**: Excel/CSV export
- **Import Functionality**: Bulk data import
- **Advanced Filters**: Date ranges, numeric ranges
- **Charts & Graphs**: Data visualization
- **Collaboration**: Real-time multi-user editing
- **Notifications**: Email alerts for changes
- **API Access**: RESTful API for external integration
- **Mobile App**: Native mobile application
- **Reporting**: Advanced reporting features
- **Custom Themes**: User-customizable UI

---

## Appendix

### Default Credentials Reference

**Admin Account**
- Email: `admin@spreadsheet.com`
- Password: `admin123`

**Test Users** (if dummy data seeded)
- John Doe: `john@example.com` / `password123`
- Jane Smith: `jane@example.com` / `password123`
- Bob Johnson: `bob@example.com` / `password123`

### File Structure Reference

```
Key Directories:
- app/Http/Controllers/     → Application logic
- app/Models/                → Database models
- resources/views/           → User interface
- database/migrations/       → Database schema
- routes/web.php             → URL routing
- public/                    → Web-accessible files
```

### Command Reference

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Create admin user
php artisan db:seed --class=AdminUserSeeder

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Generate application key
php artisan key:generate
```

### Contact Information

For technical support, deployment assistance, or feature requests, please contact your development team or system administrator.

---

**Document Version**: 1.0  
**Last Updated**: November 2025  
**System Version**: Laravel 11

---

© 2025 Dynamic Spreadsheet Form Builder System. All rights reserved.

