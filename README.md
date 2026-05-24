# School Announcement System (SAS)

A simple Laravel-based announcement system for schools with admin authentication, CRUD, search, category filters, and a public visitor area.

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP)
- Apache (or `php artisan serve`)

## Setup (XAMPP)

1. **Create the database** in phpMyAdmin or MySQL CLI:

```sql
CREATE DATABASE sas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Configure `.env`** (already set for XAMPP defaults):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sas
DB_USERNAME=root
DB_PASSWORD=
```

3. **Install and migrate**:

```bash
cd c:\xampp\htdocs\SAS
composer install
php artisan migrate --seed
php artisan storage:link
```

4. **Access the app**

- Public: `http://localhost/SAS/public/` (Apache) or `http://127.0.0.1:8000` (`php artisan serve`)
- Admin login: `/admin/login`

## Default Admin Account

| Field    | Value              |
|----------|--------------------|
| Email    | `admin@sas.edu`    |
| Password | `password123`      |

## Features

### Public (Visitor)
- Home page with **latest announcement** highlight
- Browse all announcements
- **Search** by title or keyword
- **Filter** by category: Events, News, Reminders
- View announcement details

### Admin
- Login / logout with session protection
- Dashboard: total announcements, categories, latest post
- Create, edit, delete announcements
- Optional image upload
- Form validation (title, content, category, publish date)

## Project Structure

```
app/Http/Controllers/
  AuthController.php
  AnnouncementController.php
  DashboardController.php
app/Models/
  User.php
  Announcement.php
resources/views/
  login.blade.php
  dashboard.blade.php
  home.blade.php
  announcements/index.blade.php
  announcements/create.blade.php
  announcements/edit.blade.php
  ...
```

## License

MIT
