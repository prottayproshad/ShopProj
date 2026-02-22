# How to Run Community Smart Grocery

## Option 1: Double-click `run.bat` (Windows)

1. Make sure **PHP 8.2 or higher** is installed (XAMPP, Laragon, or standalone PHP).
2. If PHP is not in your system PATH, edit `run.bat` and set `PHP_BIN` to your `php.exe` path (e.g. `C:\xampp\php\php.exe`).
3. Double-click **run.bat**.
4. The script will:
   - Install Composer dependencies (first time)
   - Create `.env` from `.env.example` if missing
   - Generate app key
   - Create SQLite DB and run migrations
   - Seed demo users
   - Start the server at **http://127.0.0.1:8000**
5. Open **http://127.0.0.1:8000** in your browser and log in with:
   - **Customer:** customer@test.com / password  
   - **Super Admin:** super@admin.com / password  

## Option 2: Manual commands (PHP in PATH)

```bash
cd d:\WebProj
composer install
copy .env.example .env
php artisan key:generate
# SQLite (default): ensure database/database.sqlite exists (empty file)
php artisan migrate
php artisan db:seed
php artisan serve
```

Then open http://127.0.0.1:8000

## Option 3: Using MySQL

1. Create a database named `grocery_system` in MySQL.
2. In `.env` set:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grocery_system
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
3. Remove or comment out `DB_CONNECTION=sqlite`.
4. Run: `php artisan migrate` then `php artisan db:seed` then `php artisan serve`.

## If "php: command not found" or Composer fails

- Add your PHP folder to the system **PATH**, e.g. `C:\xampp\php`.
- Or in `run.bat` set the first line that assigns `PHP_BIN` to your exact `php.exe` path.
- PHP version must be **8.2 or higher** for Laravel 11.

## Demo logins (after seeding)

| Role          | Email              | Password |
|---------------|--------------------|----------|
| Super Admin   | super@admin.com    | password |
| Area Admin    | admin@area.com     | password |
| Field Member  | field@member.com   | password |
| Customer      | customer@test.com | password |
| Delivery Staff| delivery@staff.com| password |
