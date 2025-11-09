# Quick Setup Guide

## Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL/MariaDB
- XAMPP (or similar local server)

## Step-by-Step Setup

### 1. Database Setup
1. Open phpMyAdmin (or your MySQL client)
2. Create a new database: `spreadsheet_db` (or any name you prefer)
3. Note down your database credentials

### 2. Configure Environment
1. Open `.env` file in the project root
2. Update database configuration:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spreadsheet_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (Adjust username/password as needed for your XAMPP setup)

### 3. Run Migrations
```bash
php artisan migrate
```

### 4. Create Admin User
Run the seeder to create the default admin user:
```bash
php artisan db:seed --class=AdminUserSeeder
```

Default admin credentials:
- **Email**: `admin@spreadsheet.com`
- **Password**: `admin123`

You can also create additional users through the registration page.

### 5. Start Using
1. Login at `http://localhost:8000/login`
2. Create your first form
3. Add fields to the form
4. View the spreadsheet and start entering data!

## Troubleshooting

### Database Connection Error
- Check your `.env` file database credentials
- Ensure MySQL is running in XAMPP
- Verify database exists

### Permission Denied Errors
- Make sure you've set your user role to 'admin' in the database
- Check that you're logged in

### Routes Not Working
- Clear route cache: `php artisan route:clear`
- Clear config cache: `php artisan config:clear`

### Assets Not Loading
- Ensure you have internet connection (Bootstrap/jQuery loaded from CDN)
- Check browser console for errors

## Default Credentials
After setup, you'll need to:
1. Register your first account
2. Manually set role to 'admin' in database
3. Login and start creating forms

## Next Steps
- Create your first form
- Add fields with different types
- Assign permissions to team members
- Start entering data in the spreadsheet interface

