# SchoolHub — School Management System

Modern Laravel school management app for students, teachers, fees, attendance, and exams.

## Stack

- Laravel 12 + Breeze (Blade auth)
- Tailwind CSS + Vite
- SQLite by default (MySQL ready via `.env`)

## Quick start

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`

### Demo login

- **Email:** `admin@school.test`
- **Password:** `password`

## Modules

| Module | Features |
|--------|----------|
| Dashboard | Stats, recent students, fees, exams, attendance snapshot |
| Students | Full CRUD, class assignment, search/filter |
| Teachers | Full CRUD, subject & class assignment |
| Fees | Invoices, payment tracking, collection summary |
| Attendance | Bulk class marking by date |
| Exams | Schedule exams, enter marks, auto grades |

## MySQL (XAMPP)

Create a database `schoolhub`, then in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=schoolhub
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate:fresh --seed
```
"# school-laravel-project" 
