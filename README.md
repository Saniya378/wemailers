# WeMailers Pvt. Ltd.

Official corporate website for **WeMailers Pvt. Ltd.** ([https://wemailers.com](https://wemailers.com)), a digital marketing agency serving international businesses.

## Tech Stack

- **Framework:** Laravel 12 (PHP 8.2+)
- **Frontend:** Blade, Tailwind CSS v4, Vite 7, Alpine.js
- **Database:** MySQL

## Prerequisites

- PHP `^8.2` with required Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, etc.)
- Composer `^2.x`
- Node.js & npm
- MySQL server (local or remote)

## Local Setup

1. **Install PHP dependencies:**
   ```bash
   composer install
   ```

2. **Environment configuration:**
   Ensure `.env` exists (copy from `.env.example` if needed) and generate the application key:
   ```bash
   php artisan key:generate
   ```

3. **Configure MySQL:**
   Ensure MySQL is running and the database configured in `.env` exists (default: `wemailers_db`), then run migrations:
   ```bash
   php artisan migrate
   ```

4. **Install frontend dependencies & build assets:**
   ```bash
   npm install
   npm run build
   ```

## Running Locally

Start the Laravel development server, queue listener, logs, and Vite dev server together:

```bash
composer run dev
```

Or run the servers individually:

```bash
php artisan serve
npm run dev
```

## Testing & Code Style

Run the test suite (uses in-memory SQLite configured in `phpunit.xml`):

```bash
php artisan test
```

Check or fix PHP code formatting with Laravel Pint:

```bash
vendor/bin/pint --test
```
