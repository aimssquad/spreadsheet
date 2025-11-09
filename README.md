# Dynamic Spreadsheet Form Builder System

A comprehensive Laravel-based system for creating dynamic forms with spreadsheet-like functionality, role-based access control, and comprehensive activity logging.

## Features

### 1. Dynamic Form Builder
- Admin users can create custom forms dynamically
- Support for multiple field types:
  - Text
  - Number
  - Email
  - Date
  - Dropdown (with custom options)
  - Checkbox
  - Textarea

### 2. Spreadsheet Interface
- Real-time cell editing
- Excel-like filter system with checkbox filters per column
- Inline data manipulation
- Add/delete rows dynamically
- Responsive design with sticky headers

### 3. Role-Based Access Control
- Admin role: Full access to all forms
- User role: Access based on permissions
- Granular permissions per form:
  - View
  - Add
  - Edit
  - Delete

### 4. Activity Logging
- Comprehensive audit trail
- Tracks all user actions (create, update, delete, view)
- Stores IP addresses
- Tracks changes (old/new values)
- Filterable by form

## Installation

1. **Clone the repository**
   ```bash
   cd spreadsheet
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Edit `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Seed Admin User** (Optional - creates default admin)
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```

8. **Access the application**
   - Open your browser and navigate to `http://localhost:8000`
   - Login with default admin credentials (see below) or register a new account

## Default Admin Credentials

After running the migrations, a default admin user is automatically created:

- **Email**: `admin@spreadsheet.com`
- **Password**: `admin123`

You can login with these credentials immediately, or create additional admin users.

To create more admin users, you can:
1. Register a new account through the web interface
2. Then run this command to set them as admin:
   ```bash
   php artisan tinker
   ```
   Then:
   ```php
   $user = \App\Models\User::where('email', 'your-email@example.com')->first();
   $user->role = 'admin';
   $user->save();
   ```

Or run the seeder again:
```bash
php artisan db:seed --class=AdminUserSeeder
```

## Usage

### For Admins

1. **Create a Form**
   - Navigate to "Forms" → "Create New Form"
   - Enter form name and description
   - Click "Create Form"

2. **Add Fields**
   - After creating a form, you'll be redirected to the form editor
   - Add fields with different types
   - Configure field properties (required, options for dropdowns, etc.)

3. **Assign Permissions**
   - Click "Permissions" button on the form
   - Select users and assign appropriate permissions
   - Users can have different permission levels per form

4. **View Spreadsheet**
   - Click "View Spreadsheet" to see the data entry interface
   - Start adding data rows
   - Use filters to find specific data

### For Users

1. **Access Forms**
   - View forms you have permission to access
   - Permission level determines what actions you can perform

2. **Enter Data**
   - Click on any cell to edit
   - Changes are saved automatically
   - Use filters to find specific rows

3. **View Activity Logs**
   - Check activity logs to see all actions performed
   - Filter by form if needed

## Database Schema

- **users**: User accounts with roles
- **forms**: Custom forms created by admins
- **form_fields**: Fields/columns for each form
- **form_entries**: Data rows for each form
- **form_entry_values**: Actual cell values
- **form_permissions**: Role-based access control
- **activity_logs**: Comprehensive audit trail

## Technology Stack

- **Backend**: Laravel 11
- **Frontend**: HTML, CSS, Bootstrap 5, JavaScript (jQuery)
- **Database**: MySQL
- **Authentication**: Laravel's built-in authentication

## Key Features Implementation

### Real-time Cell Editing
- Cells are editable inline
- Changes are saved via AJAX on blur/change
- No page refresh required

### Excel-like Filters
- Click filter icon on column header
- Checkbox list of unique values
- Apply multiple filters simultaneously
- Visual indicator for active filters

### Permission System
- Checks permissions before any action
- Admins have full access
- Form creators have full access to their forms
- Other users have permissions assigned per form

### Activity Logging
- Automatic logging of all actions
- Stores user, action type, model, changes, IP address
- Queryable and filterable

## Security Features

- CSRF protection on all forms
- Authentication required for all routes
- Permission checks on all data operations
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating

## License

This project is open-source and available for use.

## Support

For issues or questions, please check the codebase or create an issue in the repository.
