# Sunbank URL Shortener

A multi-company URL shortener built with Laravel. Each company has **Admin** and **Member** users. **Admin** and **Member** can generate short URLs. **SuperAdmin** manages clients but cannot create URLs or view all company URLs. Short URL redirects require authentication.

## Requirements

- PHP 8.3+
- Composer
- SQLite or MySQL

## Local Setup

### 1. Clone and install dependencies

```bash
git clone <your-repo-url> url-shortner
cd url-shortner
composer install
```

### 2. Environment configuration

Copy the example environment file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

**SQLite (recommended for quick local testing):**

```env
DB_CONNECTION=sqlite
# DB_DATABASE is optional; defaults to database/database.sqlite
```

Create the SQLite database file if it does not exist:

```bash
touch database/database.sqlite
```

**MySQL:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urlshortner
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the MySQL database before migrating:

```sql
CREATE DATABASE urlshortner;
```

### 3. Run migrations and seed SuperAdmin

```bash
php artisan migrate
php artisan db:seed
```

The seeder creates a SuperAdmin account using raw SQL:

| Field    | Value                    |
|----------|--------------------------|
| Email    | `superadmin@example.com` |
| Password | `password`               |

### 4. Start the development server

```bash
php artisan serve
```

Visit [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login).

### 5. Run tests

```bash
php artisan test
```

Tests use an in-memory SQLite database automatically (see `phpunit.xml`).

## Role Overview

| Role        | Create Short URLs | View Short URLs                    | Invite Users                    |
|-------------|-------------------|------------------------------------|---------------------------------|
| SuperAdmin  | No                | **All URLs (every company)**       | New client company → **Admin**  |
| Admin       | **Yes**           | **Own company URLs only**          | **Admin** or **Member**         |
| Member      | **Yes**           | **Own company URLs only**          | No                              |
| Sales       | No                | URLs in own company                | No                              |
| Manager     | No                | URLs in own company                | No                              |

## Typical Workflow

1. Log in as **SuperAdmin** and invite a new client (creates company + **Admin** user).
2. Log in as **Admin** and invite **Member** (or Admin) team members.
3. **Admin** or **Member** users click **Generate Short URL** to create links.
4. Authenticated users can open `/s/{code}` to redirect; guests are sent to login.

Invited users receive the default password `password` (change in production).

## AI Tools Used

- **Cursor** — Laravel project scaffolding, Eloquent relationships, feature tests, and README setup assistance.

## Project Structure

```
app/
  Enums/UserRole.php          # Role definitions and invite rules
  Http/Controllers/           # Auth, clients, team, short URLs
  Models/                     # User, Company, ShortUrl
  Services/ShortUrlService.php
database/
  migrations/
  seeders/SuperAdminSeeder.php  # Raw SQL SuperAdmin seed
tests/Feature/UrlShortenerTest.php
```

## License

MIT
