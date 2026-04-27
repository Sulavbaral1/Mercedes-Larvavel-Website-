# Admin Login Panel Setup Guide

## Overview
This document explains the admin login panel system that has been set up for the Mercedes Showroom application.

## Features
✅ **Admin-Only Login Panel** - Dedicated admin login with role verification  
✅ **Admin Dashboard** - System analytics and overview with charts  
✅ **Admin Middleware** - Role-based access control  
✅ **Session Management** - Secure login/logout functionality  
✅ **System Analytics** - Total cars, users, messages, and admins statistics  

## Setup Instructions

### 1. Run Migrations
First, migrate the database to ensure the `role` column exists:

```bash
php artisan migrate
```

### 2. Seed Default Admin User
Create the default admin user and test users:

```bash
php artisan db:seed
```

**Default Admin Credentials:**
- **Email:** `admin@mercedes.com`
- **Password:** `admin123`

⚠️ **IMPORTANT:** Change the default password immediately in production!

### 3. Access Admin Panel
Navigate to: `http://localhost:8000/admin/login`

## Routes

### Public Routes
- `GET /admin/login` - Admin login form
- `POST /admin/login` - Process login request

### Protected Routes (Requires Admin Role)
- `GET /admin/dashboard` - Admin dashboard with analytics
- `POST /admin/logout` - Logout user
- `GET /admin/cars` - Manage cars inventory
- `GET /admin/messages` - View contact messages

## Files Created/Modified

### New Files
1. **AdminController** (`app/Http/Controllers/AdminController.php`)
   - Handles admin authentication and dashboard logic
   - Analyzes system data (cars, users, messages)

2. **IsAdmin Middleware** (`app/Http/Middleware/IsAdmin.php`)
   - Verifies user authentication and admin role
   - Redirects to login if not authorized

3. **Admin Login View** (`resources/views/admin/login.blade.php`)
   - Beautiful admin login interface
   - Error handling and validation display

### Modified Files
1. **Routes** (`routes/web.php`)
   - Added admin route prefix with public/protected groups
   - Organized admin routes under `/admin` path

2. **Bootstrap** (`bootstrap/app.php`)
   - Registered `is_admin` middleware alias

3. **Dashboard View** (`resources/views/admin/dashboard.blade.php`)
   - Enhanced with real-time analytics
   - System status monitoring
   - User and message management tables
   - Chart.js visualization

4. **Database Seeder** (`database/seeders/DatabaseSeeder.php`)
   - Automatically creates admin user
   - Creates test users for testing

## Admin Dashboard Features

### Statistics Cards
- **Total Cars** - Complete inventory count
- **Total Users** - Registered users
- **Contact Messages** - Messages received
- **Admin Users** - Admin account count

### Data Tables
- **Recent Messages** - Latest contact inquiries
- **Recent Users** - Newly registered users

### System Status
- Database connection status
- API server status
- Storage status
- User session information

### Analytics Chart
- Visual representation of system statistics
- Bar chart showing cars, users, messages, and admins

## Security Features

1. **Role-Based Access Control**
   - Only users with `role = 'admin'` can access admin panel
   - Other users are redirected to homepage

2. **Session Management**
   - Sessions are regenerated on login
   - Tokens are regenerated on logout

3. **Guest Middleware**
   - Login page only accessible when not authenticated

4. **Auth Middleware**
   - Dashboard requires authentication
   - Protected routes verified before access

## Creating Additional Admin Users

### Via Artisan Tinker
```bash
php artisan tinker
```

```php
User::create([
    'name' => 'New Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

### Via Database
```sql
INSERT INTO users (name, email, password, role, email_verified_at, created_at, updated_at)
VALUES ('New Admin', 'admin@example.com', '$2y$12$...', 'admin', NOW(), NOW(), NOW());
```

## Creating Regular Users

Users can be created via the normal registration flow at `/register`, which automatically assigns them the `user` role.

## Middleware Aliases

The `is_admin` middleware is registered globally and can be used in any route:

```php
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('is_admin');
```

## Testing

### Test Admin Login
1. Go to `http://localhost:8000/admin/login`
2. Enter credentials:
   - Email: `admin@mercedes.com`
   - Password: `admin123`
3. Should redirect to `/admin/dashboard`

### Test Access Control
1. Log out from admin panel
2. Try accessing `/admin/dashboard` directly
3. Should redirect to `/admin/login`

## Production Checklist

- [ ] Change default admin password
- [ ] Update email addresses to production values
- [ ] Enable 2FA if available
- [ ] Set up audit logging
- [ ] Configure admin email notifications
- [ ] Back up database before deploying

## Troubleshooting

### "The provided credentials do not match an admin account"
- User exists but role is not 'admin'
- Check database: `SELECT * FROM users WHERE email = 'admin@mercedes.com';`
- Update role: `UPDATE users SET role = 'admin' WHERE email = 'admin@mercedes.com';`

### Can't access dashboard after login
- Middleware not registered properly
- Check `bootstrap/app.php` for middleware alias
- Verify `IsAdmin.php` exists in `app/Http/Middleware/`

### Migrations not applied
- Run: `php artisan migrate`
- Check for migration errors: `php artisan migrate --step`

## Future Enhancements
- Two-factor authentication (2FA)
- Admin activity logging
- Audit trails
- Role-based permissions (editor, moderator, etc.)
- Admin user management interface
- Email notifications for critical events
